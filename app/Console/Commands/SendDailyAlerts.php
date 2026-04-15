<?php

namespace App\Console\Commands;

use App\Models\Followup;
use App\Models\ProductDepletionAlert;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendDailyAlerts extends Command
{
    protected $signature   = 'simm:daily-alerts';
    protected $description = 'Genera notificaciones para seguimientos vencidos y alertas de agotamiento próximas.';

    public function handle(): int
    {
        $this->line('Procesando alertas diarias SIMM...');

        // -------------------------------------------------------
        // Seguimientos vencidos (pendiente y ya pasó la fecha)
        // -------------------------------------------------------
        $overdueFollowups = Followup::with('contact')
            ->where('status', 'pendiente')
            ->where('scheduled_at', '<', Carbon::now())
            ->get();

        $followupCount = 0;
        foreach ($overdueFollowups as $followup) {
            NotificationService::followupOverdue($followup);
            $followupCount++;
        }

        $this->line("  Seguimientos vencidos procesados: {$followupCount}");

        // -------------------------------------------------------
        // Alertas de agotamiento (hoy o en los próximos días)
        // -------------------------------------------------------
        $alertDays = (int) \App\Models\Setting::get('alerts.depletion_days', 7);

        $depletionAlerts = ProductDepletionAlert::with(['contact', 'product'])
            ->where('estimated_depletion_date', '<=', Carbon::now()->addDays($alertDays)->toDateString())
            ->get();

        $alertCount = 0;
        foreach ($depletionAlerts as $alert) {
            // NotificationService deduplica internamente (evita spam si ya hay notif. no leída)
            NotificationService::depletionAlert($alert);
            $alertCount++;
        }

        $this->line("  Alertas de agotamiento procesadas: {$alertCount}");
        $this->info('Alertas diarias completadas.');

        return self::SUCCESS;
    }
}

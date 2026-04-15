<?php

namespace App\Services;

use App\Models\SystemNotification;
use App\Models\Sale;
use App\Models\Contact;
use App\Models\ContactProtocol;
use App\Models\Affiliation;
use App\Models\Followup;
use App\Models\ProductDepletionAlert;

class NotificationService
{
    /**
     * Venta registrada → notifica al consultor
     */
    public static function saleCreated(Sale $sale): void
    {
        if (!$sale->user_id) return;

        $contact = $sale->contact;
        $currency = \App\Models\Setting::get('currency.symbol', 'S/');

        self::create([
            'user_id'          => $sale->user_id,
            'title'            => "Nueva venta registrada",
            'message'          => "Venta {$sale->sale_number} a " . ($contact?->full_name ?? 'contacto') .
                                  " por {$currency} " . number_format($sale->total, 2) . ".",
            'type'             => 'general',
            'priority'         => 'media',
            'action_url'       => route('sales.show', $sale),
            'notifiable_type'  => Sale::class,
            'notifiable_id'    => $sale->id,
        ]);
    }

    /**
     * Protocolo asignado → notifica al consultor
     */
    public static function protocolAssigned(ContactProtocol $cp): void
    {
        $contact  = $cp->contact;
        $protocol = $cp->protocol;
        if (!$contact || !$contact->assigned_user_id) return;

        self::create([
            'user_id'          => $contact->assigned_user_id,
            'title'            => "Protocolo asignado a contacto",
            'message'          => "El protocolo \"" . ($protocol?->baseProtocol?->name ?? $protocol?->name ?? 'protocolo') .
                                  "\" fue asignado a {$contact->full_name}.",
            'type'             => 'general',
            'priority'         => 'media',
            'action_url'       => route('contacts.show', $contact),
            'notifiable_type'  => Contact::class,
            'notifiable_id'    => $contact->id,
        ]);
    }

    /**
     * Afiliación registrada → notifica al consultor
     */
    public static function affiliationCreated(Affiliation $affiliation): void
    {
        if (!$affiliation->user_id) return;

        $contact = $affiliation->contact;
        $type    = $affiliation->affiliation_type === 'consultor' ? 'Consultor' : 'Cliente';

        self::create([
            'user_id'          => $affiliation->user_id,
            'title'            => "Nueva afiliación registrada",
            'message'          => ($contact?->full_name ?? 'Un contacto') . " fue afiliado como {$type}.",
            'type'             => 'general',
            'priority'         => 'alta',
            'action_url'       => route('affiliations.show', $affiliation),
            'notifiable_type'  => Affiliation::class,
            'notifiable_id'    => $affiliation->id,
        ]);
    }

    /**
     * Seguimiento vencido → notifica al consultor
     */
    public static function followupOverdue(Followup $followup): void
    {
        if (!$followup->user_id) return;

        // No duplicar si ya existe una notificación no leída para este followup
        $exists = SystemNotification::where('user_id', $followup->user_id)
            ->where('notifiable_type', Followup::class)
            ->where('notifiable_id', $followup->id)
            ->where('read', false)
            ->exists();
        if ($exists) return;

        $contact = $followup->contact;
        $label   = ucfirst(str_replace('_', ' ', $followup->action_type));

        self::create([
            'user_id'          => $followup->user_id,
            'title'            => "Seguimiento vencido",
            'message'          => "Tienes pendiente \"{$label}\" con " . ($contact?->full_name ?? 'un contacto') .
                                  " programado para " . \Carbon\Carbon::parse($followup->scheduled_at)->format('d/m/Y H:i') . ".",
            'type'             => 'followup',
            'priority'         => 'alta',
            'action_url'       => $contact ? route('contacts.show', $contact) : route('followups.index'),
            'notifiable_type'  => Followup::class,
            'notifiable_id'    => $followup->id,
        ]);
    }

    /**
     * Alerta de agotamiento próxima → notifica al consultor
     */
    public static function depletionAlert(ProductDepletionAlert $alert): void
    {
        if (!$alert->user_id) return;

        // No duplicar
        $exists = SystemNotification::where('user_id', $alert->user_id)
            ->where('notifiable_type', ProductDepletionAlert::class)
            ->where('notifiable_id', $alert->id)
            ->where('read', false)
            ->exists();
        if ($exists) return;

        $contact = $alert->contact;
        $product = $alert->product;
        $days    = $alert->days_remaining;

        $daysText = $days === 0 ? 'hoy' : "en {$days} día(s)";

        self::create([
            'user_id'          => $alert->user_id,
            'title'            => "Producto por agotarse",
            'message'          => ($product?->name ?? 'Un producto') . " de " . ($contact?->full_name ?? 'un contacto') .
                                  " se agota {$daysText} (" . $alert->estimated_depletion_date->format('d/m/Y') . ").",
            'type'             => 'product_depletion',
            'priority'         => $days <= 2 ? 'alta' : 'media',
            'action_url'       => $contact ? route('contacts.show', $contact) : route('followups.index'),
            'notifiable_type'  => ProductDepletionAlert::class,
            'notifiable_id'    => $alert->id,
        ]);
    }

    /**
     * Crea el registro de notificación en BD
     */
    private static function create(array $data): void
    {
        try {
            SystemNotification::create($data);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('NotificationService error: ' . $e->getMessage());
        }
    }
}

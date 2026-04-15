<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            ['key' => 'app.name',                'value' => 'SIMM',                         'group' => 'general', 'type' => 'string',  'description' => 'Nombre del sistema'],
            ['key' => 'app.tagline',             'value' => 'Sistema Inteligente de Manejo y Marketing', 'group' => 'general', 'type' => 'string', 'description' => 'Tagline del sistema'],
            ['key' => 'app.logo',                'value' => '',                              'group' => 'general', 'type' => 'string',  'description' => 'Ruta del logo'],
            ['key' => 'alert.days_before_depletion', 'value' => '7',                        'group' => 'alerts',  'type' => 'integer', 'description' => 'Días de anticipación para alerta de agotamiento'],
            ['key' => 'alert.days_before_protocol_end', 'value' => '5',                     'group' => 'alerts',  'type' => 'integer', 'description' => 'Días de anticipación para alerta de fin de protocolo'],
            ['key' => 'currency.symbol',         'value' => 'S/',                            'group' => 'currency','type' => 'string',  'description' => 'Símbolo de moneda'],
            ['key' => 'currency.code',           'value' => 'PEN',                           'group' => 'currency','type' => 'string',  'description' => 'Código de moneda ISO'],
            ['key' => 'contact.default_country', 'value' => 'Perú',                         'group' => 'contacts','type' => 'string',  'description' => 'País por defecto en formulario de contacto'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}

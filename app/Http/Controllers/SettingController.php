<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:users.view'); // Solo administradores
    }

    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get();

        $grouped = $settings->groupBy('group');

        $groupLabels = [
            'general'  => ['label' => 'General',          'icon' => 'bi-gear',         'color' => '#1e40af'],
            'alerts'   => ['label' => 'Alertas',           'icon' => 'bi-bell',         'color' => '#d97706'],
            'currency' => ['label' => 'Moneda',            'icon' => 'bi-currency-dollar','color' => '#15803d'],
            'contacts' => ['label' => 'Contactos',         'icon' => 'bi-people',       'color' => '#7c3aed'],
        ];

        return view('settings.index', compact('grouped', 'groupLabels'));
    }

    public function update(Request $request)
    {
        $settings = $request->input('settings', []);

        foreach ($settings as $key => $value) {
            // Normalizar key: solo permite letras, números, puntos y guiones bajos
            $key = preg_replace('/[^a-z0-9._]/', '', strtolower($key));
            if (!$key) continue;

            Setting::set($key, $value ?? '');
        }

        return back()->with('success', 'Configuración guardada exitosamente.');
    }
}

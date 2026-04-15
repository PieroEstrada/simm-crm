<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactType;
use App\Models\ContactStatus;
use App\Models\InterestLevel;
use App\Models\HealthConditionCategory;
use App\Models\HealthCondition;

class CatalogSeeder extends Seeder
{
    public function run()
    {
        // -------------------------------------------------------
        // TIPOS DE CONTACTO
        // -------------------------------------------------------
        $types = [
            ['name' => 'Prospecto',           'slug' => 'prospecto',          'color' => '#6c757d', 'sort_order' => 1],
            ['name' => 'Cliente',             'slug' => 'cliente',            'color' => '#0d6efd', 'sort_order' => 2],
            ['name' => 'Cliente Recurrente',  'slug' => 'cliente-recurrente', 'color' => '#198754', 'sort_order' => 3],
            ['name' => 'Afiliado',            'slug' => 'afiliado',           'color' => '#6f42c1', 'sort_order' => 4],
            ['name' => 'No registrado',       'slug' => 'no-registrado',      'color' => '#dc3545', 'sort_order' => 5],
        ];
        foreach ($types as $type) {
            ContactType::firstOrCreate(['slug' => $type['slug']], $type);
        }

        // -------------------------------------------------------
        // ESTADOS COMERCIALES
        // -------------------------------------------------------
        $statuses = [
            ['name' => 'Nuevo',               'slug' => 'nuevo',               'color' => '#0dcaf0', 'icon' => 'bi-person-plus',      'sort_order' => 1],
            ['name' => 'Interesado',          'slug' => 'interesado',          'color' => '#ffc107', 'icon' => 'bi-star',             'sort_order' => 2],
            ['name' => 'Esperando respuesta', 'slug' => 'esperando-respuesta', 'color' => '#fd7e14', 'icon' => 'bi-hourglass-split',  'sort_order' => 3],
            ['name' => 'Seguimiento',         'slug' => 'seguimiento',         'color' => '#6f42c1', 'icon' => 'bi-arrow-repeat',     'sort_order' => 4],
            ['name' => 'Vendido',             'slug' => 'vendido',             'color' => '#198754', 'icon' => 'bi-bag-check',        'sort_order' => 5],
            ['name' => 'No interesado',       'slug' => 'no-interesado',       'color' => '#dc3545', 'icon' => 'bi-x-circle',         'sort_order' => 6],
            ['name' => 'Cliente recurrente',  'slug' => 'cliente-recurrente',  'color' => '#0d6efd', 'icon' => 'bi-arrow-clockwise',  'sort_order' => 7],
            ['name' => 'Afiliado',            'slug' => 'afiliado',            'color' => '#20c997', 'icon' => 'bi-person-badge',     'sort_order' => 8],
        ];
        foreach ($statuses as $status) {
            ContactStatus::firstOrCreate(['slug' => $status['slug']], $status);
        }

        // -------------------------------------------------------
        // NIVELES DE INTERÉS
        // -------------------------------------------------------
        $levels = [
            ['name' => 'Alto',  'slug' => 'alto',  'color' => '#198754', 'icon' => 'bi-circle-fill', 'sort_order' => 1],
            ['name' => 'Medio', 'slug' => 'medio', 'color' => '#ffc107', 'icon' => 'bi-circle-fill', 'sort_order' => 2],
            ['name' => 'Bajo',  'slug' => 'bajo',  'color' => '#dc3545', 'icon' => 'bi-circle-fill', 'sort_order' => 3],
        ];
        foreach ($levels as $level) {
            InterestLevel::firstOrCreate(['slug' => $level['slug']], $level);
        }

        // -------------------------------------------------------
        // CATEGORÍAS DE PROBLEMAS DE SALUD
        // -------------------------------------------------------
        $categories = [
            ['name' => 'Oncología',           'slug' => 'oncologia',           'icon' => 'bi-heartbreak',       'sort_order' => 1],
            ['name' => 'Enfermedades crónicas','slug' => 'enfermedades-cronicas','icon' => 'bi-heart-pulse',     'sort_order' => 2],
            ['name' => 'Sistema inmune',       'slug' => 'sistema-inmune',      'icon' => 'bi-shield-check',     'sort_order' => 3],
            ['name' => 'Dolor y movilidad',   'slug' => 'dolor-movilidad',     'icon' => 'bi-activity',         'sort_order' => 4],
            ['name' => 'Nutrición y peso',    'slug' => 'nutricion-peso',      'icon' => 'bi-graph-up',         'sort_order' => 5],
            ['name' => 'Bienestar general',   'slug' => 'bienestar-general',   'icon' => 'bi-emoji-smile',      'sort_order' => 6],
            ['name' => 'Sistema digestivo',   'slug' => 'sistema-digestivo',   'icon' => 'bi-capsule',          'sort_order' => 7],
            ['name' => 'Rendimiento físico',  'slug' => 'rendimiento-fisico',  'icon' => 'bi-lightning',        'sort_order' => 8],
            ['name' => 'Otro',                'slug' => 'otro',                'icon' => 'bi-three-dots',       'sort_order' => 99],
        ];

        foreach ($categories as $catData) {
            HealthConditionCategory::firstOrCreate(['slug' => $catData['slug']], $catData);
        }

        // -------------------------------------------------------
        // PROBLEMAS DE SALUD POR CATEGORÍA
        // -------------------------------------------------------
        $conditions = [
            'oncologia' => [
                ['name' => 'Cáncer (general)',          'slug' => 'cancer-general'],
                ['name' => 'Cáncer de mama',            'slug' => 'cancer-mama'],
                ['name' => 'Cáncer de próstata',        'slug' => 'cancer-prostata'],
                ['name' => 'Cáncer de colon',           'slug' => 'cancer-colon'],
                ['name' => 'Cáncer de pulmón',          'slug' => 'cancer-pulmon'],
                ['name' => 'Leucemia',                  'slug' => 'leucemia'],
                ['name' => 'Linfoma',                   'slug' => 'linfoma'],
            ],
            'enfermedades-cronicas' => [
                ['name' => 'Diabetes tipo 1',           'slug' => 'diabetes-tipo-1'],
                ['name' => 'Diabetes tipo 2',           'slug' => 'diabetes-tipo-2'],
                ['name' => 'Hipertensión arterial',     'slug' => 'hipertension'],
                ['name' => 'Osteoporosis',              'slug' => 'osteoporosis'],
                ['name' => 'Artritis reumatoide',       'slug' => 'artritis-reumatoide'],
                ['name' => 'Lupus',                     'slug' => 'lupus'],
                ['name' => 'Esclerosis múltiple',       'slug' => 'esclerosis-multiple'],
                ['name' => 'Fibromialgia',              'slug' => 'fibromialgia'],
                ['name' => 'Tiroides',                  'slug' => 'tiroides'],
            ],
            'sistema-inmune' => [
                ['name' => 'Defensas bajas',            'slug' => 'defensas-bajas'],
                ['name' => 'Enfermedades autoinmunes',  'slug' => 'enfermedades-autoinmunes'],
                ['name' => 'Alergias frecuentes',       'slug' => 'alergias-frecuentes'],
                ['name' => 'Infecciones recurrentes',   'slug' => 'infecciones-recurrentes'],
                ['name' => 'VIH / SIDA',                'slug' => 'vih-sida'],
            ],
            'dolor-movilidad' => [
                ['name' => 'Dolor articular',           'slug' => 'dolor-articular'],
                ['name' => 'Dolor muscular crónico',    'slug' => 'dolor-muscular'],
                ['name' => 'Problemas de espalda',      'slug' => 'problemas-espalda'],
                ['name' => 'Inflamación crónica',       'slug' => 'inflamacion-cronica'],
                ['name' => 'Recuperación postoperatoria','slug' => 'recuperacion-postoperatoria'],
            ],
            'nutricion-peso' => [
                ['name' => 'Control de peso',           'slug' => 'control-peso'],
                ['name' => 'Obesidad',                  'slug' => 'obesidad'],
                ['name' => 'Desnutrición',              'slug' => 'desnutricion'],
                ['name' => 'Colesterol elevado',        'slug' => 'colesterol-elevado'],
            ],
            'bienestar-general' => [
                ['name' => 'Estrés crónico',            'slug' => 'estres-cronico'],
                ['name' => 'Cansancio / Fatiga',        'slug' => 'cansancio-fatiga'],
                ['name' => 'Insomnio',                  'slug' => 'insomnio'],
                ['name' => 'Menopausia / Andropausia',  'slug' => 'menopausia'],
                ['name' => 'Depresión / Ansiedad',      'slug' => 'depresion-ansiedad'],
                ['name' => 'Envejecimiento celular',    'slug' => 'envejecimiento-celular'],
            ],
            'sistema-digestivo' => [
                ['name' => 'Problemas digestivos',      'slug' => 'problemas-digestivos'],
                ['name' => 'Gastritis',                 'slug' => 'gastritis'],
                ['name' => 'Colon irritable',           'slug' => 'colon-irritable'],
                ['name' => 'Estreñimiento crónico',     'slug' => 'estrenimiento'],
                ['name' => 'Disbiosis intestinal',      'slug' => 'disbiosis-intestinal'],
            ],
            'rendimiento-fisico' => [
                ['name' => 'Deportista amateur',        'slug' => 'deportista-amateur'],
                ['name' => 'Deportista de alto rendimiento', 'slug' => 'deportista-alto-rendimiento'],
                ['name' => 'Recuperación muscular',     'slug' => 'recuperacion-muscular'],
            ],
            'otro' => [
                ['name' => 'Otro',                      'slug' => 'otro-condicion'],
            ],
        ];

        foreach ($conditions as $catSlug => $items) {
            $cat = HealthConditionCategory::where('slug', $catSlug)->first();
            if (!$cat) continue;
            foreach ($items as $item) {
                HealthCondition::firstOrCreate(
                    ['slug' => $item['slug']],
                    array_merge($item, ['category_id' => $cat->id, 'active' => true])
                );
            }
        }
    }
}

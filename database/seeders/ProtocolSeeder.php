<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Protocol;
use App\Models\ProtocolPhase;
use App\Models\ProtocolPhaseItem;
use App\Models\Product;
use App\Models\User;

class ProtocolSeeder extends Seeder
{
    public function run()
    {
        $admin = User::first();
        $immunocalAzul = Product::where('sku', 'IMM-AZUL-30')->first();
        $immunocalPlat = Product::where('sku', 'IMM-PLAT-30')->first();
        $optimizer = Product::where('sku', 'OPT-ROJVERD-30')->first();
        $probio = Product::where('sku', 'PROBIO-30')->first();
        $omega = Product::where('sku', 'OMEGA-120')->first();

        if (!$admin || !$immunocalAzul) return;

        // -------------------------------------------------------
        // PROTOCOLO 1: INICIACIÓN SISTEMA INMUNE
        // -------------------------------------------------------
        $proto1 = Protocol::firstOrCreate(
            ['name' => 'Iniciación - Sistema Inmune'],
            [
                'objective' => 'Elevar el glutatión intracelular y fortalecer el sistema inmune',
                'description' => 'Protocolo base de introducción a Immunocal para nuevos usuarios. Ideal para personas con defensas bajas, estrés crónico o cansancio.',
                'observations' => 'Tomar con agua fría o a temperatura ambiente. NO mezclar con jugo de naranja ni batidos calientes.',
                'active' => true,
                'is_template' => true,
                'created_by' => $admin->id,
            ]
        );

        // Fase 1: Días 1-5 (adaptación)
        $fase1 = ProtocolPhase::firstOrCreate(
            ['protocol_id' => $proto1->id, 'day_from' => 1, 'day_to' => 5],
            ['name' => 'Adaptación', 'notes' => 'Dosis reducida para adaptación del organismo', 'sort_order' => 1]
        );
        $this->addItem($fase1->id, $immunocalAzul->id, 'manana', 0.5, 'sobre', 'Disolver en agua tibia');
        $this->addItem($fase1->id, $immunocalAzul->id, 'noche', 0.5, 'sobre', 'Disolver en agua tibia');

        // Fase 2: Días 6-30 (mantenimiento)
        $fase2 = ProtocolPhase::firstOrCreate(
            ['protocol_id' => $proto1->id, 'day_from' => 6, 'day_to' => 30],
            ['name' => 'Mantenimiento', 'notes' => 'Dosis estándar de mantenimiento', 'sort_order' => 2]
        );
        $this->addItem($fase2->id, $immunocalAzul->id, 'manana', 1, 'sobre', 'Disolver en agua fría o tibia');
        $this->addItem($fase2->id, $immunocalAzul->id, 'noche', 1, 'sobre', 'Disolver en agua fría o tibia');
        if ($optimizer) {
            $this->addItem($fase2->id, $optimizer->id, 'manana', 1, 'sobre', 'Mezclar en agua o jugo');
        }

        // Fase 3: Día 31 en adelante (optimización)
        $fase3 = ProtocolPhase::firstOrCreate(
            ['protocol_id' => $proto1->id, 'day_from' => 31, 'day_to' => null],
            ['name' => 'Optimización', 'notes' => 'Protocolo completo para máximos resultados', 'sort_order' => 3]
        );
        $this->addItem($fase3->id, $immunocalAzul->id, 'manana', 1, 'sobre');
        $this->addItem($fase3->id, $immunocalAzul->id, 'tarde', 1, 'sobre', 'Si el caso lo requiere');
        $this->addItem($fase3->id, $immunocalAzul->id, 'noche', 1, 'sobre');
        if ($optimizer) {
            $this->addItem($fase3->id, $optimizer->id, 'manana', 1, 'sobre');
        }
        if ($probio) {
            $this->addItem($fase3->id, $probio->id, 'noche', 1, 'cápsula', 'Antes de dormir');
        }

        // -------------------------------------------------------
        // PROTOCOLO 2: ONCOLOGÍA (Platinum)
        // -------------------------------------------------------
        if ($immunocalPlat) {
            $proto2 = Protocol::firstOrCreate(
                ['name' => 'Oncología - Protocolo Platinum'],
                [
                    'objective' => 'Apoyo oncológico con Immunocal Platinum para elevar glutatión en pacientes con cáncer',
                    'description' => 'Protocolo intensivo con Immunocal Platinum para pacientes oncológicos. Se complementa con tratamiento médico convencional. No reemplaza el tratamiento médico.',
                    'observations' => 'IMPORTANTE: Siempre en coordinación con el médico tratante. En quimioterapia, tomar 2 horas antes o después del tratamiento.',
                    'active' => true,
                    'is_template' => true,
                    'created_by' => $admin->id,
                ]
            );

            $pfase1 = ProtocolPhase::firstOrCreate(
                ['protocol_id' => $proto2->id, 'day_from' => 1, 'day_to' => 30],
                ['name' => 'Fase Intensa', 'notes' => '3 sobres diarios para carga inicial', 'sort_order' => 1]
            );
            $this->addItem($pfase1->id, $immunocalPlat->id, 'manana', 1, 'sobre', 'Disolver en agua fría');
            $this->addItem($pfase1->id, $immunocalPlat->id, 'tarde', 1, 'sobre');
            $this->addItem($pfase1->id, $immunocalPlat->id, 'noche', 1, 'sobre');
            if ($optimizer) {
                $this->addItem($pfase1->id, $optimizer->id, 'manana', 1, 'sobre');
                $this->addItem($pfase1->id, $optimizer->id, 'tarde', 1, 'sobre');
            }
            if ($omega) {
                $this->addItem($pfase1->id, $omega->id, 'manana', 2, 'cápsula');
                $this->addItem($pfase1->id, $omega->id, 'noche', 2, 'cápsula');
            }

            $pfase2 = ProtocolPhase::firstOrCreate(
                ['protocol_id' => $proto2->id, 'day_from' => 31, 'day_to' => null],
                ['name' => 'Mantenimiento Oncológico', 'notes' => 'Reducción a dosis de mantenimiento', 'sort_order' => 2]
            );
            $this->addItem($pfase2->id, $immunocalPlat->id, 'manana', 1, 'sobre');
            $this->addItem($pfase2->id, $immunocalPlat->id, 'noche', 1, 'sobre');
            if ($optimizer) {
                $this->addItem($pfase2->id, $optimizer->id, 'manana', 1, 'sobre');
            }
            if ($omega) {
                $this->addItem($pfase2->id, $omega->id, 'manana', 2, 'cápsula');
                $this->addItem($pfase2->id, $omega->id, 'noche', 2, 'cápsula');
            }
            if ($probio) {
                $this->addItem($pfase2->id, $probio->id, 'noche', 2, 'cápsula');
            }
        }

        // -------------------------------------------------------
        // PROTOCOLO 3: DIABETES
        // -------------------------------------------------------
        $proto3 = Protocol::firstOrCreate(
            ['name' => 'Diabetes - Control Metabólico'],
            [
                'objective' => 'Apoyo metabólico y antioxidante para personas con diabetes',
                'description' => 'Protocolo diseñado para reducir el estrés oxidativo en diabéticos. Complementa el tratamiento médico.',
                'observations' => 'Coordinar con médico tratante. Monitorear glucemia regularmente.',
                'active' => true,
                'is_template' => true,
                'created_by' => $admin->id,
            ]
        );

        $dfase1 = ProtocolPhase::firstOrCreate(
            ['protocol_id' => $proto3->id, 'day_from' => 1, 'day_to' => null],
            ['name' => 'Protocolo Diabetes', 'notes' => 'Dosis diaria consistente', 'sort_order' => 1]
        );
        $this->addItem($dfase1->id, $immunocalAzul->id, 'manana', 1, 'sobre');
        $this->addItem($dfase1->id, $immunocalAzul->id, 'noche', 1, 'sobre');
        if ($optimizer) {
            $this->addItem($dfase1->id, $optimizer->id, 'manana', 1, 'sobre');
        }
        if ($omega) {
            $this->addItem($dfase1->id, $omega->id, 'manana', 2, 'cápsula');
            $this->addItem($dfase1->id, $omega->id, 'noche', 2, 'cápsula');
        }
        if ($probio) {
            $this->addItem($dfase1->id, $probio->id, 'noche', 1, 'cápsula');
        }
    }

    private function addItem(int $phaseId, int $productId, string $slot, float $qty, string $unit, string $instructions = ''): void
    {
        ProtocolPhaseItem::firstOrCreate(
            [
                'phase_id' => $phaseId,
                'product_id' => $productId,
                'time_slot' => $slot,
            ],
            [
                'quantity' => $qty,
                'unit' => $unit,
                'instructions' => $instructions,
                'sort_order' => 0,
            ]
        );
    }
}

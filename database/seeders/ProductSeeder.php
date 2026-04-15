<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $glutation = ProductCategory::where('slug', 'glutation')->first();
        $antioxidantes = ProductCategory::where('slug', 'antioxidantes')->first();
        $probioticos = ProductCategory::where('slug', 'probioticos')->first();
        $omega = ProductCategory::where('slug', 'omega-acidos-grasos')->first();
        $rendimiento = ProductCategory::where('slug', 'rendimiento')->first();

        $products = [
            [
                'category_id' => $glutation?->id,
                'name' => 'Immunocal Azul',
                'sku' => 'IMM-AZUL-30',
                'description' => 'Precursor del glutatión. Proteína de suero de leche bioactiva patentada.',
                'benefits_summary' => "• Eleva el glutatión intracelular\n• Fortalece el sistema inmune\n• Potente antioxidante\n• Protege las células del daño oxidativo\n• Apoya la energía celular",
                'whatsapp_text' => "🔵 *Immunocal Azul* - Precursor del Glutatión\n✅ Fortalece defensas naturalmente\n✅ Potente antioxidante\n✅ Proteína de calidad premium\n📦 Caja x 30 sobres",
                'presentation' => 'Caja',
                'units_per_package' => 30,
                'unit_type' => 'sobre',
                'price_normal' => 280.00,
                'price_client' => 210.00,
                'price_consultant' => 196.00,
                'vp' => 28.00,
                'vc' => 28.00,
                'active' => true,
            ],
            [
                'category_id' => $glutation?->id,
                'name' => 'Immunocal Platinum',
                'sku' => 'IMM-PLAT-30',
                'description' => 'Versión mejorada con CMP (péptido modulador de cisteína) y RMF (factor modulador de resistencia). Especialmente recomendado para condiciones graves y envejecimiento.',
                'benefits_summary' => "• Todo lo de Immunocal Azul\n• CMP para condiciones inflamatorias\n• RMF para resistencia y recuperación\n• Recomendado para cáncer, enfermedades crónicas\n• Apoya quimioterapia/radioterapia",
                'whatsapp_text' => "⚪ *Immunocal Platinum* - Premium\n✅ Con CMP y RMF patentados\n✅ Para condiciones de salud complejas\n✅ Apoyo inmunológico superior\n📦 Caja x 30 sobres",
                'presentation' => 'Caja',
                'units_per_package' => 30,
                'unit_type' => 'sobre',
                'price_normal' => 380.00,
                'price_client' => 285.00,
                'price_consultant' => 266.00,
                'vp' => 38.00,
                'vc' => 38.00,
                'active' => true,
            ],
            [
                'category_id' => $glutation?->id,
                'name' => 'Immunocal Sport',
                'sku' => 'IMM-SPORT-30',
                'description' => 'Formulado para deportistas. Incluye creatina y taurina para maximizar el rendimiento y la recuperación.',
                'benefits_summary' => "• Aumenta masa muscular\n• Mejora recuperación post-ejercicio\n• Con creatina y taurina\n• Eleva glutatión para deportistas\n• Reduce daño oxidativo por ejercicio",
                'whatsapp_text' => "🏃 *Immunocal Sport* - Para Deportistas\n✅ Con creatina y taurina\n✅ Recuperación muscular más rápida\n✅ Más rendimiento y menos fatiga\n📦 Caja x 30 sobres",
                'presentation' => 'Caja',
                'units_per_package' => 30,
                'unit_type' => 'sobre',
                'price_normal' => 300.00,
                'price_client' => 225.00,
                'price_consultant' => 210.00,
                'vp' => 30.00,
                'vc' => 30.00,
                'active' => true,
            ],
            [
                'category_id' => $antioxidantes?->id,
                'name' => 'Optimizer Rojos y Verdes',
                'sku' => 'OPT-ROJVERD-30',
                'description' => 'Mezcla de frutas y verduras deshidratadas en polvo. Antioxidantes, fitonutrientes y fibra natural.',
                'benefits_summary' => "• Equivalente a 5 porciones de frutas y verduras\n• Fitonutrientes bioactivos\n• Reduce estrés oxidativo\n• Apoya la alcalinidad del organismo\n• Sin azúcar añadida",
                'whatsapp_text' => "🥝 *Optimizer Rojos y Verdes*\n✅ 5 porciones de frutas y verduras en 1 sobre\n✅ Poderosos antioxidantes naturales\n✅ Fibra y fitonutrientes\n📦 Caja x 30 sobres",
                'presentation' => 'Caja',
                'units_per_package' => 30,
                'unit_type' => 'sobre',
                'price_normal' => 180.00,
                'price_client' => 135.00,
                'price_consultant' => 126.00,
                'vp' => 18.00,
                'vc' => 18.00,
                'active' => true,
            ],
            [
                'category_id' => $probioticos?->id,
                'name' => 'Probio',
                'sku' => 'PROBIO-30',
                'description' => 'Probiótico avanzado con múltiples cepas bacterianas benéficas para la salud intestinal.',
                'benefits_summary' => "• Restaura la flora intestinal\n• Mejora la digestión\n• Fortalece la inmunidad digestiva\n• Reduce inflamación intestinal\n• Múltiples cepas probióticas",
                'whatsapp_text' => "🦠 *Probio* - Probiótico Premium\n✅ Restaura tu flora intestinal\n✅ Mejora digestión y absorción\n✅ Refuerza tu inmunidad\n📦 Frasco x 30 cápsulas",
                'presentation' => 'Frasco',
                'units_per_package' => 30,
                'unit_type' => 'cápsula',
                'price_normal' => 150.00,
                'price_client' => 112.50,
                'price_consultant' => 105.00,
                'vp' => 15.00,
                'vc' => 15.00,
                'active' => true,
            ],
            [
                'category_id' => $omega?->id,
                'name' => 'Omega Gen V',
                'sku' => 'OMEGA-120',
                'description' => 'Ácidos grasos omega-3 de alta concentración con DHA y EPA para salud cardiovascular y cerebral.',
                'benefits_summary' => "• Salud cardiovascular\n• Función cerebral y cognitiva\n• Antiinflamatorio natural\n• Alta concentración DHA/EPA\n• Sin sabor a pescado",
                'whatsapp_text' => "🐟 *Omega Gen V* - Salud Cardiovascular\n✅ Alta concentración DHA/EPA\n✅ Protege el corazón y el cerebro\n✅ Antiinflamatorio natural\n📦 Frasco x 120 cápsulas",
                'presentation' => 'Frasco',
                'units_per_package' => 120,
                'unit_type' => 'cápsula',
                'price_normal' => 200.00,
                'price_client' => 150.00,
                'price_consultant' => 140.00,
                'vp' => 20.00,
                'vc' => 20.00,
                'active' => true,
            ],
            [
                'category_id' => $rendimiento?->id,
                'name' => 'Performance Naranja',
                'sku' => 'PERF-NARA-14',
                'description' => 'Bebida energética y de rendimiento con electrolitos, vitaminas y nutrientes para antes del ejercicio.',
                'benefits_summary' => "• Energía sostenida sin crash\n• Electrolitos para hidratación\n• Vitaminas del complejo B\n• Pre-entreno natural\n• Sin estimulantes sintéticos",
                'whatsapp_text' => "🍊 *Performance Naranja*\n✅ Energía y rendimiento natural\n✅ Electrolitos y vitaminas B\n✅ Pre-entreno sin cafeína artificial\n📦 Caja x 14 sobres",
                'presentation' => 'Caja',
                'units_per_package' => 14,
                'unit_type' => 'sobre',
                'price_normal' => 120.00,
                'price_client' => 90.00,
                'price_consultant' => 84.00,
                'vp' => 12.00,
                'vc' => 12.00,
                'active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['sku' => $product['sku']], $product);
        }
    }
}

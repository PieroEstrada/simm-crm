<?php

namespace Tests\Unit;

use App\Services\SmartTextParser;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Pruebas unitarias del SmartTextParser.
 *
 * Ejecutar con:
 *   C:/xampp/php/php.exe artisan test tests/Unit/SmartTextParserTest.php
 */
class SmartTextParserTest extends TestCase
{
    private SmartTextParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new SmartTextParser();
    }

    // -------------------------------------------------------
    // CASO 1: Datos estructurados con etiqueta "Cliente:"
    // -------------------------------------------------------
    public function test_caso1_datos_completos_con_etiqueta_cliente(): void
    {
        $text = <<<TEXT
Hola, te paso los datos:
Cliente: Juan Pérez
Edad: 52
Cel: 912345678
DNI: 10293847
Vive en Miraflores

Tiene diabetes y dolor en articulaciones.
Quiere probar el tratamiento.

Indicar:
3 cajas Immunocal
1 caja Omega

Tomar en ayunas en la mañana.
Seguimiento en 10 días.
TEXT;

        $result = $this->parser->parse($text);
        $data   = $result['data'];

        $this->assertSame('Juan',   $data['first_name'],  'Nombre');
        $this->assertSame('Pérez',  $data['last_name'],   'Apellido');
        $this->assertSame('52',     (string) $data['age'], 'Edad');
        $this->assertSame('912345678', $data['phone'],    'Teléfono');
        $this->assertSame('10293847',  $data['dni'],      'DNI');
        $this->assertSame('Miraflores', $data['district'], 'Distrito');
        $this->assertSame('Lima',   $data['city'],         'Ciudad auto Lima');

        // Condiciones de salud
        $conditions = $data['health_conditions'];
        $this->assertContains('Diabetes tipo 2', $conditions, 'Debe detectar diabetes');
        $this->assertContains('Dolor articular', $conditions, 'Debe detectar dolor articular');

        // Productos
        $skus = array_column($data['products_mentioned'], 'sku');
        $this->assertContains('IMM-AZUL-30', $skus, 'Debe detectar Immunocal');
        $this->assertContains('OMEGA-120',   $skus, 'Debe detectar Omega');
        $immunocalQty = collect($data['products_mentioned'])
            ->firstWhere('sku', 'IMM-AZUL-30')['quantity'] ?? 0;
        $this->assertSame(3, $immunocalQty, 'Immunocal x3');

        // Seguimiento: hoy + 10 días
        $expected = Carbon::today()->addDays(10)->toDateString();
        $this->assertSame($expected, $data['next_followup_date'], 'Seguimiento en 10 días');

        // Confianza alta (todos los datos críticos presentes)
        $this->assertSame('alta', $result['confidence']['level'], 'Debe ser alta precisión');
    }

    // -------------------------------------------------------
    // CASO 2: Texto narrativo, DNI negado, seguimiento fuzzy
    // -------------------------------------------------------
    public function test_caso2_narrativo_sin_dni_seguimiento_fuzzy(): void
    {
        $text = <<<TEXT
Ayer hablé con una señora, creo que se llama Carmen o Carmina López, tiene como 60 años aprox,
vive por Los Olivos. Me comentó que sufre de osteoporosis y presión alta.
Su número es 998112233. No me dio DNI aún.
Quiere algo natural. Le mencioné Immunocal, tal vez 2 cajas para empezar, y ver cómo reacciona.
Le gustaría que la contacte en unos días.
TEXT;

        $result = $this->parser->parse($text);
        $data   = $result['data'];

        // Nombre: debe extraer al menos "Carmen" y nunca "Señora"
        $this->assertNotEmpty($data['first_name'], 'Debe detectar nombre');
        $this->assertNotSame('Señora', $data['first_name'], 'No debe capturar "Señora"');
        $this->assertNotSame('Una',    $data['first_name'], 'No debe capturar "Una"');

        // Edad aproximada
        $this->assertSame(60, $data['age'], 'Edad aprox 60');

        // Teléfono
        $this->assertSame('998112233', $data['phone'], 'Teléfono');

        // DNI → null (explícitamente negado)
        $this->assertNull($data['dni'], 'DNI debe ser null (negado en texto)');

        // Ubicación
        $this->assertSame('Los Olivos', $data['district'], 'Distrito Los Olivos');
        $this->assertSame('Lima',       $data['city'],     'Ciudad Lima');

        // Condiciones
        $conditions = $data['health_conditions'];
        $this->assertContains('Osteoporosis',          $conditions, 'Osteoporosis detectada');
        $this->assertContains('Hipertensión arterial', $conditions, 'Presión alta → Hipertensión');

        // Productos
        $skus = array_column($data['products_mentioned'], 'sku');
        $this->assertContains('IMM-AZUL-30', $skus, 'Immunocal detectado');

        // Seguimiento fuzzy → null fecha, pero sí sugerencia
        $this->assertNull($data['next_followup_date'],    'No debe poner fecha fija para "unos días"');
        $this->assertNotEmpty($data['followup_suggestion'], 'Debe haber sugerencia fuzzy');

        // Confianza: media (nombre incierto, sin DNI)
        $this->assertContains($result['confidence']['level'], ['media', 'baja'],
            'Precisión no debe ser alta con datos ambiguos');
    }

    // -------------------------------------------------------
    // CASO 3: "Cliente nuevo:" no captura "Nuevo" como nombre
    // -------------------------------------------------------
    public function test_caso3_cliente_nuevo_no_captura_palabra_nuevo(): void
    {
        $text = <<<TEXT
Cliente nuevo: Luis Ramírez, 35 años, DNI 78451236, celular 965874123.
Vive en Surco. No tiene enfermedades graves, solo estrés y fatiga.
Está muy interesado en el negocio, quiere afiliarse como consultor.
De momento desea comprar 1 caja de Immunocal para probar.
Seguimiento en 5 días para ver afiliación.
TEXT;

        $result = $this->parser->parse($text);
        $data   = $result['data'];

        // Nombre correcto — NO "Nuevo"
        $this->assertSame('Luis',    $data['first_name'], 'Nombre debe ser Luis');
        $this->assertNotSame('Nuevo', $data['first_name'], '"Nuevo" no es nombre');
        $this->assertSame('Ramírez', $data['last_name'],  'Apellido Ramírez');

        // Datos básicos
        $this->assertSame(35,          $data['age'],   'Edad 35');
        $this->assertSame('78451236',  $data['dni'],   'DNI');
        $this->assertSame('965874123', $data['phone'], 'Teléfono');

        // Ubicación
        $this->assertSame('Surco', $data['district'], 'Distrito Surco');
        $this->assertSame('Lima',  $data['city'],     'Ciudad Lima');

        // Condiciones
        $conditions = $data['health_conditions'];
        $this->assertContains('Estrés crónico',    $conditions, 'Estrés detectado');
        $this->assertContains('Cansancio / Fatiga', $conditions, 'Fatiga detectada');

        // Producto
        $skus = array_column($data['products_mentioned'], 'sku');
        $this->assertContains('IMM-AZUL-30', $skus, 'Immunocal detectado');
        $immunocalQty = collect($data['products_mentioned'])
            ->firstWhere('sku', 'IMM-AZUL-30')['quantity'] ?? 0;
        $this->assertSame(1, $immunocalQty, 'Immunocal x1');

        // Afiliación
        $this->assertTrue($data['affiliation_intent'], 'Intención de afiliación detectada');

        // Seguimiento exacto: hoy + 5 días
        $expected = Carbon::today()->addDays(5)->toDateString();
        $this->assertSame($expected, $data['next_followup_date'], 'Seguimiento en 5 días');

        // Confianza alta
        $this->assertSame('alta', $result['confidence']['level'], 'Debe ser alta precisión');
    }

    // -------------------------------------------------------
    // Tests específicos de regresión
    // -------------------------------------------------------

    public function test_dni_no_persiste_entre_analisis(): void
    {
        // Primer análisis con DNI
        $r1 = $this->parser->parse('Cliente: Ana García, DNI 11223344, cel 987654321');
        $this->assertSame('11223344', $r1['data']['dni']);

        // Segundo análisis SIN DNI → debe ser null
        $r2 = $this->parser->parse('Cliente: Pedro Ruiz, cel 912345678. No me dio DNI aún.');
        $this->assertNull($r2['data']['dni'], 'DNI del análisis anterior no debe aparecer');
    }

    public function test_ciudad_no_detecta_terminos_medicos(): void
    {
        $result = $this->parser->parse('Paciente con osteoporosis y diabetes. Vive en Miraflores.');
        $this->assertNotSame('Osteoporosis', $result['data']['city'],   'Osteoporosis no es ciudad');
        $this->assertNotSame('Diabetes',     $result['data']['city'],   'Diabetes no es ciudad');
        $this->assertSame('Miraflores',      $result['data']['district'], 'Miraflores correcto');
    }

    public function test_ica_no_matchea_parcialmente(): void
    {
        // "fisica" contiene "ica" — NO debe matchear como ciudad Ica
        $result = $this->parser->parse('Practica actividad física todos los días. Tiene fatiga.');
        $this->assertNotSame('Ica',     $result['data']['city'],     'Ica no debe matchear en "física"');
        $this->assertEmpty($result['data']['city'],                   'Ciudad debe quedar vacía');
        $this->assertEmpty($result['data']['district'],               'Distrito debe quedar vacío');
    }

    public function test_surco_no_matchea_en_discurso(): void
    {
        $result = $this->parser->parse('Le di un discurso motivacional. Tiene diabetes.');
        $this->assertNotSame('Surco', $result['data']['district'], '"Surco" en "discurso" no es distrito');
    }

    public function test_seguimiento_exacto_dias(): void
    {
        $cases = [
            ['seguimiento en 5 días', 5],
            ['seguimiento en 10 días', 10],
            ['hablar en 2 semanas', 14],
            ['contactar en una semana', 7],
        ];
        foreach ($cases as [$text, $days]) {
            $result = $this->parser->parse("Cliente: Test User, cel 912345678. {$text}.");
            $expected = Carbon::today()->addDays($days)->toDateString();
            $this->assertSame($expected, $result['data']['next_followup_date'],
                "Fallo en: «{$text}»");
        }
    }

    public function test_seguimiento_fuzzy_no_pone_fecha(): void
    {
        $result = $this->parser->parse(
            'Cliente: María Torres, cel 998001122. Le gustaría que la contacte en unos días.'
        );
        $this->assertNull($result['data']['next_followup_date'],    'No debe poner fecha exacta');
        $this->assertNotEmpty($result['data']['followup_suggestion'], 'Debe tener sugerencia');
    }

    public function test_confidence_baja_sin_nombre_ni_telefono(): void
    {
        $result = $this->parser->parse('Tiene diabetes y osteoporosis.');
        $this->assertSame('baja', $result['confidence']['level']);
    }
}

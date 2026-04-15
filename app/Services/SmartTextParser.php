<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * SIMM SmartTextParser v2
 *
 * Extrae información de contacto desde texto libre.
 * Arquitectura preparada para integrar LLM en el futuro.
 */
class SmartTextParser
{
    // -------------------------------------------------------
    // CATÁLOGOS
    // -------------------------------------------------------

    /** Distritos de Lima — para word-boundary matching */
    private const LIMA_DISTRICTS = [
        'miraflores', 'san isidro', 'surco', 'santiago de surco',
        'la molina', 'san borja', 'barranco', 'chorrillos',
        'villa el salvador', 'villa maría del triunfo', 'villa maria del triunfo',
        'ate', 'vitarte', 'ate vitarte',
        'independencia', 'los olivos', 'comas', 'carabayllo',
        'san juan de lurigancho', 'sjl',
        'san juan de miraflores', 'sjm',
        'san martín de porres', 'san martin de porres', 'smp',
        'lince', 'jesús maría', 'jesus maria',
        'magdalena del mar', 'magdalena',
        'pueblo libre', 'breña', 'brena',
        'rímac', 'rimac', 'cercado de lima', 'lima cercado',
        'callao', 'bellavista', 'la perla', 'ventanilla',
        'lurigancho', 'chaclacayo', 'cieneguilla',
        'lurín', 'lurin', 'pachacámac', 'pachacamac',
        'punta hermosa', 'punta negra', 'san bartolo', 'pucusana',
        'puente piedra', 'santa rosa', 'ancón', 'ancon',
        'el agustino', 'santa anita', 'la victoria',
        'surquillo', 'san luis', 'san miguel',
        'la perla', 'mi perú', 'mi peru',
        'villa maría', 'villa maria',
    ];

    /** Ciudades peruanas fuera de Lima */
    private const OTHER_CITIES = [
        'lima', 'arequipa', 'trujillo', 'chiclayo', 'piura',
        'cusco', 'iquitos', 'huancayo', 'tacna', 'cajamarca',
        'puno', 'ica', 'juliaca', 'chimbote', 'huánuco', 'huanuco',
        'ayacucho', 'pucallpa', 'tarapoto', 'tumbes', 'moquegua',
    ];

    /** Tokens que se ignoran al extraer nombres */
    private const NAME_STOPWORDS = [
        'cliente', 'clienta', 'clientes', 'nuevo', 'nueva', 'nuevos',
        'prospecto', 'prospecta', 'señor', 'señora', 'señorita',
        'don', 'doña', 'sr', 'sra', 'srta', 'dr', 'dra',
        'nombre', 'apellido', 'llamado', 'llamada',
        'hola', 'hoy', 'ayer',
    ];

    private array $productKeywords = [
        // Específicos primero (antes que el genérico "immunocal")
        'immunocal platinum'   => ['Immunocal Platinum',       'IMM-PLAT-30'],
        'immunocal sport'      => ['Immunocal Sport',          'IMM-SPORT-30'],
        'immunocal azul'       => ['Immunocal Azul',           'IMM-AZUL-30'],
        'optimizer'            => ['Optimizer Rojos y Verdes', 'OPT-ROJVERD-30'],
        'probio'               => ['Probio',                   'PROBIO-30'],
        'omega'                => ['Omega Gen V',              'OMEGA-120'],
        'performance'          => ['Performance Naranja',      'PERF-NARA-14'],
        'immunocal'            => ['Immunocal Azul',           'IMM-AZUL-30'], // genérico al final
    ];

    private array $healthKeywords = [
        'cáncer'                      => 'Cáncer (general)',
        'cancer'                      => 'Cáncer (general)',
        'oncolog'                     => 'Cáncer (general)',
        'tumor'                       => 'Cáncer (general)',
        'diabetes'                    => 'Diabetes tipo 2',
        'diabétic'                    => 'Diabetes tipo 2',
        'diabetic'                    => 'Diabetes tipo 2',
        'osteoporosis'                => 'Osteoporosis',
        'artritis'                    => 'Artritis reumatoide',
        'reuma'                       => 'Artritis reumatoide',
        'dolor en las articulaciones' => 'Dolor articular',
        'dolor en articulaciones'     => 'Dolor articular',
        'dolor articular'             => 'Dolor articular',
        'inflamación'                 => 'Inflamación crónica',
        'inflamacion'                 => 'Inflamación crónica',
        'defensas bajas'              => 'Defensas bajas',
        'bajas defensas'              => 'Defensas bajas',
        'estrés'                      => 'Estrés crónico',
        'estres'                      => 'Estrés crónico',
        'stress'                      => 'Estrés crónico',
        'cansancio'                   => 'Cansancio / Fatiga',
        'fatiga'                      => 'Cansancio / Fatiga',
        'colesterol'                  => 'Colesterol elevado',
        'bajar de peso'               => 'Control de peso',
        'sobrepeso'                   => 'Control de peso',
        'digestivo'                   => 'Problemas digestivos',
        'gastritis'                   => 'Gastritis',
        'colon irritable'             => 'Colon irritable',
        'colon'                       => 'Colon irritable',
        'tiroides'                    => 'Tiroides',
        'hipertensión'                => 'Hipertensión arterial',
        'hipertension'                => 'Hipertensión arterial',
        'presión alta'                => 'Hipertensión arterial',
        'presion alta'                => 'Hipertensión arterial',
        'insomnio'                    => 'Insomnio',
        'lupus'                       => 'Lupus',
        'fibromialgia'                => 'Fibromialgia',
        'depresión'                   => 'Depresión / Ansiedad',
        'depresion'                   => 'Depresión / Ansiedad',
        'ansiedad'                    => 'Depresión / Ansiedad',
        'leucemia'                    => 'Leucemia',
        'linfoma'                     => 'Linfoma',
        'esclerosis'                  => 'Esclerosis múltiple',
        'vih'                         => 'VIH / SIDA',
        'sida'                        => 'VIH / SIDA',
    ];

    private array $affiliationKeywords = [
        'quiere afiliarse', 'quiero afiliarme', 'quiere ser consultor',
        'quiere ser cliente afiliado', 'interesado en afiliarse',
        'interesada en afiliarse', 'le interesa afiliarse',
        'afiliación', 'afiliacion', 'ser distribuidor',
        'unirse al negocio', 'entrar al negocio',
        'interesado en el negocio', 'interesada en el negocio',
        'quiere el negocio',
    ];

    // -------------------------------------------------------
    // PUNTO DE ENTRADA
    // -------------------------------------------------------

    public function parse(string $text): array
    {
        $normalized = $this->normalizeText($text);

        $firstName  = $this->extractFirstName($normalized);
        $lastName   = $this->extractLastName($normalized);
        $phone      = $this->extractPhone($normalized);
        $dni        = $this->extractDni($normalized);
        $age        = $this->extractAge($normalized);
        [$district, $city] = $this->extractLocation($normalized);
        $health     = $this->extractHealthConditions($normalized);
        $products   = $this->extractProducts($normalized);
        [$followupDate, $followupSuggestion] = $this->extractFollowupDate($normalized);
        $affiliation = $this->extractAffiliationIntent($normalized);
        $observations = $this->buildObservations($normalized, $products);

        $data = [
            'first_name'          => $firstName,
            'last_name'           => $lastName,
            'dni'                 => $dni,
            'phone'               => $phone,
            'age'                 => $age,
            'city'                => $city,
            'district'            => $district,
            'health_conditions'   => $health,
            'products_mentioned'  => $products,
            'next_followup_date'  => $followupDate,
            'followup_suggestion' => $followupSuggestion,
            'affiliation_intent'  => $affiliation,
            'observations'        => $observations,
            'source_message'      => $normalized,
        ];

        return [
            'success'     => true,
            'data'        => $data,
            'confidence'  => $this->calculateConfidence($data, $normalized),
            'suggestions' => $this->generateSuggestions($data, $normalized),
        ];
    }

    // -------------------------------------------------------
    // EXTRACTORES
    // -------------------------------------------------------

    private function extractFirstName(string $text): string
    {
        // --- Patrones con etiqueta explícita ---
        $labeledPatterns = [
            // "Nombre: Juan Pérez" / "Nombre es Juan"
            '/\bnombre\s*[:\-=]\s*([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)/ui',
            // "se llama Carmen" / "Mi clienta se llama Rosa"
            '/\bse\s+llama\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)/ui',
            // "Cliente: Juan" / "Cliente nuevo: Luis" / "Clienta nueva: Rosa"
            '/\bclient[ao]?(?:\s+nuev[oa])?\s*:\s*([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)/ui',
            // "Señora/Señor/Don/Doña X"
            '/\b(?:señora?|señorita|sr\.?|sra\.?|don|doña)\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)/ui',
        ];

        foreach ($labeledPatterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $candidate = ucfirst(mb_strtolower(trim($m[1]), 'UTF-8'));
                if ($this->isValidNameToken($candidate)) {
                    return $candidate;
                }
            }
        }

        // --- Primera línea con "Nombre Apellido, datos..." ---
        if (preg_match(
            '/^([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]{1,20})\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]{1,20})\s*[,\n]/u',
            $text,
            $m
        )) {
            $candidate = ucfirst(mb_strtolower($m[1], 'UTF-8'));
            if ($this->isValidNameToken($candidate)) {
                return $candidate;
            }
        }

        return '';
    }

    private function extractLastName(string $text): string
    {
        // "Nombre: Juan Pérez"
        if (preg_match('/\bnombre\s*[:\-=]\s*[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)/ui', $text, $m)) {
            return $this->formatName($m[1]);
        }
        // "se llama X Y"
        if (preg_match('/\bse\s+llama\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)/ui', $text, $m)) {
            return $this->formatName($m[1]);
        }
        // "Cliente[a][nuevo/a]: Juan Pérez"
        if (preg_match('/\bclient[ao]?(?:\s+nuev[oa])?\s*:\s*[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)/ui', $text, $m)) {
            return $this->formatName($m[1]);
        }
        // "Señora/Señor X Y"
        if (preg_match('/\b(?:señora?|señorita|sr\.?|sra\.?|don|doña)\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)/ui', $text, $m)) {
            return $this->formatName($m[1]);
        }
        // Línea inicial "Nombre Apellido,"
        if (preg_match('/^[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)\s*[,\n]/u', $text, $m)) {
            return $this->formatName($m[1]);
        }

        return '';
    }

    private function isValidNameToken(string $token): bool
    {
        $lower = mb_strtolower($token, 'UTF-8');
        return mb_strlen($lower, 'UTF-8') >= 2
            && !in_array($lower, array_map(fn($s) => mb_strtolower($s, 'UTF-8'), self::NAME_STOPWORDS));
    }

    private function formatName(string $raw): string
    {
        return ucwords(mb_strtolower(trim($raw), 'UTF-8'));
    }

    private function extractDni(string $text): ?string
    {
        // Negaciones explícitas → DNI ausente
        $negations = [
            '/no\s+(?:me\s+)?(?:dio|tiene|brindó|brindo|trajo|recuerda|sabe)\s+(?:su\s+)?d\.?n\.?i\.?/iu',
            '/sin\s+d\.?n\.?i\.?/iu',
            '/aún\s+no\s+(?:tiene\s+)?d\.?n\.?i\.?/iu',
            '/no\s+(?:tiene|recuerda)\s+d\.?n\.?i\.?/iu',
            '/d\.?n\.?i\.?\s+(?:no\s+)?(?:disponible|pendiente|por\s+dar)/iu',
            '/no\s+brindó\s+d\.?n\.?i\.?/iu',
        ];
        foreach ($negations as $p) {
            if (preg_match($p, $text)) return null;
        }

        // Etiquetado: "DNI: 12345678" / "DNI 12345678"
        if (preg_match('/\bd\.?n\.?i\.?\s*[:\s#]+(\d{8})\b/iu', $text, $m)) {
            return $m[1];
        }
        if (preg_match('/\b(?:cedula|cédula|documento)\s*[:\s]+(\d{8})\b/iu', $text, $m)) {
            return $m[1];
        }

        // Número de 8 dígitos único que NO sea teléfono (teléfonos empiezan en 9)
        preg_match_all('/\b(\d{8})\b/', $text, $all8);
        $nonPhone = array_filter($all8[1], fn($n) => $n[0] !== '9');
        if (count($nonPhone) === 1) {
            return array_values($nonPhone)[0];
        }

        return null;
    }

    private function extractPhone(string $text): string
    {
        // Etiquetado con prefijo
        if (preg_match(
            '/(?:celular|cel\.?|teléfono|telefono|tel\.?|número|numero|whatsapp|wsp|ws)\s*[:\s#]+([9]\d{8})/iu',
            $text,
            $m
        )) {
            return preg_replace('/\D/', '', $m[1]);
        }
        // Sin etiqueta: número peruano (9 dígitos empezando en 9)
        if (preg_match('/\b(9\d{8})\b/', $text, $m)) {
            return $m[1];
        }
        return '';
    }

    private function extractAge(string $text): ?int
    {
        $patterns = [
            '/tiene\s+(\d{1,3})\s+años/iu',
            '/como\s+(\d{1,3})\s+años/iu',
            '/(\d{1,3})\s+años\s+aprox/iu',
            '/(\d{1,3})\s+años(?:\s+de\s+edad)?/iu',
            '/edad\s*[:\s]+(\d{1,3})/iu',
        ];
        foreach ($patterns as $p) {
            if (preg_match($p, $text, $m)) {
                $age = (int) $m[1];
                if ($age >= 1 && $age <= 120) return $age;
            }
        }
        return null;
    }

    /**
     * Extrae ubicación con word-boundary matching.
     * Devuelve [$district, $city].
     * Nunca inventará ciudad a partir de términos médicos u otras palabras.
     */
    private function extractLocation(string $text): array
    {
        $lower = mb_strtolower($text, 'UTF-8');

        // Ordenar distritos por longitud descendente para evitar match parcial
        $districts = self::LIMA_DISTRICTS;
        usort($districts, fn($a, $b) => mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8'));

        // 1. Escanear Lima districts con word boundary
        foreach ($districts as $d) {
            if (preg_match('/\b' . preg_quote($d, '/') . '\b/iu', $lower)) {
                return [ucwords($d), 'Lima'];
            }
        }

        // 2. Patrón contextual: "vive en X" / "vive por X" / etc.
        if (preg_match(
            '/\b(?:vive\s+en|vive\s+por|vive\s+cerca\s+de|está\s+en|está\s+por|ubicad[oa]\s+en|domicilio\s+en|radica\s+en|queda\s+en)\s+([A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+(?:\s+[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ]+)?)?)/ui',
            $text,
            $m
        )) {
            $candidate = mb_strtolower(trim($m[1]), 'UTF-8');
            // Validar que no sea término médico
            if (!$this->isHealthTerm($candidate)) {
                // ¿Es ciudad peruana conocida?
                foreach (self::OTHER_CITIES as $c) {
                    if ($candidate === mb_strtolower($c, 'UTF-8')) {
                        return ['', ucfirst($c)];
                    }
                }
                // Candidato desconocido → guardarlo como distrito con baja certeza
                // Solo si parece un nombre propio real (2+ palabras o ≥5 chars)
                if (mb_strlen($candidate, 'UTF-8') >= 4) {
                    return [ucwords($candidate), ''];
                }
            }
        }

        // 3. Ciudades peruanas con word boundary
        foreach (self::OTHER_CITIES as $c) {
            if (preg_match('/\b' . preg_quote($c, '/') . '\b/iu', $lower)) {
                return ['', ucfirst($c)];
            }
        }

        return ['', ''];
    }

    private function isHealthTerm(string $term): bool
    {
        $healthTerms = array_map('mb_strtolower', array_keys($this->healthKeywords));
        return in_array(mb_strtolower($term, 'UTF-8'), $healthTerms);
    }

    private function extractHealthConditions(string $text): array
    {
        $found = [];
        $lower = mb_strtolower($text, 'UTF-8');
        foreach ($this->healthKeywords as $keyword => $condition) {
            if (mb_strpos($lower, $keyword) !== false) {
                if (!in_array($condition, $found)) {
                    $found[] = $condition;
                }
            }
        }
        return $found;
    }

    private function extractProducts(string $text): array
    {
        $found   = [];
        $lower   = mb_strtolower($text, 'UTF-8');
        $usedSku = [];

        foreach ($this->productKeywords as $keyword => [$name, $sku]) {
            if (in_array($sku, $usedSku)) continue;
            if (mb_strpos($lower, $keyword) === false) continue;

            $qty     = 1;
            $escaped = preg_quote($keyword, '/');
            $qtyPatterns = [
                '/(\d+)\s*(?:cajas?|frascos?|unidades?|sobres?)?\s*(?:de\s*)?' . $escaped . '/iu',
                '/(\d+)\s+' . $escaped . '/iu',
                '/' . $escaped . '\s*[x×]\s*(\d+)/iu',
            ];
            foreach ($qtyPatterns as $p) {
                if (preg_match($p, $text, $m)) {
                    $qty = (int) $m[1];
                    break;
                }
            }

            $found[]  = ['name' => $name, 'sku' => $sku, 'quantity' => max(1, $qty)];
            $usedSku[] = $sku;
        }

        return $found;
    }

    /**
     * Devuelve [$isoDate|null, $suggestionText].
     * $isoDate   → fecha exacta calculada, o null si es fuzzy/ausente.
     * $suggestion → texto legible cuando la fecha es aproximada.
     */
    private function extractFollowupDate(string $text): array
    {
        $lower = mb_strtolower($text, 'UTF-8');

        // --- Relativos exactos: "en X días" ---
        if (preg_match('/en\s+(\d+)\s+días?/iu', $text, $m)) {
            return [Carbon::today()->addDays((int) $m[1])->toDateString(), ''];
        }
        // "en X semanas"
        if (preg_match('/en\s+(\d+)\s+semanas?/iu', $text, $m)) {
            return [Carbon::today()->addWeeks((int) $m[1])->toDateString(), ''];
        }
        // "en una semana" / "en 1 semana"
        if (preg_match('/en\s+una\s+semana/iu', $text)) {
            return [Carbon::today()->addDays(7)->toDateString(), ''];
        }
        // "en dos semanas"
        if (preg_match('/en\s+dos\s+semanas/iu', $text)) {
            return [Carbon::today()->addDays(14)->toDateString(), ''];
        }
        // "en un mes"
        if (preg_match('/en\s+un\s+mes/iu', $text)) {
            return [Carbon::today()->addMonth()->toDateString(), ''];
        }

        // --- Fuzzy: "en unos días", "pronto", etc. → sugerencia sin fecha ---
        if (preg_match('/en\s+(?:unos?|algunos?|pocos?|varios?|ciertos?)\s+días?/iu', $text)) {
            return [null, 'En unos días (definir fecha manualmente)'];
        }
        if (preg_match('/(?:contactar|llamar|hablar(?:le)?)\s+(?:la\s+|le\s+|lo\s+)?pronto/iu', $text)) {
            return [null, 'Pronto (definir fecha manualmente)'];
        }

        // --- Relativos fijos (usar copy() para no mutar) ---
        $today = Carbon::today();
        $relatives = [
            'pasado mañana'    => $today->copy()->addDays(2),
            'mañana'           => $today->copy()->addDay(),
            'esta semana'      => $today->copy()->endOfWeek(),
            'fin de semana'    => $today->copy()->next('saturday'),
            'la próxima semana'=> $today->copy()->addWeek(),
            'próxima semana'   => $today->copy()->addWeek(),
            'próximo mes'      => $today->copy()->addMonth()->startOfMonth(),
            'el próximo mes'   => $today->copy()->addMonth()->startOfMonth(),
            'fin de mes'       => $today->copy()->endOfMonth(),
            'hoy'              => $today->copy(),
        ];
        foreach ($relatives as $keyword => $date) {
            if (mb_strpos($lower, $keyword) !== false) {
                return [$date->toDateString(), ''];
            }
        }

        // --- Fecha explícita dd/mm o dd/mm/yyyy ---
        if (preg_match('/\b(\d{1,2})\/(\d{1,2})(?:\/(\d{4}))?\b/', $text, $m)) {
            $year = isset($m[3]) && $m[3] ? (int) $m[3] : (int) date('Y');
            try {
                $date = Carbon::createFromDate($year, (int) $m[2], (int) $m[1]);
                if ($date->isFuture() || $date->isToday()) {
                    return [$date->toDateString(), ''];
                }
            } catch (\Exception $e) {
                // fecha inválida — ignorar
            }
        }

        return [null, ''];
    }

    private function extractAffiliationIntent(string $text): bool
    {
        $lower = mb_strtolower($text, 'UTF-8');
        foreach ($this->affiliationKeywords as $keyword) {
            if (mb_strpos($lower, $keyword) !== false) return true;
        }
        return false;
    }

    private function buildObservations(string $text, array $products): string
    {
        $parts = [];

        if (!empty($products)) {
            $prodList = implode(', ', array_map(fn($p) => "{$p['quantity']}x {$p['name']}", $products));
            $parts[] = "Productos mencionados: {$prodList}.";
        }

        $intentPatterns = [
            '/(?:quiere|desea|necesita|pide|solicita)[^.!?\n]{8,100}/iu',
            '/(?:comentó|mencionó|dijo|indica|señala)[^.!?\n]{8,100}/iu',
            '/(?:interesad[oa]\s+en)[^.!?\n]{8,100}/iu',
        ];
        foreach ($intentPatterns as $p) {
            if (preg_match_all($p, $text, $matches)) {
                foreach ($matches[0] as $match) {
                    $trimmed = trim($match);
                    if (mb_strlen($trimmed, 'UTF-8') > 15) {
                        $parts[] = ucfirst($trimmed) . '.';
                    }
                }
            }
        }

        return implode(' ', array_unique($parts));
    }

    // -------------------------------------------------------
    // CONFIANZA Y SUGERENCIAS
    // -------------------------------------------------------

    /**
     * Devuelve ['level' => 'alta'|'media'|'baja', 'issues' => [...]]
     */
    private function calculateConfidence(array $data, string $text): array
    {
        $score    = 0;
        $maxScore = 8;
        $issues   = [];

        // Nombre (peso 3)
        if ($data['first_name']) {
            $score += 2;
            if ($data['last_name']) $score += 1;
        } else {
            $issues[] = 'nombre_faltante';
        }

        // Contacto: teléfono o DNI (peso 2)
        if ($data['phone']) {
            $score += 2;
        } elseif ($data['dni']) {
            $score += 1;
            $issues[] = 'sin_telefono';
        } else {
            $issues[] = 'sin_contacto';
        }

        // Ubicación (peso 1)
        if ($data['district'] || $data['city']) {
            $score += 1;
        }

        // Contexto: salud o productos (peso 1)
        if (!empty($data['health_conditions']) || !empty($data['products_mentioned'])) {
            $score += 1;
        }

        // Seguimiento (peso 1)
        if ($data['next_followup_date']) {
            $score += 1;
        }

        // Penalización: seguimiento mencionado pero no resuelto a fecha
        if (
            preg_match('/\b(?:seguimiento|llamar|contactar|hablar|cita)\b/iu', $text)
            && !$data['next_followup_date']
            && !$data['followup_suggestion']
        ) {
            $issues[] = 'seguimiento_no_detectado';
        }

        $ratio = $score / $maxScore;

        if ($ratio >= 0.75 && !in_array('nombre_faltante', $issues) && !in_array('sin_contacto', $issues)) {
            return ['level' => 'alta', 'issues' => $issues];
        }
        if ($ratio >= 0.4 || $score >= 3) {
            return ['level' => 'media', 'issues' => $issues];
        }
        return ['level' => 'baja', 'issues' => $issues];
    }

    private function generateSuggestions(array $data, string $text): array
    {
        $suggestions = [];

        if (!$data['first_name']) {
            $suggestions[] = 'No se detectó nombre. Por favor ingrésalo manualmente.';
        }
        if (!$data['phone'] && !$data['dni']) {
            $suggestions[] = 'No se detectó teléfono ni DNI.';
        } elseif (!$data['phone']) {
            $suggestions[] = 'No se detectó número de celular.';
        }
        if ($data['followup_suggestion'] && !$data['next_followup_date']) {
            $suggestions[] = "Seguimiento aproximado detectado: «{$data['followup_suggestion']}». Define la fecha exacta.";
        }
        if (
            preg_match('/\b(?:seguimiento|llamar|contactar|hablar)\b/iu', $text)
            && !$data['next_followup_date']
            && !$data['followup_suggestion']
        ) {
            $suggestions[] = 'Se mencionó seguimiento pero no se pudo calcular una fecha. Agrégala manualmente.';
        }
        if (!$data['city'] && !$data['district']) {
            $suggestions[] = 'No se detectó ubicación. Puedes agregarla manualmente.';
        }
        if (empty($data['health_conditions'])) {
            $suggestions[] = 'No se detectaron problemas de salud. Agrégalos si los conoces.';
        }
        if (!empty($data['products_mentioned'])) {
            $suggestions[] = 'Se detectaron productos mencionados. Revisa las cantidades.';
        }
        if ($data['affiliation_intent']) {
            $suggestions[] = 'Intención de afiliación detectada. Recuerda registrarla en la ficha del contacto.';
        }

        return $suggestions;
    }

    // -------------------------------------------------------
    // UTILIDADES
    // -------------------------------------------------------

    private function normalizeText(string $text): string
    {
        $text = preg_replace('/\r\n|\r/', "\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);
        // Normalizar espacios alrededor de dos puntos
        $text = preg_replace('/\s*:\s*/', ': ', $text);
        return trim($text);
    }
}

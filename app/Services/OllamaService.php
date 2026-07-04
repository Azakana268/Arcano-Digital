<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class OllamaService
{
    public function interpret(string $question, array $cards): string
    {
        $prompt = $this->buildPrompt($question, $cards);

        try {
            $response = Http::timeout(90)->post(config('services.ollama.url'), [
                'model' => config('services.ollama.model'),
                'prompt' => $prompt,
                'stream' => false,
            ]);

            if ($response->successful() && filled($response->json('response'))) {
                return $this->cleanInterpretation($response->json('response'), $question, $cards);
            }
        } catch (Throwable) {
            //
        }

        return $this->fallbackInterpretation($question, $cards);
    }

    private function buildPrompt(string $question, array $cards): string
    {
        $theme = $this->detectTheme($question);
        $analysis = json_encode(
            $this->buildStructuredAnalysis($question, $cards, $theme),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        $forbiddenTerms = collect($this->cardNameAliases($cards))
            ->map(fn (string $term) => "- {$term}")
            ->implode("\n");

        return <<<PROMPT
Eres un orientador humano especializado en redactar reflexiones personales claras, especificas y cuidadosas.

OBJETIVO

Redacta una reflexion personalizada inspirada en el material privado entregado.
La respuesta debe conectar directamente con la consulta.
Cada parrafo debe desarrollar una idea concreta relacionada con la pregunta.
No generalices.
No escribas mensajes que podrian servir para cualquier consulta.
Nunca expliques como llegaste a la conclusion.

CONSULTA
{$question}

TEMA
{$theme}

MATERIAL PRIVADO
{$analysis}

PALABRAS QUE NO DEBEN APARECER
{$forbiddenTerms}

INSTRUCCIONES
- Usa todo el material privado para redactar una respuesta especifica.
- El material privado no debe citarse ni explicarse.
- No copies frases literales del material privado.
- No reutilices mas de tres palabras consecutivas del material privado.
- No menciones nombres de campos del material privado.
- No uses ninguna palabra de la lista de palabras que no deben aparecer.
- Si una idea del material privado parece contradictoria con otra, integrala de forma natural.
- La respuesta debe tener una estructura implicita: situacion actual, que merece atencion, recursos disponibles y actitud que favoreceria mejores resultados.
- No escribas titulos, listas ni vinetas.
- No saludes, no uses markdown, no uses negritas y no hagas preguntas.
- No afirmes hechos absolutos ni predigas el futuro.
- Evita frases vacias como "nueva etapa", "a lo largo del camino", "se acerca una transformacion" o "a nivel personal", salvo que sean necesarias para esta consulta.
- Escribe en espanol neutro, cercano y natural.
- Usa frases claras y actuales. Evita lenguaje rebuscado, solemne o arcaico.
- No uses palabras como "emanar", "manifestarse", "tejerse", "intrinsecamente", "abrid" o expresiones artificiales.
- Habla en segunda persona, usando "tu", "te" y "tus"; no escribas "el usuario" ni "la persona consultante".
- Revisa que la redaccion sea gramaticalmente correcta antes de responder.
- Extension: entre 180 y 320 palabras, en 2 o 3 parrafos.
PROMPT;
    }

    private function buildStructuredAnalysis(string $question, array $cards, string $theme): array
    {
        $signals = $this->analysisSignals($cards);

        return [
            'consulta' => $question,
            'tema' => $theme,
            'material' => [
                'a' => $this->currentSituation($theme, $signals),
                'b' => $this->analysisItems('strength', $theme, $signals),
                'c' => $this->analysisItems('challenge', $theme, $signals),
                'd' => $this->analysisItems('opportunity', $theme, $signals),
                'e' => $this->centralMessage($theme, $signals),
                'f' => $this->recommendedAttitude($theme, $signals),
            ],
        ];
    }

    private function detectTheme(string $question): string
    {
        $text = $this->normalizeText($question);

        return match (true) {
            preg_match('/\b(amor|pareja|relacion|vinculo|sentimiento|emocion|ex|romance)\b/u', $text) === 1 => 'amor y vinculos',
            preg_match('/\b(dinero|economia|economico|finanza|deuda|ahorro|ingreso|estabilidad|trabajo|laboral|empleo|negocio)\b/u', $text) === 1 => 'dinero, trabajo y estabilidad',
            preg_match('/\b(estudio|estudios|universidad|clase|carrera|aprender|academico|proyecto)\b/u', $text) === 1 => 'estudios y proyectos',
            preg_match('/\b(salud|bienestar|energia|cuerpo|descanso|ansiedad|estres)\b/u', $text) === 1 => 'bienestar personal',
            preg_match('/\b(familia|hogar|casa|madre|padre|hijo|hija)\b/u', $text) === 1 => 'familia y hogar',
            preg_match('/\b(decision|elegir|opcion|camino|duda|hacer)\b/u', $text) === 1 => 'decision importante',
            default => 'orientacion personal',
        };
    }

    private function analysisSignals(array $cards): array
    {
        $text = $this->normalizeText(collect($cards)->pluck('meaning')->implode(' '));
        $positions = collect($cards)->pluck('position')->countBy();

        return [
            'has_clarity' => preg_match('/claridad|verdad|decision|discernimiento|criterio|observacion|aprendizaje/u', $text) === 1,
            'has_emotion' => preg_match('/emocion|afecto|vinculo|dialogo|empatia|cuidado|ternura|pertenencia/u', $text) === 1,
            'has_material' => preg_match('/material|estabilidad|recursos|administracion|trabajo|practica|disciplina|oportunidad/u', $text) === 1,
            'has_pressure' => preg_match('/carga|tension|conflicto|cansancio|preocupacion|ansiedad|dolor|limite/u', $text) === 1,
            'has_change' => preg_match('/cambio|cierre|renovacion|transicion|movimiento|recomenzar|salida/u', $text) === 1,
            'has_patience' => preg_match('/paciencia|pausa|espera|calma|lento|prudencia|evaluacion/u', $text) === 1,
            'has_impulse' => preg_match('/impulso|accion|rapido|iniciativa|entusiasmo|valentia/u', $text) === 1,
            'blocked_count' => (int) (($positions['Invertida'] ?? 0) + ($positions['Lateral izquierda'] ?? 0)),
            'action_count' => (int) (($positions['Normal'] ?? 0) + ($positions['Lateral derecha'] ?? 0)),
        ];
    }

    private function currentSituation(string $theme, array $signals): string
    {
        $base = match ($theme) {
            'amor y vinculos' => 'hay una necesidad de mirar la calidad del vinculo, la comunicacion y los limites emocionales con mas honestidad',
            'dinero, trabajo y estabilidad' => 'conviene revisar con detalle como estas administrando recursos, responsabilidades y decisiones practicas',
            'estudios y proyectos' => 'el avance depende de ordenar prioridades, sostener disciplina y reconocer donde se esta acumulando cansancio',
            'bienestar personal' => 'tu equilibrio depende de escuchar senales de desgaste y recuperar habitos que te den estabilidad',
            'familia y hogar' => 'la convivencia o el entorno cercano piden conversaciones mas claras y una distribucion mas consciente de responsabilidades',
            'decision importante' => 'la eleccion necesita menos reaccion inmediata y mas evaluacion de consecuencias reales',
            default => 'este momento pide observar con mas precision tus prioridades, tus limites y el tipo de avance que quieres sostener',
        };

        if ($signals['has_pressure']) {
            return "{$base}, especialmente porque hay senales de presion o desgaste que no conviene ignorar";
        }

        if ($signals['has_change']) {
            return "{$base}, con una sensacion de cambio que necesita ser integrada con calma";
        }

        return $base;
    }

    private function analysisItems(string $type, string $theme, array $signals): array
    {
        $items = match ($type) {
            'strength' => [
                'capacidad para observar la situacion con mas criterio',
                'posibilidad de ordenar prioridades sin perder sensibilidad',
                'recursos internos para sostener un avance gradual',
            ],
            'challenge' => [
                'tendencia a cargar con mas de lo necesario',
                'riesgo de decidir desde cansancio, ansiedad o presion externa',
                'dificultad para distinguir entre una oportunidad real y una reaccion impulsiva',
            ],
            default => [
                'convertir la inquietud actual en una estrategia mas clara',
                'abrir espacio para decisiones mas coherentes con tus necesidades',
                'aprovechar lo aprendido para actuar con mas calma y precision',
            ],
        };

        if ($theme === 'dinero, trabajo y estabilidad') {
            $items[] = $type === 'challenge'
                ? 'desorden entre gastos, compromisos o responsabilidades laborales'
                : 'mejorar tu seguridad mediante planificacion y constancia';
        }

        if ($theme === 'amor y vinculos') {
            $items[] = $type === 'challenge'
                ? 'miedo a repetir patrones afectivos que ya produjeron desgaste'
                : 'expresar necesidades con mayor claridad y construir reciprocidad';
        }

        if ($theme === 'estudios y proyectos') {
            $items[] = $type === 'challenge'
                ? 'dispersion entre demasiadas tareas o expectativas'
                : 'transformar esfuerzo sostenido en progreso concreto';
        }

        if ($signals['has_patience']) {
            $items[] = 'dar tiempo a lo que necesita madurar antes de exigir resultados';
        }

        if ($signals['has_impulse']) {
            $items[] = 'usar la iniciativa sin convertirla en prisa';
        }

        return array_values(array_unique(array_slice($items, 0, 5)));
    }

    private function centralMessage(string $theme, array $signals): string
    {
        if ($signals['has_pressure'] && $signals['has_change']) {
            return 'el punto central es atravesar el cambio sin responder desde la saturacion';
        }

        if ($signals['has_material'] || $theme === 'dinero, trabajo y estabilidad') {
            return 'el punto central es ordenar recursos, compromisos y decisiones para ganar estabilidad real';
        }

        if ($signals['has_emotion'] || $theme === 'amor y vinculos') {
            return 'el punto central es reconocer que necesitas vinculos mas claros, reciprocos y emocionalmente honestos';
        }

        return 'el punto central es transformar la duda en una decision mas consciente y sostenible';
    }

    private function recommendedAttitude(string $theme, array $signals): string
    {
        $attitude = 'actuar con prudencia, claridad y disposicion a ajustar el plan';

        if ($signals['blocked_count'] > $signals['action_count']) {
            return "{$attitude}, dando prioridad a revisar bloqueos antes de avanzar";
        }

        if ($signals['action_count'] > $signals['blocked_count']) {
            return "{$attitude}, aprovechando el movimiento disponible sin perder perspectiva";
        }

        return $attitude;
    }

    private function fallbackInterpretation(string $question, array $cards): string
    {
        $theme = $this->detectTheme($question);

        return "Sobre '{$question}', este momento parece pedir una revision mas concreta de {$theme}. Hay senales de avance, pero tambien elementos que invitan a ordenar prioridades antes de tomar una decision impulsiva. La clave esta en mirar que parte de la situacion necesita mas claridad, que responsabilidades te estan pesando y que recursos puedes usar de forma mas inteligente.\n\nConviene prestar atencion a lo que se esta repitiendo, a los compromisos que consumen energia y a las decisiones que necesitan una base mas estable. Una actitud prudente, honesta y bien organizada puede ayudarte a transformar la inquietud actual en una decision mas clara y sostenible.";
    }

    private function cleanInterpretation(string $text, string $question, array $cards): string
    {
        $text = trim($text);
        $text = str_replace(['\\r\\n', '\\n', '\\r'], "\n", $text);
        $text = preg_replace([
            '/^okay[,\\s]+/i',
            '/^ok[,\\s]+/i',
            '/^claro[,\\s]+/i',
            '/^con gusto[,\\s]+/i',
            '/^vamos a[^.]*\\.\\s*/i',
            '/\\*\\*([^*]+)\\*\\*/',
        ], ['', '', '', '', '', '$1'], $text);

        $paragraphs = preg_split('/\R{2,}/', trim($text)) ?: [];
        $paragraphs = array_filter(array_map('trim', $paragraphs));
        $paragraphs = $this->removeDirectCardReferences($paragraphs, $cards);
        $paragraphs = array_slice($paragraphs, 0, 3);

        $cleaned = trim(implode("\n\n", $paragraphs));

        if (mb_strlen($cleaned) < 120 || $this->hasForbiddenContent($cleaned, $cards)) {
            return $this->fallbackInterpretation($question, $cards);
        }

        return $cleaned;
    }

    private function removeDirectCardReferences(array $paragraphs, array $cards): array
    {
        $aliases = $this->cardNameAliases($cards);
        $genericCardPattern = $this->forbiddenTarotPattern();

        return collect($paragraphs)
            ->flatMap(fn (string $paragraph) => preg_split('/(?<=[.!?])\s+/', $paragraph) ?: [])
            ->map(fn (string $sentence) => trim($sentence))
            ->filter(function (string $sentence) use ($aliases, $genericCardPattern) {
                if ($sentence === '') {
                    return false;
                }

                if ($this->containsCardName($sentence, $aliases)) {
                    return false;
                }

                return ! preg_match($genericCardPattern, $this->normalizeText($sentence));
            })
            ->chunk(4)
            ->map(fn ($chunk) => $chunk->implode(' '))
            ->values()
            ->all();
    }

    private function cardNameAliases(array $cards): array
    {
        return collect($cards)
            ->pluck('name')
            ->filter()
            ->flatMap(function (string $name) {
                $withoutArticle = preg_replace('/^(El|La|Los|Las)\\s+/iu', '', $name);

                return array_filter([
                    $name,
                    $withoutArticle,
                ]);
            })
            ->map(fn (string $name) => $this->normalizeText($name))
            ->filter(fn (string $name) => mb_strlen($name) >= 4)
            ->unique()
            ->values()
            ->all();
    }

    private function containsCardName(string $sentence, array $aliases): bool
    {
        $normalizedSentence = $this->normalizeText($sentence);

        foreach ($aliases as $alias) {
            if (preg_match('/\\b'.preg_quote($alias, '/').'\\b/u', $normalizedSentence)) {
                return true;
            }
        }

        return false;
    }

    private function hasForbiddenContent(string $text, array $cards): bool
    {
        return $this->containsCardName($text, $this->cardNameAliases($cards))
            || preg_match($this->forbiddenTarotPattern(), $this->normalizeText($text)) === 1;
    }

    private function forbiddenTarotPattern(): string
    {
        return '/\\b('.
            'carta\\s+\\d+|la carta|esta carta|cada carta|las cartas|'.
            'tarot|tirada|lectura|arcano|arcanos|simbolismo|universo|destino|predestinad[ao]s?|'.
            'usuario|consultante|persona consultante|'.
            'analisis|mensaje central|fortalezas|desafios|oportunidades|nota|material privado|'.
            'inevitable|inevitablemente|palpable|'.
            'emanar|manifestarse|tejerse|intrinsecamente|abrid|'.
            'posicion|posiciones|normal|normales|invertida|invertido|invertidas|invertidos|lateral|laterales|'.
            'copa|copas|espada|espadas|oro|oros|basto|bastos|'.
            'as|ases|sota|caballero|caballera|reina|rey|'.
            'mago|sacerdotisa|emperatriz|emperador|hierofante|papa|enamorad[ao]s?|'.
            'carro|justicia|ermitano|rueda|fortuna|fuerza|colgado|muerte|'.
            'templanza|diablo|torre|estrella|luna|sol|juicio|mundo'.
            ')\\b/u';
    }

    private function normalizeText(string $text): string
    {
        $text = mb_strtolower($text);
        $text = str_replace(['**', '*', '_', '`'], '', $text);
        $text = strtr($text, [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'ü' => 'u',
            'ñ' => 'n',
            'Á' => 'a',
            'É' => 'e',
            'Í' => 'i',
            'Ó' => 'o',
            'Ú' => 'u',
            'Ü' => 'u',
            'Ñ' => 'n',
        ]);
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $text = preg_replace('/[^a-z0-9\\s]/', ' ', $text) ?? $text;

        return trim(preg_replace('/\\s+/', ' ', $text) ?? $text);
    }
}

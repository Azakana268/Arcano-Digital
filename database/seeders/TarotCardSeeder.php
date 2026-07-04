<?php

namespace Database\Seeders;

use App\Models\TarotCard;
use Illuminate\Database\Seeder;

class TarotCardSeeder extends Seeder
{
    public function run(): void
    {
        $cards = [
        ['name' => 'El Loco', 'arcana' => 'Mayor', 'meaning' => 'Inicio espontaneo, libertad y salto de fe.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Mago', 'arcana' => 'Mayor', 'meaning' => 'Voluntad, recursos disponibles y accion consciente.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Sacerdotisa', 'arcana' => 'Mayor', 'meaning' => 'Intuicion, silencio y conocimiento interno.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Emperatriz', 'arcana' => 'Mayor', 'meaning' => 'Creatividad, cuidado y crecimiento material.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Emperador', 'arcana' => 'Mayor', 'meaning' => 'Orden, estructura y decisiones firmes.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Hierofante', 'arcana' => 'Mayor', 'meaning' => 'Aprendizaje, tradicion y guia espiritual.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'Los Enamorados', 'arcana' => 'Mayor', 'meaning' => 'Eleccion importante, vinculo y coherencia de valores.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Carro', 'arcana' => 'Mayor', 'meaning' => 'Avance, disciplina y direccion clara.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Fuerza', 'arcana' => 'Mayor', 'meaning' => 'Coraje tranquilo, paciencia y dominio emocional.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Ermitano', 'arcana' => 'Mayor', 'meaning' => 'Busqueda interior, pausa y sabiduria personal.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Rueda de la Fortuna', 'arcana' => 'Mayor', 'meaning' => 'Cambio de ciclo, oportunidad y movimiento.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Justicia', 'arcana' => 'Mayor', 'meaning' => 'Equilibrio, consecuencia y verdad objetiva.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Colgado', 'arcana' => 'Mayor', 'meaning' => 'Nueva perspectiva, espera y entrega consciente.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Muerte', 'arcana' => 'Mayor', 'meaning' => 'Cierre transformador y renovacion profunda.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Templanza', 'arcana' => 'Mayor', 'meaning' => 'Integracion, calma y armonia gradual.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Diablo', 'arcana' => 'Mayor', 'meaning' => 'Apego, tentacion y patrones que limitan.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Torre', 'arcana' => 'Mayor', 'meaning' => 'Ruptura necesaria, revelacion y cambio brusco.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Estrella', 'arcana' => 'Mayor', 'meaning' => 'Esperanza, sanacion y confianza renovada.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'La Luna', 'arcana' => 'Mayor', 'meaning' => 'Dudas, imaginacion y emociones ocultas.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Sol', 'arcana' => 'Mayor', 'meaning' => 'Claridad, alegria y energia vital.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Juicio', 'arcana' => 'Mayor', 'meaning' => 'Llamado interior, evaluacion y despertar.', 'image_path' => '/images/tarot/card-placeholder.svg'],
        ['name' => 'El Mundo', 'arcana' => 'Mayor', 'meaning' => 'Culminacion, logro y cierre de etapa.', 'image_path' => '/images/tarot/card-placeholder.svg']
        ];

        $minorArcana = [
            'Bastos' => [
                'As' => 'Impulso inicial, energia creativa y deseo de avanzar.',
                'Dos' => 'Planificacion, decision y vision de futuro.',
                'Tres' => 'Expansion, espera activa y oportunidades en camino.',
                'Cuatro' => 'Celebracion, estabilidad temporal y apoyo cercano.',
                'Cinco' => 'Tension, competencia y necesidad de ordenar prioridades.',
                'Seis' => 'Reconocimiento, avance visible y confianza recuperada.',
                'Siete' => 'Defensa de limites, perseverancia y posicion personal.',
                'Ocho' => 'Movimiento rapido, noticias y cambios que se aceleran.',
                'Nueve' => 'Resistencia, cansancio y proteccion de lo logrado.',
                'Diez' => 'Carga excesiva, responsabilidad y necesidad de alivio.',
                'Sota' => 'Curiosidad, iniciativa joven y entusiasmo exploratorio.',
                'Caballero' => 'Accion intensa, impulso y valentia con riesgo de prisa.',
                'Reina' => 'Carisma, seguridad interior y creatividad calida.',
                'Rey' => 'Liderazgo, vision y dominio de la energia propia.',
            ],
            'Copas' => [
                'As' => 'Apertura emocional, afecto nuevo y sensibilidad disponible.',
                'Dos' => 'Encuentro, reciprocidad y dialogo desde el corazon.',
                'Tres' => 'Alegria compartida, amistad y celebracion afectiva.',
                'Cuatro' => 'Apatia, pausa emocional y necesidad de mirar otra opcion.',
                'Cinco' => 'Perdida, duelo y aprendizaje de lo que aun permanece.',
                'Seis' => 'Nostalgia, memoria afectiva y ternura del pasado.',
                'Siete' => 'Opciones, fantasia y necesidad de elegir con claridad.',
                'Ocho' => 'Desapego, busqueda interior y salida de lo insuficiente.',
                'Nueve' => 'Satisfaccion personal, gratitud y deseo cumplido.',
                'Diez' => 'Armonia afectiva, pertenencia y plenitud compartida.',
                'Sota' => 'Mensaje sensible, intuicion emocional y apertura amable.',
                'Caballero' => 'Propuesta, romanticismo y movimiento guiado por emociones.',
                'Reina' => 'Empatia, cuidado profundo e inteligencia emocional.',
                'Rey' => 'Madurez emocional, calma y expresion afectiva estable.',
            ],
            'Espadas' => [
                'As' => 'Claridad mental, verdad y decision precisa.',
                'Dos' => 'Indecision, bloqueo y necesidad de mirar lo evitado.',
                'Tres' => 'Dolor, sinceridad dificil y liberacion emocional.',
                'Cuatro' => 'Descanso, pausa mental y recuperacion necesaria.',
                'Cinco' => 'Conflicto, desgaste y victoria que puede costar demasiado.',
                'Seis' => 'Transicion, distancia saludable y paso hacia calma.',
                'Siete' => 'Estrategia, reserva y cuidado con verdades incompletas.',
                'Ocho' => 'Limitacion mental, miedo y salida posible con perspectiva.',
                'Nueve' => 'Preocupacion, ansiedad y pensamientos que piden contencion.',
                'Diez' => 'Cierre doloroso, limite final y posibilidad de recomenzar.',
                'Sota' => 'Observacion, aprendizaje y comunicacion alerta.',
                'Caballero' => 'Rapidez mental, confrontacion y accion directa.',
                'Reina' => 'Discernimiento, independencia y honestidad sobria.',
                'Rey' => 'Autoridad intelectual, justicia y criterio firme.',
            ],
            'Oros' => [
                'As' => 'Oportunidad material, inicio estable y semilla concreta.',
                'Dos' => 'Equilibrio practico, adaptacion y manejo de prioridades.',
                'Tres' => 'Trabajo conjunto, aprendizaje y construccion paciente.',
                'Cuatro' => 'Seguridad, control y apego a lo conocido.',
                'Cinco' => 'Carencia, vulnerabilidad y necesidad de pedir apoyo.',
                'Seis' => 'Intercambio, generosidad y equilibrio entre dar y recibir.',
                'Siete' => 'Paciencia, evaluacion y resultados que maduran lento.',
                'Ocho' => 'Practica, disciplina y mejora por constancia.',
                'Nueve' => 'Autonomia, bienestar y disfrute de lo construido.',
                'Diez' => 'Legado, estabilidad familiar y logro sostenido.',
                'Sota' => 'Aprendizaje practico, oportunidad y enfoque inicial.',
                'Caballero' => 'Responsabilidad, avance lento y compromiso constante.',
                'Reina' => 'Cuidado material, abundancia sensata y proteccion.',
                'Rey' => 'Estabilidad, administracion y confianza en lo concreto.',
            ],
        ];

        foreach ($minorArcana as $suit => $cardsBySuit) {
            foreach ($cardsBySuit as $rank => $meaning) {
                $cards[] = [
                    'name' => "{$rank} de {$suit}",
                    'arcana' => 'Menor',
                    'meaning' => $meaning,
                    'image_path' => '/images/tarot/card-placeholder.svg',
                ];
            }
        }

        foreach ($cards as $card) {
            TarotCard::updateOrCreate(['name' => $card['name']], $card);
        }
    }
}

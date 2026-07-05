# Arcano Digital: Tarot asistido por IA con Ollama

Proyecto academico desarrollado para demostrar el uso progresivo de Git y repositorios distribuidos mediante una aplicacion web construida con Laravel, Vue, MySQL y Ollama local.

## Objetivo

Permitir que una persona escriba una pregunta, genere una lectura con cartas aleatorias, visualice cada carta con su posicion y reciba una interpretacion general redactada con apoyo de Ollama. El sistema guarda el historial en MySQL y permite revisar lecturas anteriores.

## Funcionalidades

- Nueva consulta desde pantalla principal.
- Cantidad aleatoria de cartas entre 3 y 20.
- Posiciones aleatorias: Normal, Invertida, Lateral izquierda y Lateral derecha.
- Selector de mazo visual.
- Cartas con efecto de volteo para revisar significado.
- Interpretacion general generada con Ollama local.
- Fallback local si Ollama no responde.
- Pagina de preguntas recomendadas.
- Historial de lecturas.
- Detalle de lectura anterior.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL
- Laragon recomendado para entorno local
- Ollama instalado localmente
- Modelo de Ollama, por ejemplo `llama3.2` o `gemma3:1b`

## Instalacion en Laragon

1. Copiar el proyecto en `C:\laragon\www\arcano-digital`.
2. Crear una base de datos MySQL llamada `arcano_digital`.
3. Ejecutar `composer install`.
4. Ejecutar `npm install`.
5. Copiar `.env.example` como `.env`.
6. Ejecutar `php artisan key:generate`.
7. Configurar la conexion MySQL en `.env`.
8. Ejecutar `php artisan migrate`.
9. Ejecutar `php artisan db:seed --class=TarotCardSeeder`.
10. Ejecutar `npm run build`.
11. Abrir el sitio con `php artisan serve` o desde Laragon.

## Configuracion de .env

Ejemplo de configuracion local:

```env
APP_NAME="Arcano Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://arcano-digital.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arcano_digital
DB_USERNAME=root
DB_PASSWORD=

OLLAMA_URL=http://localhost:11434/api/generate
OLLAMA_MODEL=gemma3:1b
```

## Ollama

El proyecto incluye un instalador de apoyo para Windows:

```bat
scripts\instalar_ollama.bat
```

Tambien puede instalarse manualmente desde:

```text
https://ollama.com/download
```

Descargar un modelo:

```bash
ollama pull gemma3:1b
```

Si Ollama no responde, `OllamaService` entrega una interpretacion alternativa local para que el sistema siga funcionando durante la evaluacion.

## Mazos visuales

Las imagenes de cartas se organizan en subcarpetas dentro de:

```text
public/images/tarot/
```

El mazo incluido por defecto es:

```text
public/images/tarot/mazo_placeholder/placeholder.png
```

Para agregar otro mazo, crear una carpeta con prefijo `mazo_`, por ejemplo:

```text
public/images/tarot/mazo_clasico/
public/images/tarot/mazo_dorado/
```

Si una carta no tiene imagen exacta, el sistema usa el placeholder del mazo.

## Comandos principales

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=TarotCardSeeder
npm run build
php artisan serve
```

## Flujo del sistema

1. El usuario escribe o selecciona una pregunta.
2. Laravel valida la solicitud.
3. El usuario puede seleccionar un mazo visual detectado desde `public/images/tarot/`.
4. `TarotDeckService` define una cantidad entre 3 y 20 cartas con una decision aleatoria elaborada.
5. `CardPositionService` asigna una posicion aleatoria a cada carta.
6. El backend prepara un analisis abstracto a partir de las cartas y la pregunta.
7. `OllamaService` usa ese analisis privado para redactar una interpretacion general sin exponer nombres de cartas.
8. La lectura, interpretacion, mazo usado e imagen de cada carta se guardan en MySQL.
9. Vue muestra cartas, volteo de significado, interpretacion e historial.

## Ramas y evaluacion Git

El desarrollo se organiza con una rama principal `main` y ramas de desarrollo por funcionalidad, por ejemplo:

- `feature/database`
- `feature/tarot-reading`
- `feature/ollama`
- `feature/frontend`
- `feature/history`
- `feature/decks`
- `feature/card-flip`

Durante el desarrollo se integran cambios mediante `git merge`, incluyendo merges no fast-forward para evidenciar integracion de ramas. Tambien se contempla un conflicto manual en `resources/js/App.vue` para demostrar resolucion de conflictos.

## Declaracion de uso de IA

Este proyecto usa IA local mediante Ollama para generar una interpretacion textual de apoyo. La respuesta se presenta como contenido reflexivo y no como consejo profesional, medico, legal o financiero.

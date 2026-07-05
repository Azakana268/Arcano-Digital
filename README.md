# Arcano Digital: Tarot asistido por IA con Ollama

Proyecto academico para demostrar uso progresivo de Git y repositorios distribuidos mediante una aplicacion Laravel, Vue, MySQL y Ollama local.

## Objetivo

Permitir que una persona escriba una pregunta, genere una lectura de tarot con cantidad aleatoria de cartas, visualice las posiciones de cada carta y reciba una interpretacion general generada por Ollama. El sistema guarda cada lectura en MySQL y permite revisar el historial.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL
- Laragon recomendado para entorno local
- Ollama instalado localmente
- Modelo de Ollama, por ejemplo `llama3.2`

## Instalacion en Laragon

1. Copiar la carpeta del proyecto en `C:\laragon\www\oraculo-local`.
2. Crear una base de datos MySQL llamada `oraculo_local`.
3. Ejecutar `composer install`.
4. Ejecutar `npm install`.
5. Copiar `.env.example` como `.env`.
6. Ejecutar `php artisan key:generate`.
7. Configurar la conexion MySQL en `.env`.
8. Ejecutar `php artisan migrate --seed`.
9. Ejecutar `npm run dev`.
10. Abrir el sitio desde Laragon o con `php artisan serve`.

## Configuracion de Ollama

El proyecto incluye un instalador de apoyo para Windows:

```bat
scripts\instalar_ollama.bat
```

Ese archivo verifica si Ollama ya existe, intenta instalarlo con `winget` y descarga el modelo `llama3.2`. Si la instalacion automatica no esta disponible, abre la pagina oficial de descarga.

```env
OLLAMA_URL=http://localhost:11434/api/generate
OLLAMA_MODEL=gemma3:1b
```

Antes de usar la IA local:

```bash
ollama pull gemma3:1b
ollama serve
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

Dentro de cada carpeta se pueden subir imagenes con nombres equivalentes a las cartas, por ejemplo `as de copas.png`, `2 de espadas.png`, `el loco.png` o `la estrella.webp`. Si una carta no tiene imagen exacta, el sistema usa `placeholder.png`, `card-placeholder` o `dorso` del mismo mazo.

## Comandos principales

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

## Flujo del sistema

1. El usuario escribe una pregunta.
2. Laravel valida la solicitud.
3. El usuario puede seleccionar un mazo visual detectado desde `public/images/tarot/`.
4. `TarotDeckService` define una cantidad entre 3 y 20 cartas con una decision aleatoria elaborada y las selecciona aleatoriamente.
5. `CardPositionService` asigna una posicion entre Normal, Invertida, Lateral izquierda y Lateral derecha.
6. `OllamaService` envia pregunta, indice, nombre, posicion y significado base a Ollama.
7. La lectura, interpretacion, mazo usado e imagen de cada carta se guardan en MySQL.
8. Vue muestra cartas, significado seleccionado, interpretacion e historial.

## Ramas y evaluacion Git

El proyecto fue organizado para trabajarse con ramas: `main`, `feature/database`, `feature/tarot-reading`, `feature/ollama`, `feature/frontend`, `feature/history` y `feature/documentation`. Las carpetas `commit_01` a `commit_15` incluyen el estado progresivo del proyecto y los comandos sugeridos para reconstruir el historial.

Tambien se documenta un conflicto de merge en `resources/js/App.vue`, provocado al editar el titulo visual desde dos ramas distintas. La resolucion queda aplicada en el commit 12.

## Declaracion de uso de IA

Este proyecto usa IA local mediante Ollama para generar una interpretacion textual de apoyo. La lectura se presenta como contenido reflexivo y no como consejo profesional, medico, legal o financiero.

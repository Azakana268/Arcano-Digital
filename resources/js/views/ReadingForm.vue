<template>
  <section class="hero-panel">
    <p class="eyebrow">Lecturas intuitivas con IA</p>
    <h1>Arcano Digital</h1>
    <h2>¿Qué deseas descubrir hoy?</h2>
    <p class="hero-copy">Formula tu consulta y permite que los arcanos revelen una nueva perspectiva.</p>
  </section>

  <section class="card-minimal reading-form">
    <div class="deck-field">
      <label for="deck">Mazo visual</label>
      <select id="deck" v-model="selectedDeck" class="form-control deck-select">
        <option v-for="deck in decks" :key="deck.value" :value="deck.value">
          {{ deck.label }}
        </option>
      </select>
    </div>

    <label for="question">¿Qué quieres consultar?</label>
    <textarea
      id="question"
      v-model="question"
      class="form-control"
      style="resize: none;"
      rows="5"
      placeholder="Ej: ¿Qué energía acompaña mi camino en este momento?"
    ></textarea>

    <div class="form-actions split-actions">
      <RouterLink to="/preguntas" class="btn-minimal">Ver preguntas sugeridas</RouterLink>
      <button class="btn-gold progress-button" :class="{ 'is-loading': loading }" :disabled="loading" @click="createReading">
        <span v-if="loading" class="progress-fill" :style="{ width: `${progress}%` }"></span>
        <span class="progress-label">{{ loading ? 'Concentrando energías' : 'Consultar el oráculo' }}</span>
      </button>
    </div>

    <p v-if="error" class="alert-error">{{ error }}</p>
  </section>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const question = ref('');
const loading = ref(false);
const progress = ref(0);
const error = ref('');
const decks = ref([{ value: 'mazo_placeholder', label: 'Mazo placeholder', is_default: true }]);
const selectedDeck = ref('mazo_placeholder');

async function loadDecks() {
  try {
    const { data } = await axios.get('/api/decks');
    decks.value = data.length ? data : decks.value;
    if (!decks.value.some((deck) => deck.value === selectedDeck.value)) {
      selectedDeck.value = decks.value.find((deck) => deck.is_default)?.value ?? decks.value[0].value;
    }
  } catch (exception) {
    decks.value = [{ value: 'mazo_placeholder', label: 'Mazo placeholder', is_default: true }];
    selectedDeck.value = 'mazo_placeholder';
  }
}

async function createReading() {
  error.value = '';
  loading.value = true;
  progress.value = 0;

  try {
    const duration = randomDuration(2000, 8000);
    const readingRequest = axios.post('/api/readings', { question: question.value, deck: selectedDeck.value });
    const progressRequest = runProgress(duration);
    const [{ data }] = await Promise.all([readingRequest, progressRequest]);
    await router.push(`/lectura/${data.id}`);
  } catch (exception) {
    const validationErrors = exception.response?.data?.errors;
    error.value = validationErrors?.deck?.[0]
      ?? validationErrors?.question?.[0]
      ?? exception.response?.data?.message
      ?? 'No se pudo generar la lectura.';

    if (validationErrors?.deck) {
      await loadDecks();
    }
  } finally {
    loading.value = false;
    progress.value = 0;
  }
}

function randomDuration(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

function runProgress(duration) {
  return new Promise((resolve) => {
    const start = performance.now();

    function tick(now) {
      const elapsed = now - start;
      progress.value = Math.min(100, Math.round((elapsed / duration) * 100));

      if (elapsed >= duration) {
        progress.value = 100;
        resolve();
        return;
      }

      requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
  });
}

function syncQuestionFromRoute() {
  if (typeof route.query.q === 'string' && route.query.q.trim() !== '') {
    question.value = route.query.q;
  }
}

onMounted(async () => {
  syncQuestionFromRoute();
  await loadDecks();  
});

watch(() => route.query.q, syncQuestionFromRoute);
</script>

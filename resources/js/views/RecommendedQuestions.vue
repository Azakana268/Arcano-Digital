<template>
  <section class="section-heading">
    <p class="eyebrow">Preguntas recomendadas</p>
    <h1>Elige una consulta para comenzar</h1>
    <p>Selecciona el tema que mas se acerque a tu momento. El oraculo abrira la lectura y te llevara directo al resultado.</p>
  </section>

  <section class="recommended-section standalone-recommendations">
    <div class="recommended-grid">
      <article v-for="item in recommendedQuestions" :key="item.question" class="recommended-card">
        <div class="recommended-card-head">
          <span class="recommended-icon">{{ item.icon }}</span>
          <h3>{{ item.title }}</h3>
        </div>
        <p>{{ item.description }}</p>
        <button
          class="recommended-action progress-button"
          :class="{ 'is-loading': loadingQuestion === item.question }"
          :disabled="loadingQuestion !== ''"
          @click="createReadingFromQuestion(item.question)"
        >
          <span
            v-if="loadingQuestion === item.question"
            class="progress-fill"
            :style="{ width: `${progress}%` }"
          ></span>
          <span class="progress-label">
            {{ loadingQuestion === item.question ? 'Concentrando energias' : 'Usar pregunta' }}
          </span>
        </button>
      </article>
    </div>

    <p v-if="error" class="alert-error">{{ error }}</p>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { recommendedQuestions } from '../data/recommendedQuestions';

const router = useRouter();
const loadingQuestion = ref('');
const progress = ref(0);
const error = ref('');

async function createReadingFromQuestion(question) {
  error.value = '';
  loadingQuestion.value = question;
  progress.value = 0;

  try {
    const duration = randomDuration(2000, 8000);
    const readingRequest = axios.post('/api/readings', {
      question,
      deck: 'mazo_placeholder'
    });
    const progressRequest = runProgress(duration);
    const [{ data }] = await Promise.all([readingRequest, progressRequest]);
    await router.push(`/lectura/${data.id}`);
  } catch (exception) {
    error.value = exception.response?.data?.message ?? 'No se pudo generar la lectura.';
  } finally {
    loadingQuestion.value = '';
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
</script>

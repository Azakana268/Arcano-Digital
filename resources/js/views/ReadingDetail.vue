<template>
  <section v-if="reading" class="result-hero">
    <div>
      <p class="eyebrow">{{ isHistoryView ? 'Lectura guardada' : 'Tu lectura está lista' }}</p>
      <h1>{{ reading.question }}</h1>
      <p>{{ reading.cards.length }} cartas · {{ reading.created_at }}</p>
    </div>
    <div class="result-actions">
      <RouterLink :to="backLink" class="btn-minimal">{{ backLabel }}</RouterLink>
      <RouterLink to="/" class="btn-gold">Nueva lectura</RouterLink>
    </div>
  </section>

  <section v-if="reading" class="result-layout">
    <div class="result-cards-panel">
      <p class="eyebrow">Cartas de la lectura</p>
      <TarotCardGrid :cards="reading.cards" />
    </div>

    <aside class="result-side-panel">
      <section class="card-minimal interpretation-panel">
        <p class="eyebrow">Mensaje de la lectura</p>
        <p v-for="paragraph in interpretationParagraphs(reading.ai_interpretation)" :key="paragraph">{{ paragraph }}</p>
      </section>
    </aside>
  </section>

  <section v-else class="card-minimal loading-panel">
    <p class="eyebrow">Cargando lectura</p>
    <p>Preparando las cartas y la interpretación.</p>
  </section>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import TarotCardGrid from '../components/TarotCardGrid.vue';

const route = useRoute();
const reading = ref(null);

const isHistoryView = computed(() => route.name === 'history.show');
const backLink = computed(() => (isHistoryView.value ? '/historial' : '/'));
const backLabel = computed(() => (isHistoryView.value ? 'Volver al historial' : 'Nueva consulta'));

async function loadReading() {
  reading.value = null;

  const { data } = await axios.get(`/api/readings/${route.params.id}`);
  reading.value = data;
}

function interpretationParagraphs(text) {
  return String(text ?? '')
    .replace(/\\r\\n|\\n|\\r/g, '\n')
    .split(/\n+/)
    .map((paragraph) => paragraph.trim())
    .filter(Boolean);
}

onMounted(loadReading);
watch(() => route.params.id, loadReading);
</script>

<template>
  <section class="card-minimal">
    <p class="eyebrow">Lecturas guardadas</p>
    <h1>Historial</h1>
    <div class="history-table">
      <RouterLink v-for="reading in readings" :key="reading.id" class="history-row" :to="`/historial/${reading.id}`">
        <span>#{{ reading.id }}</span>
        <strong>{{ reading.question }}</strong>
        <small>{{ reading.cards_count }} cartas - {{ reading.created_at }}</small>
      </RouterLink>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';

const readings = ref([]);

onMounted(async () => {
  const { data } = await axios.get('/api/readings');
  readings.value = data;
});
</script>

<template>
  <section class="meaning-panel">
    <div>
      <p class="eyebrow">Significado seleccionado</p>
      <h2>Carta {{ card.card_index }}: {{ card.name }}</h2>
    </div>
    <p><strong>Posicion:</strong> {{ card.position }}</p>
    <p>{{ card.meaning }}</p>
  </section>
</template>

<script setup>
defineProps({ card: { type: Object, required: true } });
</script>

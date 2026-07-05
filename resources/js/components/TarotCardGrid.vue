<template>
  <section class="cards-grid">
    <article
      v-for="card in cards"
      :key="`${card.card_index}-${card.name}`"
      class="tarot-card-shell"
      :class="{ 'is-flipped': flippedCards.has(cardKey(card)) }"
      @click="toggleCard(card)"
    >
      <div class="tarot-flip">
        <div class="tarot-face tarot-face-front">
          <div class="tarot-card" :class="card.position_class">
            <img :src="card.image_path" :alt="card.name">
          </div>
          <div class="card-caption">
            <strong>{{ card.name }}</strong>
            <small>{{ card.position }}</small>
          </div>
        </div>

        <div class="tarot-face tarot-face-back">
          <p class="eyebrow">Significado</p>
          <h3>{{ card.name }}</h3>
          <p><strong>Posicion:</strong> {{ card.position }}</p>
          <p>{{ card.meaning }}</p>
        </div>
      </div>
    </article>
  </section>
</template>

<script setup>
import { ref } from 'vue';

defineProps({ cards: { type: Array, required: true } });

const flippedCards = ref(new Set());

function cardKey(card) {
  return `${card.card_index}-${card.name}`;
}

function toggleCard(card) {
  const nextCards = new Set(flippedCards.value);
  const key = cardKey(card);

  if (nextCards.has(key)) {
    nextCards.delete(key);
  } else {
    nextCards.add(key);
  }

  flippedCards.value = nextCards;
}
</script>

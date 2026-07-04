import { createRouter, createWebHistory } from 'vue-router';
import ReadingForm from './views/ReadingForm.vue';
import HistoryList from './views/HistoryList.vue';
import ReadingDetail from './views/ReadingDetail.vue';
import RecommendedQuestions from './views/RecommendedQuestions.vue';

const routes = [
  { path: '/', name: 'reading', component: ReadingForm },
  { path: '/preguntas', name: 'questions', component: RecommendedQuestions },
  { path: '/lectura/:id', name: 'reading.show', component: ReadingDetail },
  { path: '/historial', name: 'history', component: HistoryList },
  { path: '/historial/:id', name: 'history.show', component: ReadingDetail },
];

export default createRouter({ history: createWebHistory(), routes });

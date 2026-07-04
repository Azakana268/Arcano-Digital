<template>
  <header class="site-header">
    <nav class="site-nav">
      <RouterLink to="/" class="brand">Arcano Digital</RouterLink>

      <div class="nav-links">
        <RouterLink to="/preguntas" class="nav-link">Preguntas</RouterLink>
        <RouterLink to="/historial" class="nav-link">Historial</RouterLink>
        <RouterLink to="/" class="btn-gold nav-cta">Consultar</RouterLink>
      </div>
    </nav>
  </header>

  <main class="app-shell">
    <RouterView />
  </main>
</template>

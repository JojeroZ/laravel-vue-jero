<template>
  <div class="container mt-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 shadow-sm p-3">
      <span class="navbar-brand">🎓 Gestión Académica</span>
      <div class="navbar-nav">
        <router-link to="/cursos" class="nav-link" active-class="active fw-bold">Cursos</router-link>
        <router-link to="/estudiantes" class="nav-link" active-class="active fw-bold">Estudiantes</router-link>
      </div>
    </nav>

    <router-view></router-view>
  </div>
</template>

<style scoped>
.active { color: #0d6efd !important; }
</style>
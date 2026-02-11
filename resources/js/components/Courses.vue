<template>
  <div class="container">
    <h2>Gestión de Cursos</h2>
    
    <div class="form-group mb-4">
      <input v-model="form.name" placeholder="Nombre del curso" class="form-control mb-2">
      <textarea v-model="form.description" placeholder="Descripción" class="form-control mb-2"></textarea>
      <button @click="guardar" class="btn btn-primary">
        {{ editando ? 'Actualizar' : 'Crear Curso' }}
      </button>
      <button v-if="editando" @click="resetForm" class="btn btn-secondary">Cancelar</button>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="curso in cursos" :key="curso.id">
          <td>{{ curso.name }}</td>
          <td>{{ curso.description }}</td>
          <td>
            <button @click="editar(curso)" class="btn btn-sm btn-warning">Editar</button>
            <button @click="borrar(curso.id)" class="btn btn-sm btn-danger">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  data() {
    return {
      cursos: [],
      form: { id: null, name: '', description: '' },
      editando: false,
      apiBase: '/api/courses' // Ruta de tu API
    }
  },
  methods: {
    async cargarCursos() {
      const res = await fetch(this.apiBase);
      this.cursos = await res.json();
    },
    async guardar() {
      const metodo = this.editando ? 'PUT' : 'POST';
      const url = this.editando ? `${this.apiBase}/${this.form.id}` : this.apiBase;

      await fetch(url, {
        method: metodo,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(this.form)
      });
      this.resetForm();
      this.cargarCursos();
    },
    editar(curso) {
      this.form = { ...curso };
      this.editando = true;
    },
    async borrar(id) {
      if (confirm('¿Seguro?')) {
        await fetch(`${this.apiBase}/${id}`, { method: 'DELETE' });
        this.cargarCursos();
      }
    },
    resetForm() {
      this.form = { id: null, name: '', description: '' };
      this.editando = false;
    }
  },
  mounted() {
    this.cargarCursos();
  }
}
</script>
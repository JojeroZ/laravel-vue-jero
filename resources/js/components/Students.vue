<template>
  <div class="container mt-4">
    <h2 class="mb-3">Gestión de Estudiantes</h2>

    <div class="card p-4 mb-4 shadow-sm">
      <h4 class="text-secondary">{{ editando ? 'Actualizar Estudiante' : 'Registrar Nuevo Estudiante' }}</h4>
      <div class="row g-3">
        <div class="col-md-4">
          <input v-model="form.name" type="text" placeholder="Nombre completo" class="form-control">
        </div>
        <div class="col-md-4">
          <input v-model="form.email" type="email" placeholder="Correo electrónico" class="form-control">
        </div>
        <div class="col-md-4">
          <select v-model="form.course_id" class="form-select">
            <option :value="null" disabled>Selecciona un curso</option>
            <option v-for="curso in cursos" :key="curso.id" :value="curso.id">
              {{ curso.name }}
            </option>
          </select>
        </div>
      </div>
      <div class="mt-3">
        <button @click="guardar" class="btn btn-success me-2">
          {{ editando ? 'Guardar Cambios' : 'Registrar' }}
        </button>
        <button v-if="editando" @click="resetForm" class="btn btn-outline-secondary">Cancelar</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover border">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Curso Asignado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="est in estudiantes" :key="est.id">
            <td>{{ est.id }}</td>
            <td>{{ est.name }}</td>
            <td>{{ est.email }}</td>
            <td>
              <span class="badge bg-info text-dark">
                {{ est.course ? est.course.name : 'Sin asignar' }}
              </span>
            </td>
            <td>
              <button @click="editar(est)" class="btn btn-sm btn-warning me-1">Editar</button>
              <button @click="borrar(est.id)" class="btn btn-sm btn-danger">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      estudiantes: [],
      cursos: [], // Lista de cursos para el selector
      form: { 
        id: null, 
        name: '', 
        email: '', 
        course_id: null 
      },
      editando: false,
    }
  },
  methods: {
    // Carga inicial de datos desde la API
    async cargarDatos() {
      try {
        // Obtenemos estudiantes (con sus cursos) y la lista de cursos disponibles
        const [resEst, resCur] = await Promise.all([
          fetch('/api/students'),
          fetch('/api/courses')
        ]);
        
        this.estudiantes = await resEst.json();
        this.cursos = await resCur.json();
      } catch (error) {
        console.error("Error cargando datos:", error);
      }
    },

    async guardar() {
      // Validar que se haya seleccionado un curso
      if (!this.form.course_id) {
        alert("Por favor, selecciona un curso.");
        return;
      }

      const esEdicion = this.editando;
      const url = esEdicion ? `/api/students/${this.form.id}` : '/api/students';
      const metodo = esEdicion ? 'PUT' : 'POST';

      try {
        const res = await fetch(url, {
          method: metodo,
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(this.form)
        });

        if (res.ok) {
          this.resetForm();
          this.cargarDatos();
        }
      } catch (error) {
        console.error("Error al guardar:", error);
      }
    },

    editar(estudiante) {
      // Copiamos los datos al formulario para editar
      this.form = { ...estudiante };
      this.editando = true;
    },

    async borrar(id) {
      if (confirm('¿Estás seguro de que deseas eliminar este estudiante?')) {
        await fetch(`/api/students/${id}`, { method: 'DELETE' });
        this.cargarDatos();
      }
    },

    resetForm() {
      this.form = { id: null, name: '', email: '', course_id: null };
      this.editando = false;
    }
  },
  mounted() {
    this.cargarDatos();
  }
}
</script>
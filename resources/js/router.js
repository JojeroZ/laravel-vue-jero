import { createRouter, createWebHistory } from 'vue-router';

// Importamos los componentes que ya creaste
import Courses from './components/Courses.vue';
import Students from './components/Students.vue';

const routes = [
    {
        path: '/cursos',
        name: 'courses',
        component: Courses
    },
    {
        path: '/estudiantes',
        name: 'students',
        component: Students
    },
    // Redirección por defecto
    {
        path: '/',
        redirect: '/cursos'
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;
import './bootstrap';
import { createApp } from 'vue';
import router from './router'; // <-- Importamos la configuración de rutas que creamos
import App from './App.vue';   // <-- Importamos el componente "Padre" que tiene el menú

// Creamos la app pasando 'App' como componente principal
const app = createApp(App);

// Le decimos a la app que use el sistema de rutas
app.use(router);

// Montamos todo en el div con id="app" de tu archivo Blade
app.mount('#app');
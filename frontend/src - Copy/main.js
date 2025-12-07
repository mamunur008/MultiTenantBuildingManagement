
// main.js or main.ts
import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import './style.css'
import 'element-plus/dist/index.css'; // Import Element Plus styles
import '@fortawesome/fontawesome-free/css/all.min.css'
import App from './App.vue';
import router from './router'
import { createPinia } from 'pinia'

const app = createApp(App);
app.use(createPinia())
app.use(router)
app.use(ElementPlus); // Use Element Plus as a plugin

app.mount('#app');

// main.js or main.ts

import '@fortawesome/fontawesome-free/css/all.min.css';
// import ElementPlus from 'element-plus';
import ElementPlus, { ElNotification } from 'element-plus';
import 'element-plus/dist/index.css'; // Import Element Plus styles
import { createPinia } from 'pinia';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import './style.css';

const app = createApp(App);
app.use(createPinia())
app.use(router)
app.use(ElementPlus); // Use Element Plus as a plugin
// Register directive globally
app.config.globalProperties.$notify = ElNotification;

app.mount('#app');
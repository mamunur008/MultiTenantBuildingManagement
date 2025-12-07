<template>
  <component :is="layout">
    <router-view />
  </component>
</template>

<script setup>
import { useRoute } from "vue-router";
import LoginLayout from "@/layouts/LoginLayout.vue";
import DashboardLayout from "@/layouts/DashboardLayout.vue";
import { computed } from "vue";

const route = useRoute();

const layout = computed(() => {
  if (route.meta.layout === "dashboard") return DashboardLayout;
  return LoginLayout;
});
</script>

<!-- <script setup>
import FlowbiteModal from "./components/FlowbiteModal.vue";
</script>

<template>
  <FlowbiteModal msg="Vite + Vue" />
</template>

<style scoped>
.logo {
  height: 6em;
  padding: 1.5em;
  will-change: filter;
  transition: filter 300ms;
}
.logo:hover {
  filter: drop-shadow(0 0 2em #646cffaa);
}
.logo.vue:hover {
  filter: drop-shadow(0 0 2em #42b883aa);
}
</style> -->

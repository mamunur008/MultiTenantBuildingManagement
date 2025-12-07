<template>
  <header class="bg-white dark:bg-gray-800 shadow flex items-center justify-between px-4 md:px-6 py-4">
    <!-- Left: Hamburger -->
    <button @click="layout.toggleMobileSidebar" class="md:hidden p-2 text-gray-700 dark:text-gray-200">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Right -->
    <div class="flex items-center gap-4 justify-end">
      <!-- Dark Mode -->
      <button @click="toggleDark" class="px-3 py-2 rounded bg-gray-200 dark:bg-gray-600">
        <span v-if="darkMode">🌙</span>
        <span v-else>☀️</span>
      </button>

      <!-- Language -->
      <select class="border rounded px-2 py-1 bg-white dark:bg-gray-700 dark:text-gray-200">
        <option>EN</option>
        <option>BN</option>
      </select>

      <!-- User Menu -->
      <div class="relative">
        <button @click="toggleMenu" class="px-3 py-2 bg-gray-200 dark:bg-gray-700 rounded">
          {{ username }}
        </button>
        <div v-if="menuOpen" class="absolute right-0 mt-2 bg-white dark:bg-gray-700 shadow rounded w-40">
          <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">Settings</a>
          <a href="#" @click.prevent="logout" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">Logout</a>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useAuthStore } from "@/stores/auth.js";
import { useRouter } from "vue-router";
import { useLayoutStore } from "@/stores/layout.js";

const layout = useLayoutStore();

// Dark Mode
const darkMode = ref(false);
onMounted(() => {
  const saved = localStorage.getItem("darkMode");
  if (saved === "true") {
    darkMode.value = true;
    document.documentElement.classList.add("dark");
  }
});
const toggleDark = () => {
  darkMode.value = !darkMode.value;
  localStorage.setItem("darkMode", darkMode.value);
  document.documentElement.classList.toggle("dark", darkMode.value);
};

// Menu
const username = "John Doe";
const menuOpen = ref(false);
const toggleMenu = () => (menuOpen.value = !menuOpen.value);

// Logout
const auth = useAuthStore();
const router = useRouter();
const logout = () => {
  auth.logout();
  router.push("/login");
};
</script>

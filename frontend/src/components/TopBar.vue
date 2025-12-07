<template>
  <header class="bg-white dark:bg-gray-800 shadow flex items-center justify-between px-4 md:px-6 py-4">
    <!-- Left: Hamburger -->
    <button v-if="false" @click="layout.toggleMobileSidebar" class="md:hidden p-2 text-gray-700 dark:text-gray-200" aria-label="Toggle mobile menu">
      <Bars3Icon class="h-5 w-5" />
    </button>

    <!-- Right -->
    <div class="flex items-center gap-4 justify-end">
      <!-- Dark Mode -->
      <button @click="toggleDark()" class="px-3 py-2 rounded bg-gray-200 dark:bg-gray-600" :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'">
        <SunIcon v-if="!darkMode" class="h-5 w-5" />
        <MoonIcon v-else class="h-5 w-5" />
      </button>

      <!-- Language -->
      <select v-model="selectedLanguage" class="border rounded px-2 py-1 bg-white dark:bg-gray-700 dark:text-gray-200" aria-label="Select language">
        <option v-for="lang in languages" :key="lang" :value="lang">{{ lang }}</option>
      </select>

      <!-- User Menu -->
      <div class="relative" v-click-outside="closeMenu">
        <button @click="toggleMenu" class="px-3 py-2 bg-gray-200 dark:bg-gray-700 rounded flex items-center gap-2" :aria-expanded="menuOpen" aria-haspopup="true">
          {{ auth.user?.name || "User" }}
          <ChevronDownIcon class="h-4 w-4 transition-transform duration-200" :class="menuOpen ? 'rotate-180' : ''" />
        </button>

        <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
          <div v-if="menuOpen" class="absolute right-0 mt-2 bg-white dark:bg-gray-700 shadow-lg rounded-md w-48 z-20 py-1 ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button">
            <router-link to="/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem" @click="closeMenu"> Your Profile </router-link>
            <router-link to="/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem" @click="closeMenu"> Settings </router-link>
            <div class="border-t border-gray-200 dark:border-gray-600 my-1"></div>
            <button @click="handleLogout" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600" role="menuitem">Sign out</button>
          </div>
        </transition>
      </div>
    </div>
  </header>
</template>

<script setup>
import vClickOutside from "@/directives/clickOutside"; // Import the directive
import { useAuthStore } from "@/stores/auth.js";
import { useLayoutStore } from "@/stores/layout.js";
import { useDark, useToggle } from "@vueuse/core";
import { computed, ref } from "vue";
import { useRouter } from "vue-router";

import { Bars3Icon, ChevronDownIcon, MoonIcon, SunIcon } from "@heroicons/vue/24/outline";

const layout = useLayoutStore();
const auth = useAuthStore();
const router = useRouter();
const menuOpen = ref(false);
const selectedLanguage = ref("EN");
const languages = ["EN", "BN"];

// Use VueUse for dark mode handling
const isDark = useDark();
const toggleDark = useToggle(isDark);
const darkMode = computed(() => isDark.value);

const toggleMenu = () => {
  menuOpen.value = !menuOpen.value;
};

const closeMenu = () => {
  menuOpen.value = false;
};

const handleLogout = () => {
  auth.logout();
  closeMenu();
  router.push("/login");
};
</script>

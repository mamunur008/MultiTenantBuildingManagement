<!-- LeftNavBar.vue -->
<template>
  <aside class="bg-cyan-600 text-cyan-100 space-y-6 md:px-2 py-4 absolute w-0 inset-y-0 left-0 md:relative md:-translate-x-0 transform -translate-x-full transition duration-400 ease-in-out" :class="[isCollapsed ? 'md:w-16' : 'md:w-64', layout.mobileSidebar ? 'translate-x-0 w-64' : '-translate-x-full  ']">
    <!-- Collapse Button -->
    <button class="absolute top-4 right-[-12px] bg-gray-800 text-white p-1 rounded-full md:flex hidden" @click="toggleCollapse">
      <i class="fas fa-chevron-left" :class="isCollapsed ? 'rotate-180' : ''"></i>
    </button>

    <!-- Sidebar Menu -->
    <nav :class="[layout.mobileSidebar ? 'block' : 'hidden']">
      <a href="#" class="flex items-center space-x-2 py-3 px-4 hover:bg-cyan-700 hover:text-cyan-300 rounded transition duration-200">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
        <span class="ml-2">Dashboard</span>
      </a>
      <a href="#" class="flex items-center py-3 px-4 hover:bg-cyan-700 hover:text-cyan-300 rounded transition duration-200">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>

        <span class="ml-2">Profile</span>
      </a>
    </nav>
  </aside>
</template>

<script setup>
import { ref } from "vue";
import { useLayoutStore } from "@/stores/layout.js";

const layout = useLayoutStore();
const isCollapsed = ref(false);
const isMobileOpen = ref(false);
const showSidebar = ref(false);
const toggleCollapse = () => {
  isCollapsed.value = !isCollapsed.value;
};

const menu = [
  { label: "Dashboard", icon: "fas fa-tachometer-alt" },
  { label: "Settings", icon: "fas fa-cog" },
  { label: "Users", icon: "fas fa-users" },
];
</script>

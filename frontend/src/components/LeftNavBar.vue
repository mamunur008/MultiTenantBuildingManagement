<!-- LeftNavBar.vue -->
<template>
  <aside class="bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700 text-gray-700 dark:text-gray-200 space-y-6 md:px-2 py-4 absolute w-0 inset-y-0 left-0 md:relative md:-translate-x-0 transform -translate-x-full transition-all duration-400 ease-in-out" :class="[isCollapsed ? 'md:w-16' : 'md:w-64', layout.mobileSidebar ? 'translate-x-0 w-64' : '-translate-x-full']" aria-label="Main navigation">
    <!-- Collapse Button -->
    <button class="absolute top-4 right-[-12px] bg-gray-800 text-white p-1 rounded-full md:flex hidden z-10" @click="toggleCollapse" :aria-label="isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'">
      <ChevronLeftIcon class="h-4 w-4 transition-transform duration-300" :class="isCollapsed ? 'rotate-180' : ''" />
    </button>

    <!-- Sidebar Menu -->
    <nav class="md:block" :class="[layout.mobileSidebar ? 'block' : 'hidden']">
      <router-link v-for="item in menu" :key="item.label" :to="item.route" class="flex items-center py-3 px-4 hover:bg-cyan-700 hover:text-cyan-300 rounded transition duration-200" active-class="bg-cyan-800 text-white">
        <component :is="item.icon" class="h-5 w-5" />
        <span class="ml-2" :class="isCollapsed ? 'md:hidden' : ''">{{ item.label }}</span>
      </router-link>
    </nav>
  </aside>
</template>

<script setup>
import { useLayoutStore } from "@/stores/layout.js";
import { BuildingOfficeIcon, ChevronLeftIcon, DocumentTextIcon, HomeIcon, UserGroupIcon, UserIcon, UsersIcon } from "@heroicons/vue/24/outline";
import { ref } from "vue";

const layout = useLayoutStore();
const isCollapsed = ref(false);

const toggleCollapse = () => {
  isCollapsed.value = !isCollapsed.value;
};

const menu = [
  { label: "Dashboard", icon: HomeIcon, route: "/" },
  { label: "Flats", icon: BuildingOfficeIcon, route: "/flats" },
  { label: "Tenants", icon: UserGroupIcon, route: "/tenants" },
  { label: "Bills", icon: DocumentTextIcon, route: "/bills" },

  { label: "Bill Categories", icon: HomeIcon, route: "/bill-categories" },
  { label: "Profile", icon: UserIcon, route: "/profile" },
  // { label: "Settings", icon: Cog6ToothIcon, route: "/settings" },
  { label: "Users", icon: UsersIcon, route: "/users" },
];
</script>

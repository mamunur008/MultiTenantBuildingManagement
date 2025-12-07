<template>
  <!-- Bottom Navigation (Mobile Only) -->
  <div class="sm:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 dark:bg-gray-900 dark:border-gray-700 bottom-nav">
    <div class="grid grid-cols-5 h-16">
      <!-- Home -->
      <RouterLink 
        to="/" 
        class="nav-item flex flex-col items-center justify-center text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-500"
        :class="$route.path === '/' ? 'active' : ''"
      >
        <i class="fas fa-home text-lg mb-1"></i>
        <span>Home</span>
      </RouterLink>

      <!-- Users -->
      <RouterLink 
        to="/users" 
        class="nav-item flex flex-col items-center justify-center text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-500"
        :class="$route.path === '/users' ? 'active' : ''"
      >
        <i class="fas fa-users text-lg mb-1"></i>
        <span>Users</span>
      </RouterLink>

      <!-- Roles -->
      <RouterLink 
        to="/roles" 
        class="nav-item flex flex-col items-center justify-center text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-500"
        :class="$route.path === '/roles' ? 'active' : ''"
      >
        <i class="fas fa-user-shield text-lg mb-1"></i>
        <span>Roles</span>
      </RouterLink>

      <!-- Permissions -->
      <RouterLink 
        to="/permissions" 
        class="nav-item flex flex-col items-center justify-center text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-500"
        :class="$route.path === '/permissions' ? 'active' : ''"
      >
        <i class="fas fa-key text-lg mb-1"></i>
        <span>Permissions</span>
      </RouterLink>

      <!-- More -->
      <button 
        @click="$emit('toggle-sidebar')" 
        class="nav-item flex flex-col items-center justify-center text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-500"
      >
        <i class="fas fa-ellipsis-h text-lg mb-1"></i>
        <span>More</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { RouterLink, useRoute } from "vue-router"

const $route = useRoute()
defineEmits(['toggle-sidebar'])
</script>

<style scoped>
.bottom-nav {
  box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1);
}
.nav-item.active {
  color: #3b82f6;
}
.nav-item.active i {
  color: #3b82f6;
}
</style>

<template>
  <div>
    <h1 class="text-2xl mb-4 dark:text-gray-200">Dashboard</h1>
    <div class="grid grid-cols-3 gap-4 dark:text-gray-200">
      <router-link to="/flats" class="p-4 bg-white rounded shadow dark:bg-gray-800">Flats</router-link>
      <router-link to="/bills" class="p-4 bg-white rounded shadow dark:bg-gray-800">Bills</router-link>
      <router-link to="/tenants" class="p-4 bg-white rounded shadow dark:bg-gray-800">Tenants</router-link>
    </div>
  </div>
</template>

<script>
export default {};
</script>

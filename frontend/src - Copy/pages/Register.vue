<template>
  <div>
    <h2 class="text-2xl font-bold mb-6">Register</h2>
    <form class="space-y-4">
      <input type="text" placeholder="Name" class="w-full p-3 border rounded" />
      <input type="email" placeholder="Email" class="w-full p-3 border rounded" />
      <input type="password" placeholder="Password" class="w-full p-3 border rounded" />
      <button class="w-full bg-green-600 text-white p-3 rounded">Register</button>
    </form>
    <p class="mt-4 text-sm">Already have an account? <router-link to="/login" class="text-blue-600">Login</router-link></p>
  </div>
</template>

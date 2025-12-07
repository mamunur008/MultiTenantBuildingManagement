<template>
  <div>
    <h2 class="text-2xl font-bold mb-6">Login</h2>
    <form @submit.prevent="handleLogin" class="space-y-4">
      <input v-model="email" type="email" placeholder="Email" class="w-full p-3 border rounded" />
      <input v-model="password" type="password" placeholder="Password" class="w-full p-3 border rounded" />
      <button class="w-full bg-blue-600 text-white p-3 rounded">Login</button>
    </form>
    <p class="mt-4 text-sm">
      No account?
      <router-link to="/register" class="text-primary">Register</router-link>
    </p>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth.js";

const router = useRouter();
const auth = useAuthStore();

const email = ref("abc@cc.cc");
const password = ref("test123");

const handleLogin = () => {
  if (email.value && password.value) {
    auth.login({ name: "John Doe", email: email.value });
    router.push("/dashboard");
  } else {
    alert("Enter email and password");
  }
};
</script>

<template>
  <div>
    <h2 class="text-2xl font-bold mb-6">Login</h2>

    <form @submit.prevent="handleLogin" class="space-y-4">
      <input v-model="email" type="email" placeholder="Email" class="w-full p-3 border rounded" />

      <input v-model="password" type="password" placeholder="Password" class="w-full p-3 border rounded" />

      <button class="w-full bg-blue-600 text-white p-3 rounded">Login</button>
    </form>

    <p v-if="error" class="text-red-500 mt-2">{{ error }}</p>

    <p class="mt-4 text-sm">
      No account?
      <router-link to="/register" class="text-primary">Register</router-link>
    </p>
  </div>
</template>

<script setup>
import { useAuthStore } from "@/stores/auth.js";
import { ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const auth = useAuthStore();

const email = ref("test@example.com");
const password = ref("password");
const error = ref(null);

const handleLogin = async () => {
  error.value = null;

  if (!email.value || !password.value) {
    error.value = "Enter email and password";
    return;
  }

  try {
    await auth.login({
      email: email.value,
      password: password.value,
    });
    router.push("/dashboard");
  } catch (e) {
    error.value = e.response?.data?.message || "Login failed";
  }
};
</script>

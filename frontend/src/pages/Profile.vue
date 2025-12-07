<template>
  <div class="max-w-md mx-auto p-6 bg-white shadow rounded">
    <h1 class="text-2xl font-bold mb-6">My Profile</h1>

    <div class="space-y-4">
      <div class="flex justify-between">
        <span class="font-medium">Name:</span>
        <span>{{ user.name }}</span>
      </div>

      <div class="flex justify-between">
        <span class="font-medium">Email:</span>
        <span>{{ user.email }}</span>
      </div>

      <div class="flex justify-between">
        <span class="font-medium">Role:</span>
        <span class="capitalize">{{ user.role }}</span>
      </div>

      <div class="flex justify-between">
        <span class="font-medium">Created At:</span>
        <span>{{ formatDate(user.created_at) }}</span>
      </div>

      <div class="flex justify-between">
        <span class="font-medium">Updated At:</span>
        <span>{{ formatDate(user.updated_at) }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { onMounted, ref } from "vue";
import { useAuthStore } from '@/stores/auth.js'

const user = ref({
  name: "",
  email: "",
  role: "",
  created_at: "",
  updated_at: "",
});

function formatDate(date) {
  if (!date) return "-";
  return new Date(date).toLocaleString();
}

async function loadUser() {
  try {
    const userId = useAuthStore().user.id;
    const res = await api.get("/users/" + userId);
    user.value = res.data;
  } catch (err) {
    console.error("Failed to load profile:", err);
  }
}

onMounted(loadUser);
</script>

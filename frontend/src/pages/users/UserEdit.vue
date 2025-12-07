<template>
  <div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit User</h1>

    <form @submit.prevent="updateUser" class="space-y-4">
      <div>
        <label class="block mb-1 font-medium">Name</label>
        <input v-model="form.name" type="text" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Email</label>
        <input v-model="form.email" type="email" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Role</label>
        <select v-model="form.role" class="w-full p-2 border rounded">
          <option value="admin">Admin</option>
          <option value="owner">Owner</option>
        </select>
      </div>

      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded">Update User</button>
    </form>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();

const id = route.params.id;

const form = ref({
  name: "",
  email: "",
  role: "owner",
});

async function loadUser() {
  const res = await api.get(`/users/${id}`);
  form.value = res.data.data;
}

async function updateUser() {
  await api.put(`/users/${id}`, form.value);
  router.push("/users");
}

onMounted(() => loadUser());
</script>

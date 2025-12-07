<template>
  <div class="p-6">
    <div class="flex justify-between mb-4">
      <h1 class="text-2xl font-bold">Users</h1>
      <router-link to="/users/create" class="px-4 py-2 bg-blue-600 text-white rounded"> + Add User </router-link>
    </div>

    <!-- Table -->
    <table class="w-full border border-gray-300 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 border">ID</th>
          <th class="p-2 border">Name</th>
          <th class="p-2 border">Email</th>
          <th class="p-2 border">Role</th>
          <th class="p-2 border">Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="user in users" :key="user.id" class="border hover:bg-gray-50">
          <td class="p-2 border">{{ user.id }}</td>
          <td class="p-2 border">{{ user.name }}</td>
          <td class="p-2 border">{{ user.email }}</td>
          <td class="p-2 border capitalize">{{ user.role }}</td>
          <td class="p-2 border">
            <router-link :to="`/users/${user.id}/edit`" class="px-3 py-1 bg-yellow-500 text-white rounded mr-2"> Edit </router-link>

            <button class="px-3 py-1 bg-red-600 text-white rounded" @click="deleteUser(user.id)">Delete</button>
          </td>
        </tr>

        <tr v-if="users?.length === 0">
          <td colspan="5" class="p-4 text-center">No users found.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { onMounted, ref } from "vue";

const users = ref([]);

async function loadUsers() {
  const res = await api.get("/users");
  debugger;
  users.value = res.data;
}

async function deleteUser(id) {
  if (!confirm("Delete this user?")) return;

  await api.delete(`/users/${id}`);
  loadUsers();
}

onMounted(() => loadUsers());
</script>

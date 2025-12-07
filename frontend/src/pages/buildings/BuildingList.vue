<template>
  <div class="p-6">
    <div class="flex justify-between mb-4">
      <h1 class="text-2xl font-bold dark:text-gray-200">Buildings</h1>
      <router-link to="/buildings/create" class="px-4 py-2 bg-blue-600 text-white rounded"> + Add Building </router-link>
    </div>

    <table class="w-full border border-gray-300 rounded-lg dark:text-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 border">ID</th>
          <th class="p-2 border">Name</th>
          <th class="p-2 border">Address</th>
          <th class="p-2 border">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="b in buildings" :key="b.id" class="border hover:bg-gray-50">
          <td class="p-2 border">{{ b.id }}</td>
          <td class="p-2 border">{{ b.name }}</td>
          <td class="p-2 border">{{ b.address }}</td>
          <td class="p-2 border">
            <router-link :to="`/buildings/${b.id}/edit`" class="px-3 py-1 bg-yellow-500 text-white rounded mr-2"> Edit </router-link>
            <button class="px-3 py-1 bg-red-600 text-white rounded" @click="deleteBuilding(b.id)">Delete</button>
          </td>
        </tr>
        <tr v-if="buildings.length === 0">
          <td colspan="4" class="p-4 text-center">No buildings found.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { onMounted, ref } from "vue";

const buildings = ref([]);

async function loadBuildings() {
  const res = await api.get("/buildings");
  buildings.value = res.data;
}

async function deleteBuilding(id) {
  if (!confirm("Delete this building?")) return;
  await api.delete(`/buildings/${id}`);
  loadBuildings();
}

onMounted(loadBuildings);
</script>

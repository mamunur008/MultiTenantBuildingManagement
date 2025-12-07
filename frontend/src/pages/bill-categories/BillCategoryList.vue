<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold">Bill Categories</h2>
      <router-link to="/bill-categories/create" class="px-4 py-2 bg-blue-600 text-white rounded"> + New Category </router-link>
    </div>

    <table class="w-full border dark:text-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="border p-2 text-left">Name</th>
          <th class="border p-2 text-left">Description</th>
          <th class="border p-2 text-left">Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="cat in categories" :key="cat.id">
          <td class="border p-2">{{ cat.name }}</td>
          <td class="border p-2">{{ cat.description || "—" }}</td>
          <td class="border p-2">
            <router-link :to="`/bill-categories/${cat.id}/edit`" class="text-blue-600 mr-3"> Edit </router-link>

            <button @click="remove(cat.id)" class="text-red-600">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";

const categories = ref([]);
const router = useRouter();

async function loadCategories() {
  const res = await api.get("/bill-categories");
  categories.value = res.data;
}

async function remove(id) {
  if (!confirm("Delete this category?")) return;

  await api.delete(`/bill-categories/${id}`);
  loadCategories();
}

onMounted(loadCategories);
</script>

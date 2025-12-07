<template>
  <div>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl">Flats</h2>
      <router-link to="/flats/create" class="p-2 bg-blue-600 text-white rounded">New Flat</router-link>
    </div>

    <div v-if="loading">Loading...</div>
    <table v-else class="min-w-full bg-white">
      <thead>
        <tr>
          <th class="p-2">#</th>
          <th class="p-2">Number</th>
          <th class="p-2">Floor</th>
          <th class="p-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="flat in flats" :key="flat.id" class="border-t">
          <td class="p-2">{{ flat.id }}</td>
          <td class="p-2">{{ flat.number }}</td>
          <td class="p-2">{{ flat.floor }}</td>
          <td class="p-2">
            <router-link :to="`/flats/${flat.id}/edit`" class="text-blue-600 mr-2">Edit</router-link>
            <button @click="remove(flat.id)" class="text-red-600">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import api from "../../services/api";
export default {
  data() {
    return { flats: [], loading: true };
  },
  async mounted() {
    await this.load();
  },
  methods: {
    async load() {
      this.loading = true;
      const res = await api.get("/flats");
      this.flats = res.data.data || res.data;
      this.loading = false;
    },
    async remove(id) {
      if (!confirm("Delete?")) return;
      await api.delete(`/flats/${id}`);
      this.load();
    },
  },
};
</script>

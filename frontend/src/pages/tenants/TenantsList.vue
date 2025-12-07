<template>
  <div>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl">Tenants</h2>
      <router-link to="/tenants/create" class="p-2 bg-blue-600 text-white rounded">New Tenant</router-link>
    </div>

    <div v-if="loading">Loading...</div>

    <table v-else class="min-w-full bg-white">
      <thead>
        <tr>
          <th class="p-2">#</th>
          <th class="p-2">Name</th>
          <th class="p-2">Email</th>
          <th class="p-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="t in tenants.data || tenants" :key="t.id" class="border-t">
          <td class="p-2">{{ t.id }}</td>
          <td class="p-2">{{ t.name }}</td>
          <td class="p-2">{{ t.email }}</td>
          <td class="p-2">
            <router-link :to="`/tenants/${t.id}/edit`" class="text-blue-600 mr-2">Edit</router-link>
            <button @click="remove(t.id)" class="text-red-600">Delete</button>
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
    return { tenants: [], loading: true };
  },
  async mounted() {
    await this.load();
  },
  methods: {
    async load() {
      this.loading = true;
      const res = await api.get("/tenants");
      this.tenants = res.data;
      this.loading = false;
    },
    async remove(id) {
      if (!confirm("Delete?")) return;
      await api.delete(`/tenants/${id}`);
      this.load();
    },
  },
};
</script>

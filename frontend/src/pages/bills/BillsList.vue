<template>
  <div>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl dark:text-gray-200">Bills</h2>
      <router-link to="/bills/create" class="p-2 bg-blue-600 text-white rounded">New Bill</router-link>
    </div>

    <div v-if="loading">Loading...</div>

    <table v-else class="min-w-full bg-white dark:text-gray-200 dark:bg-gray-800">
      <thead>
        <tr>
          <th class="p-2">#</th>
          <th class="p-2">Flat</th>
          <th class="p-2">Amount</th>
          <th class="p-2">Month</th>
          <th class="p-2">Status</th>
          <th class="p-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="b in bills.data || bills" :key="b.id" class="border-t">
          <td class="p-2">{{ b.id }}</td>
          <td class="p-2">{{ b.flat?.number }}</td>
          <td class="p-2">{{ b.amount }}</td>
          <td class="p-2">{{ b.month }}</td>
          <td class="p-2">{{ b.status }}</td>
          <td class="p-2">
            <router-link :to="`/bills/${b.id}/edit`" class="px-3 py-1 bg-blue-500 text-white rounded mr-2">Edit</router-link>
            <button @click="paid(b)" class="px-3 py-1 bg-yellow-500 text-white rounded mr-2 cursor-pointer" v-if="isAuthorizedToPay(b)">Paid</button>
            <button @click="remove(b.id)" class="px-3 py-1 bg-red-500 text-white rounded mr-2 cursor-pointer">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import { useAuthStore } from "@/stores/auth.js";
import api from "../../services/api";
export default {
  data() {
    return { bills: [], loading: true, authorisedTopay: true };
  },
  async mounted() {
    await this.load();
  },
  methods: {
    async load() {
      this.loading = true;
      const res = await api.get("/bills");
      this.bills = res.data;
      this.loading = false;
    },
    async remove(id) {
      if (!confirm("Delete?")) return;
      await api.delete(`/bills/${id}`);
      this.load();
    },
    async paid(id) {
      if (!confirm("Mark as paid?")) return;
      await api.post(`/bills/${id}/pay`);
      this.load();
    },
    isAuthorizedToPay(item) {
      // Implement your authorization logic here
      const auth = useAuthStore();
      debugger;
      return (auth.user.role === "admin" || (auth.user.id === item.owner_id && auth.user.role === "admin")) && item.status !== "paid";
    },
  },
};
</script>

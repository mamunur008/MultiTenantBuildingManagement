<template>
  <div class="max-w-lg bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">{{ isEdit ? "Edit Bill" : "New Bill" }}</h2>
    <form @submit.prevent="save">
      <label class="block mb-2">Flat</label>
      <select v-model="form.flat_id" class="w-full p-2 border mb-2">
        <option v-for="f in flats" :value="f.id" :key="f.id">{{ f.number }}</option>
      </select>

      <label class="block mb-2">Bill</label>
      <select v-model="form.bill_category_id" class="w-full p-2 border mb-2">
        <option v-for="f in billCategories" :value="f.id" :key="f.id">{{ f.name }}</option>
      </select>

      <input v-model="form.amount" placeholder="Amount" class="w-full p-2 border mb-2" />
      <input v-model="form.month" placeholder="YYYY-MM" class="w-full p-2 border mb-2" />
      <select v-model="form.status" class="w-full p-2 border mb-4">
        <option value="pending">Pending</option>
        <option value="paid">Paid</option>
      </select>

      <button class="p-2 bg-green-600 text-white rounded">{{ isEdit ? "Update" : "Create" }}</button>
    </form>
  </div>
</template>

<script>
import api from "../../services/api";
export default {
  data() {
    return {
      form: { flat_id: null, amount: "", month: "", status: "pending" },
      flats: [],
      isEdit: false,
      billCategories: [],
    };
  },
  async mounted() {
    const f = await api.get("/flats");
    this.flats = f.data.data || f.data;
    if (this.$route.params.id) {
      this.isEdit = true;
      const res = await api.get(`/bills/${this.$route.params.id}`);
      this.form = res.data;
    }
    this.getBillCategories();
  },
  methods: {
    async getBillCategories() {
      const res = await api.get("/bill-categories");
      this.billCategories = res.data.data || res.data;
    },
    async save() {
      if (this.isEdit) await api.put(`/bills/${this.$route.params.id}`, this.form);
      else await api.post("/bills", this.form);
      this.$router.push("/bills");
    },
  },
};
</script>

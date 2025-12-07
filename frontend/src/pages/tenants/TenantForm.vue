<template>
  <div class="max-w-lg bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">{{ isEdit ? "Edit Tenant" : "New Tenant" }}</h2>
    <form @submit.prevent="save">
      <label class="block mb-2">Owner</label>
      <select v-model="form.owner_id" class="w-full p-2 border mb-2" @change="loadFlats">
        <option v-for="f in owners" :value="f.id" :key="f.id">{{ f.name }}</option>
      </select>
      <label class="block mb-2">Flat</label>
      <select v-model="form.flat_id" class="w-full p-2 border mb-2">
        <option v-for="f in flats" :value="f.id" :key="f.id">{{ f.number }}</option>
      </select>

      <label class="block mb-2">Tenant</label>
      <select v-model="form.user_id" class="w-full p-2 border mb-2" @change="setTenantInfo()">
        <option v-for="f in tenants" :value="f.id" :key="f.id">{{ f.name }}</option>
      </select>

      <input v-model="form.name" placeholder="Name" class="w-full p-2 border mb-2" :disabled="form?.user_id > 0" />
      <input v-model="form.email" placeholder="Email" class="w-full p-2 border mb-2" :disabled="form?.user_id > 0" />
      <input v-model="form.phone" placeholder="Phone" class="w-full p-2 border mb-4" :disabled="form?.user_id > 0" />
      <button class="p-2 bg-green-600 text-white rounded">
        {{ isEdit ? "Update" : "Create" }}
      </button>
    </form>
  </div>
</template>

<script>
import api from "@/services/api";
export default {
  data() {
    return { form: { name: "", email: "", phone: "" }, isEdit: false, flats: [], owners: [], tenants: [] };
  },
  async mounted() {
    await this.loadFlats();
    await this.loadOwners();
    if (this.$route.params.id) {
      this.isEdit = true;
      const res = await api.get(`/tenants/${this.$route.params.id}`);
      this.form = res.data;
    }
  },
  methods: {
    async save() {
      if (this.isEdit) await api.put(`/tenants/${this.$route.params.id}`, this.form);
      else await api.post("/tenants", this.form);
      this.$router.push("/tenants");
    },
    async loadFlats() {
      let params = {};
      if (this.form.owner_id) {
        params.owner_id = this.form.owner_id;
      }
      const res = await api.get("/all-flats", { params });
      this.flats = res.data.data || res.data;
    },
    async loadOwners() {
      const res = await api.get("/all-users?role=owner,tenant");
      let users = res.data.data || res.data;

      this.owners = users.filter((u) => u.role === "owner");
      this.tenants = users.filter((u) => u.role === "tenant");
    },
    setTenantInfo() {
      const tenant = this.tenants.find((t) => t.id === this.form.user_id);
      if (tenant) {
        this.form.name = tenant.name;
        this.form.email = tenant.email;
        this.form.phone = tenant.phone;
      }
    },
  },
};
</script>

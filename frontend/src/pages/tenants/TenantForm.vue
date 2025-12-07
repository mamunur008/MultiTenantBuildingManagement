<template>
  <div class="max-w-lg bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">{{ isEdit ? 'Edit Tenant' : 'New Tenant' }}</h2>
    <form @submit.prevent="save">
      <input v-model="form.name" placeholder="Name" class="w-full p-2 border mb-2" />
      <input v-model="form.email" placeholder="Email" class="w-full p-2 border mb-2" />
      <input v-model="form.phone" placeholder="Phone" class="w-full p-2 border mb-4" />
      <button class="p-2 bg-green-600 text-white rounded">
        {{ isEdit ? 'Update' : 'Create' }}
      </button>
    </form>
  </div>
</template>

<script>
import api from '@/services/api'
export default {
  data() {
    return { form: { name: '', email: '', phone: '' }, isEdit: false }
  },
  async mounted() {
    if (this.$route.params.id) {
      this.isEdit = true
      const res = await api.get(`/tenants/${this.$route.params.id}`)
      this.form = res.data
    }
  },
  methods: {
    async save() {
      if (this.isEdit) await api.put(`/tenants/${this.$route.params.id}`, this.form)
      else await api.post('/tenants', this.form)
      this.$router.push('/tenants')
    },
  },
}
</script>

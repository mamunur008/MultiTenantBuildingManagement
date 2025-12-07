<template>
  <div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create User</h1>

    <form @submit.prevent="saveUser" class="space-y-4">
      <div>
        <label class="block mb-1 font-medium">Name</label>
        <input v-model="form.name" type="text" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Email</label>
        <input v-model="form.email" type="email" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Password</label>
        <input v-model="form.password" type="password" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Confirm Password</label>
        <input v-model="form.password_confirmation" type="password" class="w-full p-2 border rounded" required />
      </div>

      <div>
        <label class="block mb-1 font-medium">Role</label>
        <select v-model="form.role" class="w-full p-2 border rounded">
          <option value="admin">Admin</option>
          <option value="owner">Owner</option>
        </select>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Create User</button>
    </form>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const form = ref({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
  role: "owner",
});

async function saveUser() {
  await api.post("/users", form.value);
  router.push("/users");
}
</script>

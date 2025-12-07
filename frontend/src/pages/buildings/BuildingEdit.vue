<template>
  <div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Building</h1>

    <Form @submit="onSubmit" class="space-y-4">
      <div>
        <label class="block mb-1 font-medium">Name</label>
        <Field name="name" v-model="form.name" placeholder="Building name" class="w-full p-2 border rounded" rules="required" />
        <ErrorMessage name="name" class="text-red-600 text-sm mt-1" />
      </div>

      <div>
        <label class="block mb-1 font-medium">Address</label>
        <Field name="address" v-model="form.address" placeholder="Building address" class="w-full p-2 border rounded" rules="required" />
        <ErrorMessage name="address" class="text-red-600 text-sm mt-1" />
      </div>

      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded">Update Building</button>
    </Form>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { ErrorMessage, Field, Form } from "vee-validate";
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();
const id = route.params.id;

const form = ref({
  name: "",
  address: "",
});

async function loadBuilding() {
  const res = await api.get(`/buildings/${id}`);
  form.value = res.data;
}

async function onSubmit() {
  await api.put(`/buildings/${id}`, form.value);
  router.push("/buildings");
}

onMounted(loadBuilding);
</script>

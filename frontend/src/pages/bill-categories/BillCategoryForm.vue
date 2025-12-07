<template>
  <div class="max-w-xl bg-white p-6 mx-auto mt-6 rounded shadow">
    <h2 class="text-xl mb-4 font-semibold">
      {{ isEdit ? "Edit Bill Category" : "New Bill Category" }}
    </h2>

    <Form @submit="save" class="flex flex-col gap-4">
      <!-- Name -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Name</label>

        <Field name="name" as="input" rules="required" v-model="form.name" placeholder="e.g., Electricity" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200" />

        <ErrorMessage name="name" class="text-red-500 text-sm mt-1" />
      </div>

      <!-- Description -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Description</label>

        <Field name="description" as="textarea" v-model="form.description" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200" placeholder="Optional description" />
      </div>

      <button class="p-2 bg-green-600 text-white rounded w-full">
        {{ isEdit ? "Update" : "Create" }}
      </button>
    </Form>
  </div>
</template>

<script setup>
import api from "@/services/api";
import { required } from "@vee-validate/rules";
import { defineRule, ErrorMessage, Field, Form } from "vee-validate";
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

defineRule("required", required);

const router = useRouter();
const route = useRoute();

const isEdit = ref(false);

const form = ref({
  name: "",
  description: "",
});

async function loadCategory() {
  if (!route.params.id) return;

  isEdit.value = true;
  const res = await api.get(`/bill-categories/${route.params.id}`);
  form.value = res.data;
}

async function save(values) {
  if (isEdit.value) {
    await api.put(`/bill-categories/${route.params.id}`, form.value);
  } else {
    await api.post("/bill-categories", form.value);
  }

  router.push("/bill-categories");
}

onMounted(() => loadCategory());
</script>

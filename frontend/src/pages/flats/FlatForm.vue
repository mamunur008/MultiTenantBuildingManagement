<template>
  <div class="max-w-xl bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">{{ isEdit ? "Edit Flat" : "New Flat" }}</h2>
    <Form @submit="save">
      <div class="flex flex-col gap-4 mb-4">
        <!-- Owner Select -->
        <div class="flex flex-col">
          <label for="owner_id" class="mb-1 font-medium text-gray-700">Owner</label>

          <Field as="select" id="owner_id" name="owner_id" v-model="form.owner_id" rules="required" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200">
            <option value="">Select Owner</option>
            <option v-for="owner in owners" :key="owner.value" :value="owner.value">
              {{ owner.label }}
            </option>
          </Field>

          <ErrorMessage name="owner_id" v-slot="{ message }">
            <p class="text-red-500 text-sm mt-1">{{ message }}</p>
          </ErrorMessage>
        </div>

        <!-- Building Select -->
        <div class="flex flex-col">
          <label class="mb-1 font-medium text-gray-700">Building</label>

          <Field as="select" id="building_id" name="building_id" v-model="form.building_id" rules="required" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200">
            <option value="">Select Building</option>
            <option v-for="b in buildings" :key="b.value" :value="b.value">
              {{ b.label }}
            </option>
          </Field>

          <ErrorMessage name="building_id" v-slot="{ message }">
            <p class="text-red-500 text-sm mt-1">{{ message }}</p>
          </ErrorMessage>
        </div>

        <!-- Flat Number -->
        <div class="flex flex-col">
          <label for="flatNumber" class="mb-1 font-medium text-gray-700">Flat Number</label>
          <Field id="flatNumber" name="number" rules="required" v-model="form.number" placeholder="e.g., D-4" as="input" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200" />
          <ErrorMessage name="number" v-slot="{ message }">
            <p class="text-red-500 text-sm mt-1">{{ message }}</p>
          </ErrorMessage>
        </div>

        <!-- Floor -->
        <div class="flex flex-col">
          <label class="mb-1 font-medium text-gray-700">Floor</label>
          <Field name="floor" rules="required|numeric" v-model="form.floor" placeholder="Floor" as="input" class="w-full p-2 border rounded-md focus:ring focus:ring-blue-200" />
          <ErrorMessage name="floor" v-slot="{ message }">
            <p class="text-red-500 text-sm mt-1">{{ message }}</p>
          </ErrorMessage>
        </div>
      </div>

      <button class="p-2 bg-green-600 text-white rounded w-full">
        {{ isEdit ? "Update" : "Create" }}
      </button>
    </Form>
  </div>
</template>
<script setup>
import api from "@/services/api";
import { numeric, required } from "@vee-validate/rules";
import { defineRule, ErrorMessage, Field, Form } from "vee-validate";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";

defineRule("required", required);
defineRule("numeric", numeric);

const form = ref({
  number: "",
  floor: 1,
  owner_id: "",
  building_id: "",
});

const router = useRouter();
const route = useRoute();
const isEdit = ref(false);

// Data stores
const owners = ref([]);
const buildings = ref([]);

// Load owners
async function getOwners() {
  const res = await api.get("/all-users?role=owner");
  owners.value = res.data.map((o) => ({ value: Number(o.id), label: o.name }));
}

// Load buildings for selected owner
async function getBuildings(ownerId) {
  if (!ownerId) {
    buildings.value = [];
    form.value.building_id = "";
    return;
  }
  const res = await api.get(`/buildings?owner_id=${ownerId}`);
  buildings.value = res.data.map((b) => ({ value: Number(b.id), label: b.name }));
}

// React when owner changes
watch(
  () => form.value.owner_id,
  (newOwner) => {
    getBuildings(newOwner);
  }
);

// Load flat if editing
async function loadFlat() {
  if (!route.params.id) return;

  isEdit.value = true;
  const res = await api.get(`/flats/${route.params.id}`);
  form.value = res.data;

  // Load buildings for selected owner
  await getBuildings(form.value.owner_id);
}

async function save() {
  if (isEdit.value) {
    await api.put(`/flats/${route.params.id}`, form.value);
  } else {
    await api.post("/flats", form.value);
  }
  router.push("/flats");
}

onMounted(async () => {
  await getOwners();
  await loadFlat();
});
</script>

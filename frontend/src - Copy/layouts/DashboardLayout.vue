<!-- <template>
  <div class="flex h-screen">
    <LeftNavBar />
    <div class="flex-1 flex flex-col md:ml-56">
      <TopBar />
      <main class="flex-1 p-6 bg-gray-50 dark:bg-gray-800">
        <router-view />
      </main>
      <Footer />
    </div>
  </div>
</template> -->

<template>
  <div class="relative flex h-screen">
    <LeftNavBar class="sticky" />
    <div class="flex-1 bg-gray-50 dark:bg-gray-800">
      <TopBar />
      <main class="flex-1 p-6 bg-gray-50 dark:bg-gray-800 min-h-[87.5vh]">
        <router-view />
      </main>
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useLayoutStore } from "@/stores/layout.js";
import LeftNavBar from "@/components/LeftNavBar.vue";
import TopBar from "@/components/TopBar.vue";
import Footer from "@/components/Footer.vue";
const showSidebar = ref(false);
const toggleSidebar = () => {
  showSidebar.value = !showSidebar.value;
};

const layout = useLayoutStore();
</script>

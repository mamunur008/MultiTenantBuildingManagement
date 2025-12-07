<template>
  <div class="relative flex h-screen">
    <LeftNavBar />
    <div class="flex-1 bg-gray-50 dark:bg-gray-900 flex flex-col">
      <TopBar />
      <main class="flex-1 p-6 bg-gray-50 dark:bg-gray-900 overflow-auto">
        <router-view v-slot="{ Component }">
          <transition enter-active-class="transition-opacity ease-in-out duration-300" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="transition-opacity ease-in-out duration-300" leave-from-class="opacity-100" leave-to-class="opacity-0">
            <component :is="Component" />
          </transition>
        </router-view>
      </main>
      <Footer />
      <MobileBottomNav @toggle-sidebar="layout.toggleMobileSidebar" />
    </div>
  </div>
</template>

<script setup>
import Footer from "@/components/Footer.vue";
import LeftNavBar from "@/components/LeftNavBar.vue";
import TopBar from "@/components/TopBar.vue";
import { useLayoutStore } from "@/stores/layout.js";
import MobileBottomNav from "../components/MobileBottomNav.vue";
const layout = useLayoutStore();
</script>

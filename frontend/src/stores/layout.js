/*
import { defineStore } from "pinia";
import { ref } from "vue";

export const useLayoutStore = defineStore("layout", () => {
  const isCollapsed = ref(false); // desktop collapsed state
  const mobileSidebar = ref(false); // mobile sidebar toggle

  const toggleCollapse = () => (isCollapsed.value = !isCollapsed.value);
  const toggleMobile = () => (mobileSidebar.value = !mobileSidebar.value);

  return { isCollapsed, mobileSidebar, toggleCollapse, toggleMobile };
});
*/

// stores/layout.js
import { defineStore } from "pinia";

export const useLayoutStore = defineStore("layout", {
  state: () => ({
    sidebarOpen: true,        // desktop sidebar toggle
    mobileSidebar: false,     // mobile sidebar toggle
    
  }),
  actions: {
    toggleSidebar() {
      this.sidebarOpen = !this.sidebarOpen;
    },
    toggleMobileSidebar() {
     console.log("Toggling mobile sidebar");
      this.mobileSidebar = !this.mobileSidebar;
    },
  },
});

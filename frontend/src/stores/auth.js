// import api from "@/services/api";
import axios from "axios";
import { defineStore } from "pinia";
export const useAuthStore = defineStore("auth", {
  state: () => ({
    isAuthenticated: false,
    user: null,
    token: null,
  }),

  actions: {
    // router is passed as a second argument from the component
    async login({ email, password }) {
      try {
       const  baseURL= import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
        const res = await axios.post(baseURL+"/auth/login", { email, password });

        if (res.data?.token) {
          const { token, user } = res.data;

          // Save token in localStorage
          localStorage.setItem("bms_token", token);

          // Update store state
          this.isAuthenticated = true;
          this.user = user;
          this.token = token;

          // Persist full auth store
          localStorage.setItem("auth", JSON.stringify(this.$state));

          // Navigate to dashboard
       //   router.push("/dashboard");
        }
      } catch (e) {
        console.error("Login failed:", e);
        throw e; // pass the error to the component
      }
    },

    logout() {
      this.isAuthenticated = false;
      this.user = null;
      this.token = null;
      localStorage.removeItem("auth");
      localStorage.removeItem("bms_token");
    },

    load() {
      try {
        const saved = localStorage.getItem("auth");
        if (saved) {
          const parsed = JSON.parse(saved);
          this.isAuthenticated = parsed.isAuthenticated;
          this.user = parsed.user;
          this.token = parsed.token;
        }
      } catch (e) {
        console.error("Auth load failed:", e);
        this.logout();
      }
    },
  },
});

<script setup>
import { computed } from "vue";

const props = defineProps({
  logoUrl: {
    type: String,
    default: "/images/logo.svg",
  },
  companyName: {
    type: String,
    default: "Flowbite",
  },
  companyDescription: {
    type: String,
    default: "Flowbite is a UI library of elements & components based on Tailwind CSS that can get you started building websites faster and more efficiently.",
  },
  companyWebsite: {
    type: String,
    default: "https://flowbite.com",
  },
  startYear: {
    type: Number,
    default: 2019,
  },
});

const currentYear = computed(() => new Date().getFullYear());

const resourcesLinks = [
  { name: "Flowbite", url: "https://flowbite.com" },
  { name: "Figma", url: "https://www.figma.com/community/file/1179442320711977498" },
  { name: "Tailwind CSS", url: "https://tailwindcss.com/" },
  { name: "Blog", url: "https://flowbite.com/blog/" },
  { name: "Blocks", url: "https://flowbite.com/blocks/" },
];

const supportLinks = [
  { name: "GitHub Repository", url: "https://github.com/themesberg/flowbite-admin-dashboard" },
  { name: "Flowbite Library", url: "https://github.com/themesberg/flowbite" },
];

const socialLinks = [
  { name: "Github", url: "https://github.com/themesberg" },
  { name: "Twitter", url: "https://twitter.com/zoltanszogyenyi" },
  { name: "Facebook", url: "https://www.facebook.com/themesberg" },
  { name: "LinkedIn", url: "https://linkedin.com/company/flowbite" },
];

const legalLinks = [
  { name: "Privacy Policy", url: "https://flowbite.com/privacy-policy/" },
  { name: "Terms & Conditions", url: "https://flowbite.com/terms-and-conditions/" },
  { name: "EULA", url: "https://flowbite.com/license/" },
];
</script>

<template>
  <footer class="py-12 bg-white xl:py-24 dark:bg-gray-800">
    <div class="container px-4 mx-auto xl:px-0">
      <div class="grid gap-12 xl:grid-cols-6 xl:gap-24">
        <!-- Company Info -->
        <div class="col-span-2">
          <router-link to="/" class="flex mr-4">
            <img :src="logoUrl" class="h-8 mr-3" :alt="`${companyName} Logo`" />
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">{{ companyName }}</span>
          </router-link>
          <p class="max-w-lg mt-4 text-gray-500 dark:text-gray-400">{{ companyDescription }}</p>
        </div>

        <!-- Resources -->
        <div>
          <h3 class="mb-6 text-sm font-semibold text-gray-600 uppercase dark:text-white">Resources</h3>
          <ul>
            <li v-for="(link, index) in resourcesLinks" :key="`resources-${index}`" class="mb-4">
              <a :href="link.url" target="_blank" rel="noreferrer" class="font-normal text-gray-600 hover:underline dark:text-gray-400">
                {{ link.name }}
              </a>
            </li>
          </ul>
        </div>

        <!-- Help and Support -->
        <div>
          <h3 class="mb-6 text-sm font-semibold text-gray-600 uppercase dark:text-white">Help and support</h3>
          <ul>
            <li v-for="(link, index) in supportLinks" :key="`support-${index}`" class="mb-4">
              <a :href="link.url" target="_blank" rel="noreferrer" class="font-normal text-gray-600 hover:underline dark:text-gray-400">
                {{ link.name }}
              </a>
            </li>
          </ul>
        </div>

        <!-- Follow Us -->
        <div>
          <h3 class="mb-6 text-sm font-semibold text-gray-600 uppercase dark:text-white">Follow us</h3>
          <ul>
            <li v-for="(link, index) in socialLinks" :key="`social-${index}`" class="mb-4">
              <a :href="link.url" target="_blank" rel="noreferrer" class="font-normal text-gray-600 hover:underline dark:text-gray-400">
                {{ link.name }}
              </a>
            </li>
          </ul>
        </div>

        <!-- Legal -->
        <div>
          <h3 class="mb-6 text-sm font-semibold text-gray-600 uppercase dark:text-white">Legal</h3>
          <ul>
            <li v-for="(link, index) in legalLinks" :key="`legal-${index}`" class="mb-4">
              <a :href="link.url" target="_blank" rel="noreferrer" class="font-normal text-gray-600 hover:underline dark:text-gray-400">
                {{ link.name }}
              </a>
            </li>
          </ul>
        </div>
      </div>

      <hr class="my-8 border-gray-200 lg:my-12 dark:border-gray-700" />

      <span class="block text-center text-gray-600 dark:text-gray-400">
        © {{ startYear }}-{{ currentYear }} <a :href="companyWebsite" target="_blank" rel="noreferrer" class="hover:underline">{{ companyName }}</a
        >. All Rights Reserved.
      </span>
    </div>
  </footer>
</template>

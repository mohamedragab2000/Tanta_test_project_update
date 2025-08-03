export default defineNuxtConfig({
  pages: true,

  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  modules: ['@nuxt/eslint', '@nuxt/scripts'],
  components: true,

  css: [
    'bootstrap/dist/css/bootstrap.min.css',
    'bootstrap-icons/font/bootstrap-icons.css',
    'sweetalert2/dist/sweetalert2.min.css' // ✅ Add SweetAlert2 CSS
  ],

  vite: {
    optimizeDeps: {
      include: ['bootstrap-icons', 'sweetalert2'] // ✅ Include SweetAlert2
    }
  },

  build: {
    transpile: ['bootstrap-icons', 'sweetalert2'] // ✅ Transpile SweetAlert2
  }
});

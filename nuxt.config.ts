// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },

  css: ['~/assets/main.css'],

  runtimeConfig: {
    public: {
      wpApiBase: process.env.NUXT_PUBLIC_WP_API_BASE || 'http://localhost/permatapress/wp-backend/index.php'
    }
  },

  modules: [
    '@nuxtjs/html-validator',
    ['@nuxtjs/google-fonts', {
      families: {
        'Bricolage+Grotesque': [400, 500, 600, 700, 800],
        'Outfit': [300, 400, 500, 600, 700],
        'JetBrains+Mono': [400, 500, 600, 700],
      }
    }],
    '@nuxtjs/tailwindcss',
    '@pinia/nuxt',
    '@nuxtjs/sitemap',
    '@nuxtjs/seo',
    '@nuxtjs/i18n',
    '@vueuse/nuxt',
    'nuxt-lucide-icons'
  ]
})
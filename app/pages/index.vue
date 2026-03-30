<template>
  <div class="pb-24 md:pb-8">

    <!-- Search Results View -->
    <div v-if="bookStore.searchQuery" class="container mx-auto px-4 lg:px-10 py-8">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl md:text-3xl text-slate-900 dark:text-slate-100">
          Hasil Pencarian: <span class="text-primary">"{{ bookStore.searchQuery }}"</span>
        </h2>
        <button type="button" @click="clearSearch" class="btn-brutal-outline text-sm px-4 py-2">Clear Search</button>
      </div>

      <div v-if="bookStore.isLoading" class="flex justify-center py-12">
        <span class="material-symbols-outlined animate-spin text-primary text-4xl">sync</span>
      </div>

      <div v-else-if="bookStore.books.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <BookCard v-for="book in bookStore.books" :key="book.id" :book="book" />
      </div>

      <div v-else class="text-center py-12 text-slate-500">
        <span class="material-symbols-outlined text-6xl mb-4 text-slate-300 dark:text-slate-700">search_off</span>
        <p class="font-heading font-bold text-lg">Buku tidak ditemukan.</p>
      </div>
    </div>

    <!-- Default Homepage (not searching) -->
    <template v-else>

      <!-- Hero Section - Brutalist -->
      <section class="relative bg-primary text-white overflow-hidden border-b-3 border-border-brutal">
        <!-- Decorative grid pattern -->
        <div class="absolute inset-0 opacity-5">
          <div class="w-full h-full" style="background-image: repeating-linear-gradient(0deg, transparent, transparent 40px, white 40px, white 41px), repeating-linear-gradient(90deg, transparent, transparent 40px, white 40px, white 41px);"></div>
        </div>

        <div class="container mx-auto px-4 lg:px-10 py-14 md:py-24 relative z-10">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">
            <!-- Text Content -->
            <div class="text-center md:text-left order-2 md:order-1">
              <div class="inline-flex items-center gap-2 bg-white text-primary px-4 py-1.5 text-sm font-heading font-bold uppercase tracking-wide mb-6 border-2 border-border-brutal shadow-brutal-sm">
                <span class="material-symbols-outlined text-sm">verified</span>
                Sejak 2010
              </div>
              <h1 class="text-3xl md:text-5xl lg:text-6xl font-heading font-black leading-[1.1] mb-6 tracking-tight">
                {{ homeData.tagline || 'Penerbit & Distributor Buku Terpercaya' }}
              </h1>
              <p class="text-blue-100 text-base md:text-lg leading-relaxed mb-8 max-w-lg mx-auto md:mx-0 font-body">
                {{ homeData.description || 'Permata Press merupakan perusahaan yang bergerak dibidang Penerbitan dan pendistribusian buku.' }}
              </p>
              <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <NuxtLink to="/katalog" class="bg-white text-primary px-8 py-3.5 font-heading font-bold text-base border-2 border-border-brutal shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px] transition-all flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-lg">menu_book</span>
                  Lihat Katalog
                </NuxtLink>
                <NuxtLink to="/contact" class="bg-transparent text-white px-8 py-3.5 font-heading font-bold text-base border-2 border-white hover:bg-white hover:text-primary transition-all flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-lg">call</span>
                  Hubungi Kami
                </NuxtLink>
              </div>
            </div>

            <!-- Logo -->
            <div class="flex justify-center order-1 md:order-2">
              <div class="relative">
                <div class="w-40 h-40 md:w-56 md:h-56 bg-white p-6 md:p-8 border-3 border-border-brutal shadow-brutal-lg">
                  <img src="/logo.jpg" alt="Permata Press" class="w-full h-full object-contain" />
                </div>
                <!-- Floating badge -->
                <div class="absolute -bottom-4 -right-4 bg-accent text-amber-900 px-4 py-2 text-xs font-heading font-bold uppercase border-2 border-border-brutal shadow-brutal-sm flex items-center gap-1">
                  <span class="material-symbols-outlined text-sm">star</span>
                  Terpercaya
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Feature Icons Section - Brutalist -->
      <section class="bg-white dark:bg-background-dark border-b-3 border-border-brutal dark:border-slate-700">
        <div class="container mx-auto px-4 lg:px-10 py-8 md:py-10">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div
              v-for="(feature, idx) in displayFeatures"
              :key="idx"
              class="flex flex-col items-center text-center p-4 border-2 border-border-brutal dark:border-slate-700 bg-white dark:bg-surface-dark shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] transition-all group"
            >
              <div class="w-14 h-14 md:w-16 md:h-16 bg-primary/10 flex items-center justify-center mb-3 border-2 border-border-brutal dark:border-slate-600 group-hover:bg-primary transition-colors">
                <span class="material-symbols-outlined text-primary text-2xl md:text-3xl group-hover:text-white transition-colors">{{ feature.icon }}</span>
              </div>
              <h3 class="font-heading font-bold text-sm md:text-base text-slate-900 dark:text-slate-100 mb-1">{{ feature.title }}</h3>
              <p class="text-xs text-slate-400 hidden md:block font-body">{{ feature.desc }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Categories Quick Access - Brutalist -->
      <section v-if="categories.length > 0" class="container mx-auto px-4 lg:px-10 pt-8 md:pt-10">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg md:text-xl text-slate-900 dark:text-slate-100">Kategori</h2>
          <NuxtLink to="/katalog" class="text-primary font-heading font-bold text-sm hover:underline flex items-center gap-1 uppercase tracking-wide">
            Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </NuxtLink>
        </div>
        <div class="flex gap-3 overflow-x-auto pb-2 -mx-4 px-4 no-scrollbar">
          <NuxtLink
            v-for="cat in categories"
            :key="cat.id"
            :to="`/katalog?category=${cat.slug}`"
            class="px-4 py-2 bg-white dark:bg-surface-dark text-slate-700 dark:text-slate-300 text-sm font-heading font-bold whitespace-nowrap border-2 border-border-brutal dark:border-slate-600 shadow-brutal-sm hover:bg-primary hover:text-white hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all"
          >{{ cat.name }}</NuxtLink>
        </div>
      </section>

      <!-- Product Catalog Grid -->
      <section class="container mx-auto px-4 lg:px-10 py-8 md:py-10">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h2 class="text-xl md:text-2xl text-slate-900 dark:text-slate-100">Koleksi Buku Terbaru</h2>
            <p class="text-sm text-slate-400 mt-0.5 font-body">Temukan buku pilihan terbaik untuk Anda</p>
          </div>
          <NuxtLink to="/katalog" class="text-primary font-heading font-bold text-sm hover:underline flex items-center gap-1 uppercase tracking-wide">
            Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </NuxtLink>
        </div>

        <div v-if="bookStore.isLoading" class="flex justify-center py-12">
          <span class="material-symbols-outlined animate-spin text-primary text-4xl">sync</span>
        </div>

        <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
          <BookCard v-for="book in bookStore.books" :key="book.id" :book="book" />
        </div>

        <!-- CTA Below Products -->
        <div class="mt-8 text-center">
          <NuxtLink to="/katalog" class="btn-brutal-primary inline-flex items-center gap-2 text-base px-8 py-3">
            <span class="material-symbols-outlined">menu_book</span>
            Lihat Semua Katalog
          </NuxtLink>
        </div>
      </section>

      <!-- CTA Section - Brutalist -->
      <section class="container mx-auto px-4 lg:px-10 mb-8">
        <div class="bg-slate-900 dark:bg-slate-800 p-8 md:p-12 text-center text-white relative overflow-hidden border-3 border-border-brutal shadow-brutal-lg">
          <div class="absolute top-0 right-0 opacity-5">
            <span class="material-symbols-outlined text-[200px]">edit_note</span>
          </div>
          <div class="relative z-10">
            <h2 class="text-2xl md:text-3xl mb-3">Ingin Menerbitkan Buku Anda?</h2>
            <p class="text-slate-300 mb-6 max-w-2xl mx-auto text-sm md:text-base font-body">PermataPress membuka kesempatan bagi penulis-penulis berbakat untuk menerbitkan karya terbaik mereka.</p>
            <NuxtLink to="/contact" class="inline-flex items-center gap-2 bg-white text-slate-900 px-8 py-3.5 font-heading font-bold border-2 border-border-brutal shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px] transition-all">
              <span class="material-symbols-outlined text-lg">mail</span>
              Hubungi Kami
            </NuxtLink>
          </div>
        </div>
      </section>

    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useBookStore } from '~/stores/useBookStore'

interface HomeSettings {
  tagline: string
  description: string
  features: Array<{ icon: string; title: string; desc: string }>
}

interface Category {
  id: number
  name: string
  slug: string
  count: number
}

const bookStore = useBookStore()
const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

// Default features (fallback)
const defaultFeatures = [
  { icon: 'local_shipping', title: 'Pengiriman Buku', desc: 'Pengiriman cepat ke seluruh Indonesia' },
  { icon: 'shopping_cart', title: 'Pembelian Grosir', desc: 'Harga spesial untuk pembelian grosir' },
  { icon: 'support_agent', title: 'Layanan Pelanggan', desc: 'Siap membantu setiap pertanyaan Anda' },
  { icon: 'payments', title: 'Pembayaran Fleksibel', desc: 'Tunai, transfer, dan metode lainnya' },
]

// Fetch homepage settings from WP
const { data: homeRaw } = await useAsyncData<HomeSettings>(
  'homepage-settings',
  () => $fetch(`${wpApiBase}?rest_route=/permatapress/v1/homepage`),
  { default: () => ({ tagline: '', description: '', features: [] }) }
)

const homeData = computed(() => homeRaw.value || { tagline: '', description: '', features: [] })

const displayFeatures = computed(() => {
  const features = homeData.value.features || []
  // Use WP features if they have content, otherwise use defaults
  return features.filter(f => f.title).length > 0
    ? features.filter(f => f.title)
    : defaultFeatures
})

// Fetch categories
const categories = ref<Category[]>([])
const fetchCategories = async () => {
  try {
    const data = await $fetch<Category[]>(`${wpApiBase}?rest_route=/wp/v2/product_cat&per_page=20&orderby=count&order=desc`)
    categories.value = data.filter(c => c.count > 0)
  } catch (e) {
    console.error('Error fetching categories:', e)
  }
}

onMounted(() => {
  if (bookStore.books.length === 0) {
    bookStore.fetchBooks()
  }
  fetchCategories()
})

const clearSearch = () => {
  bookStore.searchQuery = ''
  bookStore.fetchBooks()
}

useSeoMeta({
  title: 'PermataPress - Penerbit & Distributor Buku Terpercaya',
  description: 'Penerbit buku berkualitas berbasis di Surabaya, menginspirasi melalui literasi sejak 2010.'
})
</script>

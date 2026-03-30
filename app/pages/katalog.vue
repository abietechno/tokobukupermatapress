<template>
  <div class="container mx-auto px-4 lg:px-10 py-6 pb-24 md:pb-8">
    <!-- Page Header -->
    <div class="mb-6">
      <h1 class="text-2xl md:text-3xl text-slate-900 dark:text-slate-100">Katalog Buku</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 font-body">
        Menampilkan {{ bookStore.totalProducts }} buku tersedia
        <span v-if="selectedCategory"> dalam kategori <strong class="font-heading">{{ selectedCategoryName }}</strong></span>
      </p>
    </div>

    <!-- Category Filter Tabs - Brutalist -->
    <div v-if="categories.length > 0" class="mb-4 -mx-4 px-4 overflow-x-auto">
      <div class="flex gap-2 min-w-max pb-2">
        <button
          type="button"
          @click="selectCategory('')"
          :class="[
            'px-4 py-2 text-sm font-heading font-bold whitespace-nowrap border-2 border-border-brutal dark:border-slate-600 transition-all',
            !selectedCategory
              ? 'bg-primary text-white shadow-brutal-sm'
              : 'bg-white dark:bg-surface-dark text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:bg-primary/10 hover:text-primary hover:-translate-x-[1px] hover:-translate-y-[1px] hover:shadow-brutal'
          ]"
        >Semua</button>
        <button
          v-for="cat in categories"
          :key="cat.id"
          type="button"
          @click="selectCategory(cat.slug)"
          :class="[
            'px-4 py-2 text-sm font-heading font-bold whitespace-nowrap border-2 border-border-brutal dark:border-slate-600 transition-all',
            selectedCategory === cat.slug
              ? 'bg-primary text-white shadow-brutal-sm'
              : 'bg-white dark:bg-surface-dark text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:bg-primary/10 hover:text-primary hover:-translate-x-[1px] hover:-translate-y-[1px] hover:shadow-brutal'
          ]"
        >{{ cat.name }} <span class="text-xs opacity-70">({{ cat.count }})</span></button>
      </div>
    </div>

    <!-- Search & Filter Bar - Brutalist -->
    <div class="flex flex-col sm:flex-row gap-3 mb-6">
      <div class="relative flex-1">
        <label for="katalog-search" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">
          <span class="material-symbols-outlined text-xl">search</span>
        </label>
        <input
          id="katalog-search"
          v-model="searchQuery"
          @input="onSearchInput"
          type="text"
          class="input-brutal pl-10 pr-4"
          placeholder="Cari judul buku, penulis, atau ISBN..."
        />
      </div>
      <div class="flex gap-2">
        <select v-model="sortBy" @change="loadBooks(1)" class="input-brutal w-auto">
          <option value="date">Terbaru</option>
          <option value="title">A-Z</option>
          <option value="price">Harga Terendah</option>
        </select>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="bookStore.isLoading" class="flex justify-center py-16">
      <span class="material-symbols-outlined animate-spin text-primary text-4xl">sync</span>
    </div>

    <!-- Products Grid -->
    <div v-else-if="bookStore.allBooks.length > 0">
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
        <BookCard v-for="book in bookStore.allBooks" :key="book.id" :book="book" />
      </div>

      <!-- Pagination - Brutalist -->
      <div v-if="bookStore.totalPages > 1" class="flex justify-center items-center gap-2 mt-10">
        <button
          type="button"
          @click="loadBooks(bookStore.currentPage - 1)"
          :disabled="bookStore.currentPage <= 1"
          class="flex items-center justify-center w-10 h-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:shadow-brutal-sm disabled:hover:translate-x-0 disabled:hover:translate-y-0"
        >
          <span class="material-symbols-outlined text-lg">chevron_left</span>
        </button>

        <template v-for="page in paginationPages" :key="page">
          <span v-if="page === '...'" class="px-2 text-slate-400 font-heading font-bold">...</span>
          <button
            v-else
            type="button"
            @click="loadBooks(page as number)"
            :class="[
              'flex items-center justify-center w-10 h-10 text-sm font-heading font-bold border-2 border-border-brutal dark:border-slate-600 transition-all',
              bookStore.currentPage === page
                ? 'bg-primary text-white shadow-brutal-sm'
                : 'bg-white dark:bg-surface-dark text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px]'
            ]"
          >
            {{ page }}
          </button>
        </template>

        <button
          type="button"
          @click="loadBooks(bookStore.currentPage + 1)"
          :disabled="bookStore.currentPage >= bookStore.totalPages"
          class="flex items-center justify-center w-10 h-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:shadow-brutal-sm disabled:hover:translate-x-0 disabled:hover:translate-y-0"
        >
          <span class="material-symbols-outlined text-lg">chevron_right</span>
        </button>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-16 text-slate-500">
      <span class="material-symbols-outlined text-7xl mb-4 text-slate-300 dark:text-slate-700">menu_book</span>
      <p class="text-lg font-heading font-bold">Belum ada buku tersedia</p>
      <p class="text-sm mt-1 font-body">Silakan coba pencarian lain</p>
      <button v-if="selectedCategory" type="button" @click="selectCategory('')" class="mt-4 btn-brutal-primary text-sm">
        Lihat Semua Buku
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useBookStore } from '~/stores/useBookStore'
import { useDebounceFn } from '@vueuse/core'

interface Category {
  id: number
  name: string
  slug: string
  count: number
}

const route = useRoute()
const router = useRouter()
const bookStore = useBookStore()
const searchQuery = ref('')
const sortBy = ref('date')
const perPage = 12
const selectedCategory = ref((route.query.category as string) || '')
const categories = ref<Category[]>([])

const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

// Fetch categories
const fetchCategories = async () => {
  try {
    const data = await $fetch<Category[]>(`${wpApiBase}?rest_route=/wp/v2/product_cat&per_page=50&orderby=count&order=desc`)
    // Filter out categories where count > 0
    categories.value = data.filter(c => c.count > 0)
  } catch (e) {
    console.error('Error fetching categories:', e)
  }
}

const selectedCategoryName = computed(() => {
  const cat = categories.value.find(c => c.slug === selectedCategory.value)
  return cat?.name || selectedCategory.value
})

const selectedCategoryId = computed(() => {
  const cat = categories.value.find(c => c.slug === selectedCategory.value)
  return cat?.id || 0
})

const selectCategory = (slug: string) => {
  selectedCategory.value = slug
  router.replace({ query: slug ? { category: slug } : {} })
  loadBooks(1)
}

const loadBooks = (page: number) => {
  bookStore.fetchAllBooks(page, perPage, searchQuery.value, selectedCategoryId.value)
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const onSearchInput = useDebounceFn(() => {
  const q = searchQuery.value.trim()
  if (q.length >= 3 || q.length === 0) {
    loadBooks(1)
  }
}, 300)

// Compute smart pagination pages
const paginationPages = computed(() => {
  const total = bookStore.totalPages
  const current = bookStore.currentPage
  const pages: (number | string)[] = []

  if (total <= 7) {
    for (let i = 1; i <= total; i++) pages.push(i)
    return pages
  }

  pages.push(1)
  if (current > 3) pages.push('...')

  const start = Math.max(2, current - 1)
  const end = Math.min(total - 1, current + 1)
  for (let i = start; i <= end; i++) pages.push(i)

  if (current < total - 2) pages.push('...')
  pages.push(total)

  return pages
})

onMounted(() => {
  fetchCategories()
  loadBooks(1)
})

// Watch for query param changes (e.g. from detail page category links)
watch(() => route.query.category, (newCat) => {
  const cat = (newCat as string) || ''
  if (cat !== selectedCategory.value) {
    selectedCategory.value = cat
    loadBooks(1)
  }
})

useSeoMeta({
  title: 'Katalog Buku - PermataPress',
  description: 'Lihat semua koleksi buku dari PermataPress. Penerbit buku berkualitas berbasis di Surabaya.'
})
</script>

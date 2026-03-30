<template>
  <header class="header-fixed w-full border-b-3 border-border-brutal dark:border-slate-700">
    <div class="container mx-auto px-4 lg:px-10 h-16 flex items-center justify-between gap-4">

      <div class="flex items-center gap-4 lg:gap-8 flex-1 min-w-0">
        <!-- Logo and Brand -->
        <NuxtLink to="/" class="flex items-center shrink-0">
          <img src="/logo.png" alt="PermataPress" class="h-9 md:h-10 w-auto" />
        </NuxtLink>

        <!-- Desktop Search Bar -->
        <div v-if="showSearch" class="hidden md:flex flex-1 max-w-md relative min-w-0">
          <label for="desktop-search" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">
            <span class="material-symbols-outlined">search</span>
          </label>
          <input
            id="desktop-search"
            v-model="searchQuery"
            @input="onSearchInput"
            type="text"
            class="input-brutal pl-10 pr-4"
            placeholder="Cari judul buku, penulis, atau ISBN..."
          />
        </div>
      </div>

      <!-- Right Action Area -->
      <div class="flex items-center gap-4 lg:gap-8 shrink-0">
        <!-- Desktop Navigation -->
        <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-5">
          <NuxtLink to="/katalog" class="nav-link-brutal">Katalog</NuxtLink>

          <template v-for="page in navPages" :key="page.id">
            <!-- Page with children → dropdown -->
            <div v-if="page.children.length > 0" class="relative group">
              <button
                type="button"
                class="nav-link-brutal flex items-center gap-1"
              >
                {{ page.title }}
                <span class="material-symbols-outlined text-sm transition-transform group-hover:rotate-180">expand_more</span>
              </button>
              <!-- Dropdown -->
              <div class="absolute top-full left-0 pt-1 hidden group-hover:block min-w-[200px] z-50">
                <div class="bg-white dark:bg-surface-dark border-2 border-border-brutal dark:border-slate-600 shadow-brutal">
                  <NuxtLink
                    :to="`/halaman/${page.slug}`"
                    class="block px-4 py-2.5 text-sm font-heading font-bold uppercase tracking-wide hover:bg-primary hover:text-white transition-colors border-b-2 border-border-brutal dark:border-slate-600"
                  >{{ page.title }}</NuxtLink>
                  <NuxtLink
                    v-for="child in page.children"
                    :key="child.id"
                    :to="`/halaman/${child.slug}`"
                    class="block px-4 py-2.5 text-sm font-heading font-bold uppercase tracking-wide hover:bg-primary hover:text-white transition-colors border-b-2 border-border-brutal dark:border-slate-600 last:border-b-0"
                  >{{ child.title }}</NuxtLink>
                </div>
              </div>
            </div>

            <!-- Page without children → simple link -->
            <NuxtLink
              v-else
              :to="`/halaman/${page.slug}`"
              class="nav-link-brutal"
            >{{ page.title }}</NuxtLink>
          </template>

          <NuxtLink to="/contact" class="nav-link-brutal">Kontak</NuxtLink>
        </nav>

        <!-- Icons -->
        <div class="flex items-center gap-3">
          <!-- Mobile menu button -->
          <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden flex items-center justify-center size-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark shadow-brutal-sm active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all">
            <span class="material-symbols-outlined text-xl">{{ mobileMenuOpen ? 'close' : 'menu' }}</span>
          </button>

          <!-- Cart icon -->
          <NuxtLink to="/checkout" class="flex items-center justify-center size-10 lg:size-auto lg:px-4 lg:py-2 border-2 border-border-brutal dark:border-slate-600 bg-primary text-white shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all relative">
            <span class="material-symbols-outlined text-xl">shopping_cart</span>
            <span v-if="cartStore.totalItems > 0" class="absolute -top-2 -right-2 h-5 w-5 flex items-center justify-center bg-red-500 border-2 border-border-brutal text-[10px] text-white font-bold">{{ cartStore.totalItems > 99 ? '99+' : cartStore.totalItems }}</span>
          </NuxtLink>

          <!-- Profile icon (desktop only) -->
          <button type="button" class="hidden lg:flex items-center justify-center size-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark shadow-brutal-sm hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all">
            <span class="material-symbols-outlined">person</span>
          </button>
        </div>
      </div>

    </div>

    <!-- Mobile Search Bar -->
    <div v-if="showSearch" class="md:hidden px-4 pb-3">
      <div class="relative">
        <label class="flex items-center w-full">
          <span class="material-symbols-outlined text-slate-500 absolute left-3">search</span>
          <input
            v-model="searchQuery"
            @input="onSearchInput"
            class="input-brutal pl-10 pr-4"
            placeholder="Cari buku, penulis, atau ISBN"
            type="text"
          />
        </label>
      </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div v-if="mobileMenuOpen" class="lg:hidden border-t-2 border-border-brutal dark:border-slate-700 bg-white dark:bg-background-dark max-h-[70vh] overflow-y-auto">
      <nav class="container mx-auto px-4 py-3 flex flex-col gap-1">
        <NuxtLink to="/katalog" @click="mobileMenuOpen = false" class="mobile-nav-link">Katalog</NuxtLink>

        <template v-for="page in navPages" :key="page.id">
          <!-- Page with children -->
          <template v-if="page.children.length > 0">
            <button
              type="button"
              @click="toggleMobileSubmenu(page.id)"
              class="mobile-nav-link flex items-center justify-between"
            >
              {{ page.title }}
              <span class="material-symbols-outlined text-sm transition-transform" :class="{ 'rotate-180': openSubmenu === page.id }">expand_more</span>
            </button>
            <div v-if="openSubmenu === page.id" class="ml-4 flex flex-col gap-1 border-l-3 border-primary pl-3">
              <NuxtLink
                :to="`/halaman/${page.slug}`"
                @click="mobileMenuOpen = false"
                class="mobile-nav-link text-xs"
              >{{ page.title }}</NuxtLink>
              <NuxtLink
                v-for="child in page.children"
                :key="child.id"
                :to="`/halaman/${child.slug}`"
                @click="mobileMenuOpen = false"
                class="mobile-nav-link text-xs"
              >{{ child.title }}</NuxtLink>
            </div>
          </template>

          <!-- Page without children -->
          <NuxtLink
            v-else
            :to="`/halaman/${page.slug}`"
            @click="mobileMenuOpen = false"
            class="mobile-nav-link"
          >{{ page.title }}</NuxtLink>
        </template>

        <NuxtLink to="/contact" @click="mobileMenuOpen = false" class="mobile-nav-link">Kontak</NuxtLink>
      </nav>
    </div>
  </header>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { useBookStore } from '~/stores/useBookStore'
import { useCartStore } from '~/stores/useCartStore'
import { useDebounceFn } from '@vueuse/core'

interface NavPage {
  id: number
  title: string
  slug: string
  parent: number
  menu_order: number
  children: NavPage[]
}

const props = defineProps({
  showSearch: {
    type: Boolean,
    default: true
  }
})

const bookStore = useBookStore()
const cartStore = useCartStore()
const searchQuery = ref(bookStore.searchQuery)
const mobileMenuOpen = ref(false)
const openSubmenu = ref<number | null>(null)
const navPages = ref<NavPage[]>([])

const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

// Fetch nav pages from WP
const fetchNavPages = async () => {
  try {
    const data = await $fetch<NavPage[]>(`${wpApiBase}?rest_route=/permatapress/v1/nav-pages`)
    navPages.value = data
  } catch (e) {
    console.error('Error fetching nav pages:', e)
  }
}

const toggleMobileSubmenu = (id: number) => {
  openSubmenu.value = openSubmenu.value === id ? null : id
}

onMounted(() => {
  fetchNavPages()
})

// Debounced search fn using vueuse
const debouncedSearch = useDebounceFn((query: string) => {
  bookStore.searchQuery = query
  bookStore.fetchBooks(query)
}, 500)

const onSearchInput = () => {
  debouncedSearch(searchQuery.value)
}

// Sync with store if it gets cleared externally
watch(() => bookStore.searchQuery, (newVal) => {
  searchQuery.value = newVal
})
</script>

<style scoped>
.header-fixed {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 9999;
  background-color: #ffffff;
}
:root.dark .header-fixed,
.dark .header-fixed {
  background-color: #0a0a0a;
}
.nav-link-brutal {
  @apply text-sm font-heading font-bold uppercase tracking-wide hover:text-primary transition-colors cursor-pointer;
}
.mobile-nav-link {
  @apply px-4 py-2.5 text-sm font-heading font-bold uppercase tracking-wide hover:bg-primary/10 hover:text-primary transition-colors border-2 border-transparent hover:border-border-brutal;
}
</style>

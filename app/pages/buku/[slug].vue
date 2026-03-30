<template>
  <div v-if="isLoading" class="flex justify-center items-center py-20 min-h-[50vh]">
    <span class="material-symbols-outlined animate-spin text-primary text-5xl">sync</span>
  </div>

  <div v-else-if="book" class="px-4 lg:px-40 py-4 lg:py-12 pb-24 md:pb-8">
    <!-- Breadcrumb -->
    <div class="mb-6 flex items-center gap-2 text-sm text-slate-500 font-body">
      <NuxtLink to="/" class="hover:text-primary transition-colors font-medium">Beranda</NuxtLink>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span>Detail Buku</span>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="font-heading font-bold text-slate-900 dark:text-slate-100 line-clamp-1" v-html="book.title.rendered"></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
      <!-- Book Cover Column -->
      <div class="lg:col-span-5 flex flex-col gap-6">
        <div class="aspect-[3/4] w-full bg-slate-200 dark:bg-slate-800 overflow-hidden border-3 border-border-brutal dark:border-slate-700 shadow-brutal-lg">
          <img
            :src="imageUrl"
            :alt="book.title.rendered"
            class="w-full h-full object-cover"
          />
        </div>
      </div>

      <!-- Book Details Column -->
      <div class="lg:col-span-7 flex flex-col">
        <div class="mb-2">
          <span v-if="book.meta?.bestseller" class="badge-brutal bg-primary text-white">Bestseller</span>
        </div>

        <h1 class="text-xl md:text-3xl lg:text-4xl leading-tight text-slate-900 dark:text-white mb-1" v-html="book.title.rendered"></h1>

        <p class="text-sm md:text-base text-slate-500 dark:text-slate-400 mb-4 italic font-body">by {{ author }}</p>

        <div class="flex items-center gap-3 mb-6">
          <h2 class="text-2xl md:text-3xl font-heading font-bold text-primary">{{ formattedPrice }}</h2>
          <div class="flex items-center badge-brutal bg-yellow-100 text-yellow-800 border-yellow-600">
            <span class="material-symbols-outlined text-yellow-500 fill-1 text-sm">star</span>
            <span class="ml-1 text-xs font-bold">{{ rating }}</span>
          </div>
        </div>

        <!-- Call to Action Actions -->
        <div class="flex flex-wrap gap-3 mb-8">
          <button
            type="button"
            @click="handleAddToCart"
            :class="[
              'flex-1 min-w-[140px] py-3 font-heading font-bold text-sm md:text-base flex items-center justify-center gap-2 border-2 border-border-brutal transition-all',
              cartStore.isInCart(book.id)
                ? 'bg-green-500 text-white shadow-brutal-sm'
                : 'bg-primary text-white shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px]'
            ]"
          >
            <span class="material-symbols-outlined">{{ cartStore.isInCart(book.id) ? 'check_circle' : 'shopping_cart' }}</span>
            {{ cartStore.isInCart(book.id) ? 'Sudah di Keranjang' : 'Tambah Keranjang' }}
          </button>
          <NuxtLink
            to="/checkout"
            @click="handleBuyNow"
            class="flex-1 min-w-[140px] py-3 border-2 border-border-brutal dark:border-slate-600 text-slate-900 dark:text-slate-100 font-heading font-bold text-sm md:text-base bg-white dark:bg-surface-dark shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px] flex items-center justify-center gap-2 transition-all"
          >
            <span class="material-symbols-outlined">bolt</span> Beli Sekarang
          </NuxtLink>
        </div>

        <!-- Categories & Tags -->
        <div v-if="book.product_categories?.length || book.product_tags?.length" class="flex flex-wrap gap-4 mb-8">
          <div v-if="book.product_categories?.length">
            <p class="text-xs font-heading font-bold text-slate-400 uppercase tracking-wide mb-1.5">Kategori</p>
            <div class="flex flex-wrap gap-1.5">
              <NuxtLink
                v-for="cat in book.product_categories"
                :key="cat.id"
                :to="`/katalog?category=${cat.slug}`"
                class="px-3 py-1 text-xs font-heading font-bold border-2 border-border-brutal dark:border-slate-600 bg-primary/10 text-primary shadow-brutal-sm hover:bg-primary hover:text-white transition-all"
              >{{ cat.name }}</NuxtLink>
            </div>
          </div>
          <div v-if="book.product_tags?.length">
            <p class="text-xs font-heading font-bold text-slate-400 uppercase tracking-wide mb-1.5">Tags</p>
            <div class="flex flex-wrap gap-1.5">
              <span
                v-for="tag in book.product_tags"
                :key="tag.id"
                class="px-3 py-1 text-xs font-heading font-bold border-2 border-border-brutal dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-brutal-sm"
              >#{{ tag.name }}</span>
            </div>
          </div>
        </div>

        <!-- Product Attributes / Spesifikasi -->
        <div v-if="book.product_attributes?.length" class="mb-10">
          <h2 class="text-xl mb-4 border-b-2 border-border-brutal dark:border-slate-700 pb-2">Spesifikasi Buku</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div
              v-for="attr in book.product_attributes"
              :key="attr.name"
              class="flex items-start gap-3 bg-white dark:bg-surface-dark border-2 border-border-brutal dark:border-slate-700 p-3 shadow-brutal-sm"
            >
              <span class="material-symbols-outlined text-primary text-lg shrink-0 mt-0.5">info</span>
              <div>
                <p class="text-xs font-heading font-bold text-slate-400 uppercase">{{ attr.name }}</p>
                <p class="text-sm font-body font-semibold text-slate-900 dark:text-slate-100">{{ attr.values.join(', ') }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Synopsis Section -->
        <div class="mb-10">
          <h2 class="text-xl mb-4 border-b-2 border-border-brutal dark:border-slate-700 pb-2">Sinopsis</h2>
          <div class="prose dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 leading-relaxed font-body" v-html="book.content.rendered"></div>
        </div>

      </div>
    </div>
  </div>

  <div v-else class="text-center py-20 min-h-[50vh]">
    <h2 class="text-2xl">Buku tidak ditemukan</h2>
    <NuxtLink to="/" class="mt-4 btn-brutal-primary inline-block">Kembali ke Beranda</NuxtLink>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useSeoMeta, useRuntimeConfig } from '#imports'
import type { Book } from '~/stores/useBookStore'
import { useCartStore } from '~/stores/useCartStore'

const route = useRoute()
const slug = route.params.slug as string
const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'
const cartStore = useCartStore()

// SSR friendly fetch
const { data, pending: isLoading } = await useAsyncData<Book[]>(
  `book-${slug}`,
  () => $fetch(`${wpApiBase}?rest_route=/wp/v2/product&_embed=1&slug=${slug}`)
)

const book = computed(() => data.value && data.value.length > 0 ? data.value[0] : null)

const imageUrl = computed(() => {
  return book.value?._embedded?.['wp:featuredmedia']?.[0]?.source_url || 'https://via.placeholder.com/600x800?text=No+Cover'
})

const author = computed(() => book.value?.book_author || book.value?.meta?.author || 'Unknown Author')
const price = computed(() => book.value?.product_price || book.value?.meta?.price || 0)
const rating = computed(() => book.value?.meta?.rating || 4.5)

const formattedPrice = computed(() => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price.value)
})

const handleAddToCart = () => {
  if (book.value && !cartStore.isInCart(book.value.id)) {
    cartStore.addToCart(book.value)
  }
}

const handleBuyNow = () => {
  if (book.value && !cartStore.isInCart(book.value.id)) {
    cartStore.addToCart(book.value)
  }
}

if (book.value) {
  const titleText = book.value.title.rendered.replace(/<[^>]+>/g, '')
  const seoTitle = titleText.length > 55 ? `${titleText.substring(0, 55)}... - PermataPress` : `${titleText} - PermataPress`
  const descriptionText = book.value.excerpt?.rendered
    ? book.value.excerpt.rendered.replace(/<[^>]+>/g, '').substring(0, 150) + '...'
    : `Beli buku ${titleText} dari Permata Press`

  useSeoMeta({
    title: seoTitle,
    description: descriptionText,
    ogImage: imageUrl.value,
    ogTitle: seoTitle,
    ogDescription: descriptionText
  })
}
</script>

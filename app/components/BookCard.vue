<template>
  <div class="relative card-brutal p-3 transition-all hover:shadow-brutal-hover hover:-translate-x-[2px] hover:-translate-y-[2px] group flex-1 flex flex-col">
    <NuxtLink :to="`/buku/${book.slug}`" class="block w-full flex-1">

      <!-- Discount Badge (if any) -->
      <div v-if="discount" class="absolute top-5 left-5 z-10 badge-brutal bg-red-500 text-white border-border-brutal">
        {{ discount }}% OFF
      </div>

      <div class="aspect-[3/4] bg-slate-200 dark:bg-slate-700 mb-3 overflow-hidden border-2 border-border-brutal dark:border-slate-600">
        <img
          :src="imageUrl"
          :alt="book.title.rendered"
          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
        />
      </div>

      <h3 class="font-heading font-bold text-sm text-slate-900 dark:text-slate-100 line-clamp-1" v-html="book.title.rendered"></h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mb-2 line-clamp-1 font-body">{{ author }}</p>

      <div class="flex items-baseline gap-2">
        <span class="text-primary font-heading font-bold">{{ formattedPrice }}</span>
        <span v-if="originalPrice" class="text-xs text-slate-400 line-through">{{ formattedOriginalPrice }}</span>
      </div>

    </NuxtLink>

    <!-- Add to Cart Button -->
    <button
      type="button"
      @click="handleAddToCart"
      :class="[
        'mt-3 w-full py-2 text-sm font-heading font-bold flex items-center justify-center gap-1.5 border-2 transition-all',
        cartStore.isInCart(book.id)
          ? 'bg-green-500 text-white border-border-brutal shadow-brutal-sm'
          : 'bg-primary/10 text-primary border-border-brutal dark:border-slate-600 shadow-brutal-sm hover:bg-primary hover:text-white active:shadow-none active:translate-x-[2px] active:translate-y-[2px]'
      ]"
    >
      <span class="material-symbols-outlined text-base">{{ cartStore.isInCart(book.id) ? 'check_circle' : 'add_shopping_cart' }}</span>
      {{ cartStore.isInCart(book.id) ? 'Ditambahkan' : 'Tambah Keranjang' }}
    </button>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { Book } from '~/stores/useBookStore'
import { useCartStore } from '~/stores/useCartStore'

const props = defineProps<{
  book: Book
}>()

const cartStore = useCartStore()

// Safely extract WP REST API data
const imageUrl = computed(() => {
  if (props.book._embedded?.['wp:featuredmedia']?.[0]?.source_url) {
    return props.book._embedded['wp:featuredmedia'][0].source_url
  }
  return 'https://via.placeholder.com/300x400?text=No+Cover' // Fallback image
})

const author = computed(() => props.book.book_author || props.book.meta?.author || 'Unknown Author')
const price = computed(() => props.book.product_price || props.book.meta?.price || 0)
const discount = computed(() => props.book.product_discount || props.book.meta?.discount || 0)
const rating = computed(() => props.book.meta?.rating || 4.5)

const originalPrice = computed(() => (discount.value ? price.value / (1 - discount.value / 100) : 0))

const formatRupiah = (val: number) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val)
}

const formattedPrice = computed(() => formatRupiah(price.value))
const formattedOriginalPrice = computed(() => originalPrice.value ? formatRupiah(originalPrice.value) : '')

const handleAddToCart = () => {
  if (!cartStore.isInCart(props.book.id)) {
    cartStore.addToCart(props.book)
  }
}
</script>

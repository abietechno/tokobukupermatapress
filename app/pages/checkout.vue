<template>
  <div class="container mx-auto px-4 lg:px-10 py-6 pb-24 md:pb-8">
    <h1 class="text-2xl md:text-3xl text-slate-900 dark:text-slate-100 mb-6">Keranjang Belanja</h1>

    <!-- Empty Cart -->
    <div v-if="cartStore.items.length === 0" class="text-center py-16">
      <span class="material-symbols-outlined text-7xl mb-4 text-slate-300 dark:text-slate-700">shopping_cart</span>
      <p class="text-lg font-heading font-bold text-slate-500">Keranjang masih kosong</p>
      <p class="text-sm text-slate-400 mt-1 mb-6 font-body">Yuk mulai belanja buku!</p>
      <NuxtLink to="/katalog" class="btn-brutal-primary inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-lg">menu_book</span>
        Lihat Katalog
      </NuxtLink>
    </div>

    <!-- Cart with Items -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <!-- Cart Items -->
      <div class="lg:col-span-7">
        <div class="space-y-4">
          <div
            v-for="item in cartStore.items"
            :key="item.book.id"
            class="flex gap-4 card-brutal p-4"
          >
            <!-- Book Image -->
            <NuxtLink :to="`/buku/${item.book.slug}`" class="shrink-0">
              <div class="w-20 h-28 md:w-24 md:h-32 overflow-hidden bg-slate-200 dark:bg-slate-700 border-2 border-border-brutal dark:border-slate-600">
                <img
                  :src="getImageUrl(item.book)"
                  :alt="item.book.title.rendered"
                  class="w-full h-full object-cover"
                />
              </div>
            </NuxtLink>

            <!-- Book Info -->
            <div class="flex-1 min-w-0">
              <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 line-clamp-2 text-sm md:text-base" v-html="item.book.title.rendered"></h3>
              <p class="text-xs text-slate-500 mt-0.5 font-body">{{ item.book.book_author || item.book.meta?.author || '' }}</p>
              <p class="text-primary font-heading font-bold mt-2">{{ formatRupiah(getItemPrice(item.book)) }}</p>

              <!-- Quantity Controls -->
              <div class="flex items-center gap-3 mt-3">
                <div class="flex items-center border-2 border-border-brutal dark:border-slate-600 overflow-hidden">
                  <button
                    type="button"
                    @click="cartStore.updateQuantity(item.book.id, item.quantity - 1)"
                    class="w-8 h-8 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                  >
                    <span class="material-symbols-outlined text-base">remove</span>
                  </button>
                  <span class="w-10 h-8 flex items-center justify-center text-sm font-heading font-bold border-x-2 border-border-brutal dark:border-slate-600">{{ item.quantity }}</span>
                  <button
                    type="button"
                    @click="cartStore.updateQuantity(item.book.id, item.quantity + 1)"
                    class="w-8 h-8 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                  >
                    <span class="material-symbols-outlined text-base">add</span>
                  </button>
                </div>
                <button
                  type="button"
                  @click="cartStore.removeFromCart(item.book.id)"
                  class="text-red-400 hover:text-red-600 transition-colors p-1 border-2 border-transparent hover:border-red-400"
                >
                  <span class="material-symbols-outlined text-lg">delete</span>
                </button>
              </div>
            </div>

            <!-- Subtotal -->
            <div class="hidden md:flex flex-col items-end justify-center shrink-0">
              <p class="text-xs text-slate-400 font-heading uppercase">Subtotal</p>
              <p class="font-heading font-bold text-slate-900 dark:text-slate-100">{{ formatRupiah(getItemPrice(item.book) * item.quantity) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Checkout Form -->
      <div class="lg:col-span-5">
        <div class="card-brutal p-6 sticky top-24">
          <h2 class="text-lg font-heading font-bold text-slate-900 dark:text-slate-100 mb-4">Ringkasan Pesanan</h2>

          <!-- Summary -->
          <div class="border-b-2 border-border-brutal dark:border-slate-700 pb-4 mb-4">
            <div class="flex justify-between text-sm text-slate-500 mb-2 font-body">
              <span>Total Item</span>
              <span class="font-heading font-bold text-slate-700 dark:text-slate-300">{{ cartStore.totalItems }} buku</span>
            </div>
            <div class="flex justify-between text-lg font-heading font-bold text-slate-900 dark:text-slate-100">
              <span>Total Harga</span>
              <span class="text-primary">{{ formatRupiah(cartStore.totalPrice) }}</span>
            </div>
          </div>

          <!-- Form -->
          <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 mb-3 uppercase tracking-wide text-sm">Data Pemesan</h3>
          <form @submit.prevent="handleSubmit" class="space-y-3">
            <div>
              <label for="nama" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Nama Lengkap *</label>
              <input
                id="nama"
                v-model="form.nama"
                type="text"
                required
                class="input-brutal"
                placeholder="Masukkan nama lengkap"
              />
            </div>
            <div>
              <label for="telp" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">No. Telepon *</label>
              <input
                id="telp"
                v-model="form.telp"
                type="tel"
                required
                class="input-brutal"
                placeholder="08xxxxxxxxxx"
              />
            </div>
            <div>
              <label for="instansi" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Instansi / Kantor</label>
              <input
                id="instansi"
                v-model="form.instansi"
                type="text"
                class="input-brutal"
                placeholder="Opsional"
              />
            </div>
            <div>
              <label for="alamat" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Alamat Pengiriman *</label>
              <textarea
                id="alamat"
                v-model="form.alamat"
                required
                rows="3"
                class="input-brutal resize-none"
                placeholder="Masukkan alamat lengkap pengiriman"
              ></textarea>
            </div>

            <button
              type="submit"
              :disabled="!isFormValid"
              class="w-full py-3 bg-green-500 text-white font-heading font-bold text-base flex items-center justify-center gap-2 border-2 border-border-brutal shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px] transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-brutal disabled:hover:translate-x-0 disabled:hover:translate-y-0 mt-2"
            >
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              Pesan via WhatsApp
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useCartStore } from '~/stores/useCartStore'
import type { Book } from '~/stores/useBookStore'

const cartStore = useCartStore()

const form = ref({
  nama: '',
  telp: '',
  instansi: '',
  alamat: ''
})

const isFormValid = computed(() => {
  return form.value.nama.trim() !== '' &&
         form.value.telp.trim() !== '' &&
         form.value.alamat.trim() !== ''
})

const getImageUrl = (book: Book) => {
  return book._embedded?.['wp:featuredmedia']?.[0]?.source_url || 'https://via.placeholder.com/100x140?text=No+Cover'
}

const getItemPrice = (book: Book) => {
  return book.product_price || book.meta?.price || 0
}

const formatRupiah = (val: number) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val)
}

const handleSubmit = () => {
  if (!isFormValid.value) return
  const url = cartStore.getWhatsAppUrl(form.value)
  window.open(url, '_blank')
}

useSeoMeta({
  title: 'Keranjang Belanja - PermataPress',
  description: 'Checkout pesanan buku dari PermataPress'
})
</script>

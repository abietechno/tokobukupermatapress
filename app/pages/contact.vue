<template>
  <div class="container mx-auto px-4 lg:px-10 py-6 pb-24 md:pb-8">
    <!-- Page Header -->
    <div class="mb-8">
      <h1 class="text-2xl md:text-3xl text-slate-900 dark:text-slate-100">Hubungi Kami</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 font-body">Ada pertanyaan? Jangan ragu untuk menghubungi kami</p>
    </div>

    <!-- Loading -->
    <div v-if="isLoading" class="flex justify-center py-16">
      <span class="material-symbols-outlined animate-spin text-primary text-4xl">sync</span>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <!-- Left: Contact Info + Map -->
      <div class="lg:col-span-7 space-y-6">
        <!-- Google Maps Embed -->
        <div class="overflow-hidden border-3 border-border-brutal dark:border-slate-700 shadow-brutal">
          <iframe
            :src="contact.maps_embed"
            width="100%"
            height="350"
            style="border:0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            class="w-full"
          ></iframe>
        </div>

        <!-- Contact Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Address -->
          <div class="card-brutal p-5">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-primary/10 flex items-center justify-center shrink-0 border-2 border-border-brutal dark:border-slate-600">
                <span class="material-symbols-outlined text-primary">location_on</span>
              </div>
              <div>
                <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 text-sm mb-1">Alamat</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed whitespace-pre-line font-body">{{ contact.address }}</p>
              </div>
            </div>
          </div>

          <!-- Phone -->
          <div class="card-brutal p-5">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 flex items-center justify-center shrink-0 border-2 border-border-brutal dark:border-slate-600">
                <span class="material-symbols-outlined text-green-600">phone</span>
              </div>
              <div>
                <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 text-sm mb-1">Telepon</h3>
                <a :href="`tel:${contact.phone?.replace(/\s/g, '')}`" class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary transition-colors font-body">{{ contact.phone }}</a>
              </div>
            </div>
          </div>

          <!-- Email -->
          <div class="card-brutal p-5">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center shrink-0 border-2 border-border-brutal dark:border-slate-600">
                <span class="material-symbols-outlined text-blue-600">mail</span>
              </div>
              <div>
                <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 text-sm mb-1">Email</h3>
                <a :href="`mailto:${contact.email}`" class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary transition-colors font-body">{{ contact.email }}</a>
              </div>
            </div>
          </div>

          <!-- WhatsApp -->
          <div class="card-brutal p-5">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 flex items-center justify-center shrink-0 border-2 border-border-brutal dark:border-slate-600">
                <svg class="w-5 h-5 text-green-600" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              </div>
              <div>
                <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 text-sm mb-1">WhatsApp</h3>
                <a :href="`https://wa.me/${contact.whatsapp}`" target="_blank" class="text-sm text-slate-500 dark:text-slate-400 hover:text-green-600 transition-colors font-body">Chat via WhatsApp</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Business Hours -->
        <div class="card-brutal p-5">
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/20 flex items-center justify-center shrink-0 border-2 border-border-brutal dark:border-slate-600">
              <span class="material-symbols-outlined text-amber-600">schedule</span>
            </div>
            <div>
              <h3 class="font-heading font-bold text-slate-900 dark:text-slate-100 text-sm mb-2">Jam Operasional</h3>
              <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed whitespace-pre-line font-body">{{ contact.hours }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="lg:col-span-5">
        <div class="card-brutal p-6 sticky top-24">
          <h2 class="text-lg font-heading font-bold text-slate-900 dark:text-slate-100 mb-1">Kirim Pesan</h2>
          <p class="text-xs text-slate-400 mb-5 font-body">Pesan akan dikirim melalui WhatsApp</p>

          <form @submit.prevent="handleSubmit" class="space-y-3">
            <div>
              <label for="contact-nama" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Nama Lengkap *</label>
              <input
                id="contact-nama"
                v-model="form.nama"
                type="text"
                required
                class="input-brutal"
                placeholder="Masukkan nama lengkap"
              />
            </div>
            <div>
              <label for="contact-email" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Email</label>
              <input
                id="contact-email"
                v-model="form.email"
                type="email"
                class="input-brutal"
                placeholder="email@contoh.com"
              />
            </div>
            <div>
              <label for="contact-telp" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">No. Telepon *</label>
              <input
                id="contact-telp"
                v-model="form.telp"
                type="tel"
                required
                class="input-brutal"
                placeholder="08xxxxxxxxxx"
              />
            </div>
            <div>
              <label for="contact-subject" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Subjek *</label>
              <select
                id="contact-subject"
                v-model="form.subject"
                required
                class="input-brutal"
              >
                <option value="">Pilih subjek</option>
                <option value="Pemesanan Buku">Pemesanan Buku</option>
                <option value="Kerja Sama">Kerja Sama Penerbitan</option>
                <option value="Informasi Produk">Informasi Produk</option>
                <option value="Komplain">Komplain / Keluhan</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div>
              <label for="contact-pesan" class="block text-xs font-heading font-bold text-slate-500 mb-1 uppercase">Pesan *</label>
              <textarea
                id="contact-pesan"
                v-model="form.pesan"
                required
                rows="4"
                class="input-brutal resize-none"
                placeholder="Tulis pesan Anda..."
              ></textarea>
            </div>

            <button
              type="submit"
              :disabled="!isFormValid"
              class="w-full py-3 bg-green-500 text-white font-heading font-bold text-base flex items-center justify-center gap-2 border-2 border-border-brutal shadow-brutal hover:shadow-brutal-hover hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-brutal-active active:translate-x-[3px] active:translate-y-[3px] transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-brutal disabled:hover:translate-x-0 disabled:hover:translate-y-0 mt-2"
            >
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              Kirim via WhatsApp
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

interface ContactInfo {
  address: string
  phone: string
  email: string
  whatsapp: string
  maps_embed: string
  hours: string
}

const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

// Fetch contact settings from WP REST API
const { data, pending: isLoading } = await useAsyncData<ContactInfo>(
  'contact-settings',
  () => $fetch(`${wpApiBase}?rest_route=/permatapress/v1/contact`)
)

const contact = computed<ContactInfo>(() => data.value || {
  address: 'Jl. Simo Rukun 5/9-AA, Sukomanunggal - Surabaya',
  phone: '0813 3095 3978',
  email: 'info@permatapress.co.id',
  whatsapp: '6281330953978',
  maps_embed: '',
  hours: 'Senin - Jumat: 08:00 - 17:00'
})

const form = ref({
  nama: '',
  email: '',
  telp: '',
  subject: '',
  pesan: ''
})

const isFormValid = computed(() => {
  return form.value.nama.trim() !== '' &&
         form.value.telp.trim() !== '' &&
         form.value.subject !== '' &&
         form.value.pesan.trim() !== ''
})

const handleSubmit = () => {
  if (!isFormValid.value) return

  let message = `*PESAN DARI WEBSITE PERMATA PRESS*\n\n`
  message += `*Pengirim:*\n`
  message += `Nama: ${form.value.nama}\n`
  if (form.value.email) message += `Email: ${form.value.email}\n`
  message += `Telp: ${form.value.telp}\n\n`
  message += `*Subjek:* ${form.value.subject}\n\n`
  message += `*Pesan:*\n${form.value.pesan}`

  const phone = contact.value.whatsapp || '6281330953978'
  const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`
  window.open(url, '_blank')
}

useSeoMeta({
  title: 'Hubungi Kami - PermataPress',
  description: 'Hubungi PermataPress untuk pemesanan buku, kerja sama penerbitan, atau informasi lainnya. Jl. Simo Rukun 5/9-AA, Sukomanunggal - Surabaya.'
})
</script>

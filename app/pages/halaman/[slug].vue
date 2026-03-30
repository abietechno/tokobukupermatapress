<template>
  <div v-if="isLoading" class="flex justify-center items-center py-20 min-h-[50vh]">
    <span class="material-symbols-outlined animate-spin text-primary text-5xl">sync</span>
  </div>

  <div v-else-if="page" class="container mx-auto px-4 lg:px-10 py-6 lg:py-12 pb-24 md:pb-8">
    <!-- Breadcrumb -->
    <div class="mb-6 flex items-center gap-2 text-sm text-slate-500 font-body">
      <NuxtLink to="/" class="hover:text-primary transition-colors font-medium">Beranda</NuxtLink>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="font-heading font-bold text-slate-900 dark:text-slate-100" v-html="page.title.rendered"></span>
    </div>

    <!-- Page Title -->
    <h1 class="text-2xl md:text-4xl text-slate-900 dark:text-slate-100 mb-8 pb-4 border-b-3 border-border-brutal dark:border-slate-700" v-html="page.title.rendered"></h1>

    <!-- Featured Image -->
    <div v-if="imageUrl" class="mb-8 border-3 border-border-brutal dark:border-slate-700 shadow-brutal overflow-hidden">
      <img :src="imageUrl" :alt="page.title.rendered" class="w-full h-auto max-h-[400px] object-cover" />
    </div>

    <!-- Page Content -->
    <div class="prose dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 leading-relaxed font-body" v-html="page.content.rendered"></div>
  </div>

  <div v-else class="text-center py-20 min-h-[50vh]">
    <span class="material-symbols-outlined text-7xl mb-4 text-slate-300 dark:text-slate-700">error</span>
    <h2 class="text-2xl font-heading font-bold">Halaman tidak ditemukan</h2>
    <NuxtLink to="/" class="mt-4 btn-brutal-primary inline-block">Kembali ke Beranda</NuxtLink>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'

interface WpPage {
  id: number
  title: { rendered: string }
  content: { rendered: string }
  excerpt: { rendered: string }
  slug: string
  _embedded?: {
    'wp:featuredmedia'?: Array<{ source_url: string }>
  }
}

const route = useRoute()
const slug = route.params.slug as string
const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

const { data, pending: isLoading } = await useAsyncData<WpPage[]>(
  `page-${slug}`,
  () => $fetch(`${wpApiBase}?rest_route=/wp/v2/pages&_embed=1&slug=${slug}`)
)

const page = computed(() => data.value && data.value.length > 0 ? data.value[0] : null)

const imageUrl = computed(() => {
  return page.value?._embedded?.['wp:featuredmedia']?.[0]?.source_url || ''
})

if (page.value) {
  const titleText = page.value.title.rendered.replace(/<[^>]+>/g, '')
  const descText = page.value.excerpt?.rendered
    ? page.value.excerpt.rendered.replace(/<[^>]+>/g, '').substring(0, 150)
    : `${titleText} - PermataPress`

  useSeoMeta({
    title: `${titleText} - PermataPress`,
    description: descText,
  })
}
</script>

import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Book {
    id: number
    title: { rendered: string }
    content: { rendered: string }
    excerpt: { rendered: string }
    slug: string
    featured_media?: number
    _embedded?: {
        'wp:featuredmedia'?: Array<{ source_url: string }>
    }
    meta?: {
        price?: number
        author?: string
        discount?: number
        rating?: number
    }
    // Fields from mu-plugin REST API extension
    product_price?: number
    product_sale_price?: number
    product_discount?: number
    book_author?: string
    product_sku?: string
    stock_status?: string
    product_categories?: Array<{ id: number; name: string; slug: string }>
    product_tags?: Array<{ id: number; name: string; slug: string }>
    product_attributes?: Array<{ name: string; values: string[] }>
}

export const useBookStore = defineStore('book', () => {
    const books = ref<Book[]>([])
    const allBooks = ref<Book[]>([])
    const isLoading = ref(false)
    const searchQuery = ref('')
    const totalPages = ref(1)
    const currentPage = ref(1)
    const totalProducts = ref(0)

    const config = useRuntimeConfig()
    const wpApiBase = config.public.wpApiBase as string

    const fetchBooks = async (query = '') => {
        isLoading.value = true
        try {
            let url = `${wpApiBase}?rest_route=/wp/v2/product&_embed=1&per_page=12`
            if (query) {
                url += `&search=${encodeURIComponent(query)}`
            }

            const result = await $fetch<Book[]>(url)

            if (result) {
                books.value = result
            }
        } catch (e) {
            console.error('Error fetching books:', e)
        } finally {
            isLoading.value = false
        }
    }

    const fetchAllBooks = async (page = 1, perPage = 12, query = '', categoryId = 0) => {
        isLoading.value = true
        currentPage.value = page
        try {
            let url = `${wpApiBase}?rest_route=/wp/v2/product&_embed=1&per_page=${perPage}&page=${page}`
            if (query) {
                url += `&search=${encodeURIComponent(query)}`
            }
            if (categoryId) {
                url += `&product_cat=${categoryId}`
            }

            const response = await fetch(url)
            const data = await response.json() as Book[]

            if (data) {
                allBooks.value = data
                totalPages.value = parseInt(response.headers.get('X-WP-TotalPages') || '1')
                totalProducts.value = parseInt(response.headers.get('X-WP-Total') || '0')
            }
        } catch (e) {
            console.error('Error fetching all books:', e)
        } finally {
            isLoading.value = false
        }
    }

    const getBookBySlug = async (slug: string) => {
        try {
            const url = `${wpApiBase}?rest_route=/wp/v2/product&_embed=1&slug=${slug}`
            const result = await $fetch<Book[]>(url)
            return result && result.length > 0 ? result[0] : null
        } catch (e) {
            console.error('Error fetching book:', e)
            return null
        }
    }

    return {
        books,
        allBooks,
        isLoading,
        searchQuery,
        totalPages,
        currentPage,
        totalProducts,
        fetchBooks,
        fetchAllBooks,
        getBookBySlug
    }
})

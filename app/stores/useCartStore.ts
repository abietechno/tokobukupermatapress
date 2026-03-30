import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import type { Book } from '~/stores/useBookStore'

export interface CartItem {
    book: Book
    quantity: number
}

export const useCartStore = defineStore('cart', () => {
    const items = ref<CartItem[]>([])

    const totalItems = computed(() => {
        return items.value.reduce((sum, item) => sum + item.quantity, 0)
    })

    const totalPrice = computed(() => {
        return items.value.reduce((sum, item) => {
            const price = item.book.product_price || item.book.meta?.price || 0
            return sum + (price * item.quantity)
        }, 0)
    })

    const addToCart = (book: Book, quantity = 1) => {
        const existing = items.value.find(item => item.book.id === book.id)
        if (existing) {
            existing.quantity += quantity
        } else {
            items.value.push({ book, quantity })
        }
    }

    const removeFromCart = (bookId: number) => {
        items.value = items.value.filter(item => item.book.id !== bookId)
    }

    const updateQuantity = (bookId: number, quantity: number) => {
        const item = items.value.find(item => item.book.id === bookId)
        if (item) {
            if (quantity <= 0) {
                removeFromCart(bookId)
            } else {
                item.quantity = quantity
            }
        }
    }

    const clearCart = () => {
        items.value = []
    }

    const isInCart = (bookId: number) => {
        return items.value.some(item => item.book.id === bookId)
    }

    const formatRupiah = (val: number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val)
    }

    const generateWhatsAppMessage = (form: { nama: string, telp: string, instansi: string, alamat: string }) => {
        let message = `🛒 *PESANAN BUKU - PERMATA PRESS*\n\n`
        message += `👤 *Data Pemesan:*\n`
        message += `Nama: ${form.nama}\n`
        message += `Telp: ${form.telp}\n`
        if (form.instansi) message += `Instansi/Kantor: ${form.instansi}\n`
        message += `Alamat: ${form.alamat}\n\n`
        message += `📚 *Detail Pesanan:*\n`

        items.value.forEach((item, idx) => {
            const title = item.book.title.rendered.replace(/<[^>]+>/g, '')
            const price = item.book.product_price || item.book.meta?.price || 0
            const subtotal = price * item.quantity
            message += `${idx + 1}. ${title}\n`
            message += `   ${item.quantity} x ${formatRupiah(price)} = ${formatRupiah(subtotal)}\n`
        })

        message += `\n💰 *Total: ${formatRupiah(totalPrice.value)}*\n`
        message += `\nTerima kasih! 🙏`

        return message
    }

    const getWhatsAppUrl = (form: { nama: string, telp: string, instansi: string, alamat: string }) => {
        const phone = '6281330953978' // 0813 3095 3978
        const message = generateWhatsAppMessage(form)
        return `https://wa.me/${phone}?text=${encodeURIComponent(message)}`
    }

    return {
        items,
        totalItems,
        totalPrice,
        addToCart,
        removeFromCart,
        updateQuantity,
        clearCart,
        isInCart,
        formatRupiah,
        generateWhatsAppMessage,
        getWhatsAppUrl
    }
})

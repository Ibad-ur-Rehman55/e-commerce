<script setup>
import { ref } from 'vue'
import { router, Link } from '@inertiajs/vue3'

defineProps({
    cartCount: {
        type: Number,
        default: 0,
    },
})

const search = ref('')

const searchProduct = () => {
    if (!search.value.trim()) return

    router.get('/customer/search', {
        query: search.value
    })
}
</script>

<template>
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <h1 class="text-2xl font-bold text-blue-600">
                MyShop
            </h1>

            <!-- Menu -->
            <ul class="flex gap-8 font-medium">
                <li>
                    <Link href="/" class="hover:text-blue-600">
                        Home
                    </Link>
                </li>

                <li>
                    <Link href="/customer/products" class="hover:text-blue-600">
                        Shop
                    </Link>
                </li>

                <li>
                    <a href="#" class="hover:text-blue-600">
                        Categories
                    </a>
                </li>

                <li>
                    <Link href="/customer/contact" class="hover:text-blue-600">
                        Contact
                    </Link>
                </li>
            </ul>

            <!-- Search + Cart -->
            <div class="flex items-center gap-3">

                <input
                    v-model="search"
                    @keyup.enter="searchProduct"
                    type="text"
                    placeholder="Search products..."
                    class="border rounded-lg px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />

                <button
                    @click="searchProduct"
                    class="bg-gray-800 text-white px-4 py-2 rounded-lg"
                >
                    Search
                </button>

                <button
                    @click="router.visit(route('customer.cart'))"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                >
                    🛒 Cart ({{ cartCount }})
                </button>

            </div>

        </div>
    </nav>
</template>

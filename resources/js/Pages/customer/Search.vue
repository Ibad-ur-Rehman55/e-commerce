<script setup>
import { router } from '@inertiajs/vue3'
import ProductCard from '@/Components/customer/ProductCard.vue'

const props = defineProps({
    products: Array,
    categories: Array,
    filters: Object
})

const filterCategory = (e) => {
    router.get('/customer/search', {
        query: props.filters.query,
        category_id: e.target.value
    })
}
</script>

<template>
    <div class="container mx-auto px-4 py-8">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold">
                Search Results
            </h1>

            <p class="text-gray-500 mt-2">
                Results for "{{ filters.query }}"
            </p>
        </div>

        <!-- Category Filter -->
        <div class="mb-8">
            <select
                @change="filterCategory"
                class="border rounded-lg px-4 py-2"
            >
                <option value="">All Categories</option>

                <option
                    v-for="cat in categories"
                    :key="cat.id"
                    :value="cat.id"
                >
                    {{ cat.name }}
                </option>
            </select>
        </div>

        <!-- Products -->
        <div
            v-if="products.length"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
        >
            <ProductCard
                v-for="product in products"
                :key="product.id"
                :product="product"
            />
        </div>

        <!-- No Product Found -->
        <div
            v-else
            class="flex flex-col items-center justify-center py-20"
        >
            <div class="text-8xl animate-bounce">
                🔍
            </div>

            <h2 class="text-2xl font-bold mt-4">
                No Products Found
            </h2>

            <p class="text-gray-500 mt-2">
                We couldn't find any products matching your search.
            </p>

            <button
                @click="router.get('/customer/home')"
                class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-lg"
            >
                Back To Home
            </button>
        </div>

    </div>
</template>

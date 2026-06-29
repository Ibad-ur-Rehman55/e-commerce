<script setup>
import { Link } from "@inertiajs/vue3";
import ProductCard from '@/Components/customer/ProductCard.vue'
import Navbar from '@/Components/customer/Navbar.vue'
import Footer from '@/Components/customer/Footer.vue'
defineProps({
    products: Object,
    cartCount: Number,
});
</script>

<template>
        <Navbar :cartCount="cartCount" />

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">All Products</h1>

        <!-- Products Grid -->
        <div
            v-if="products.data.length"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
        >
            <ProductCard
                v-for="product in products.data"
                :key="product.id"
                :product="product"
            />
        </div>

        <div
            v-else
            class="text-center py-10 text-gray-500"
        >
            No products found.
        </div>

        <!-- Pagination -->
        <div
            v-if="products.links.length > 3"
            class="flex justify-center flex-wrap gap-2 mt-10"
        >
            <template
                v-for="(link, index) in products.links"
                :key="index"
            >
                <Link
                    v-if="link.url"
                    :href="link.url"
                    v-html="link.label"
                    class="px-4 py-2 border rounded-md hover:bg-gray-100"
                    :class="{
                        'bg-blue-600 text-white border-blue-600':
                            link.active,
                    }"
                />

                <span
                    v-else
                    v-html="link.label"
                    class="px-4 py-2 border rounded-md text-gray-400 cursor-not-allowed"
                />
            </template>
        </div>
    </div>
        <Footer />
    
</template>

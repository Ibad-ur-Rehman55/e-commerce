<script setup>
import Navbar from '@/Components/customer/Navbar.vue'
import Footer from '@/Components/customer/Footer.vue'
import ProductCard from '@/Components/customer/ProductCard.vue'


const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },

    cartCount: {
        type: Number,
        default: 0,
    },
});


console.log(props.products)


</script>

<template>
    <Navbar :cartCount="cartCount" />

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-24">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-bold mb-4">
                Welcome To My Shop
            </h1>

            <p class="text-lg mb-8">
                Discover amazing products at the best prices.
            </p>

            <button
                class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold">
                Shop Now
            </button>
        </div>
    </section>

    <!-- Products -->
    <section class="py-16">
    <div class="container mx-auto px-6">

        <!-- <pre>{{ products }}</pre> -->

        <h2 class="text-3xl font-bold text-center mb-10">
            Featured Products
        </h2>

        <div
            v-if="products.length"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <ProductCard
                v-for="product in products"
                :key="product.id"
                :product="product"
            />
        </div>

        <div
            v-else
            class="text-center text-gray-500 text-xl">
            No Products Found
        </div>

    </div>
</section>

    <Footer />
</template>

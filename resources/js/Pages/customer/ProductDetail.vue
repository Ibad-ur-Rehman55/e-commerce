<script setup>
import { router } from '@inertiajs/vue3';

import Navbar from '@/Components/customer/Navbar.vue';
import Footer from '@/Components/customer/Footer.vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },

    cartCount: {
        type: Number,
        default: 0,
    },
});


const addToCart = () => {
    router.post(route('customer.cart.store'), {
        product_id: props.product.id,
    });
};

const onImageError = (event) => {
    event.target.src = "https://placehold.co/600x400?text=No+Image";
};
</script>

<template>
    <Navbar :cartCount="cartCount" />
    
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Product Image -->
                <div class="p-6">
                    <img
                        v-if="product.image_url"
                        :src="product.image_url"
                        :alt="product.name"
                        class="w-full h-[500px] object-cover rounded-xl"
                        @error="onImageError"
                    />

                    <div
                        v-else
                        class="w-full h-[500px] bg-gray-100 rounded-xl flex items-center justify-center text-gray-500"
                    >
                        No Image Available
                    </div>
                </div>

                <!-- Product Details -->
                <div class="p-8 flex flex-col justify-center">

                    <span
                        class="inline-block bg-blue-100 text-blue-700 text-sm px-3 py-1 rounded-full w-fit"
                    >
                        {{ product.category?.name }}
                    </span>

                    <h1 class="text-4xl font-bold text-gray-800 mt-4">
                        {{ product.name }}
                    </h1>

                    <p class="text-gray-600 mt-6 leading-8">
                        {{ product.description }}
                    </p>

                    <div class="mt-8 space-y-3">

                        <div class="flex justify-between border-b pb-3">
                            <span class="font-semibold">Price</span>
                            <span class="text-2xl font-bold text-green-600">
                                Rs. {{ product.price }}
                            </span>
                        </div>

                        <div class="flex justify-between border-b pb-3">
                            <span class="font-semibold">Stock</span>

                            <span
                                :class="product.stock > 0
                                    ? 'text-green-600'
                                    : 'text-red-600'"
                            >
                                {{ product.stock > 0
                                    ? product.stock + ' Available'
                                    : 'Out of Stock' }}
                            </span>
                        </div>

                    </div>

                    <!-- Button -->
                    <button
class="bg-blue-600 text-white px-6 py-3 rounded"
@click="addToCart"
>
Add to Cart
</button>

                </div>

            </div>
        </div>
    </div>
    <Footer />

</template>

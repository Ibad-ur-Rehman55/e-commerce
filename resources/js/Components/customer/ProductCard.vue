<script setup>
import { router } from "@inertiajs/vue3";

defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const onImageError = (event) => {
    console.error("Image failed to load:", event.target.src);
};

const goToProduct = (id) => {
    router.visit(route("customer.products.show", id));
};
</script>

<template>
    <div
        class="border rounded-lg p-4 shadow cursor-pointer hover:shadow-lg transition"
        @click="goToProduct(product.id)"
    >
        <img
            v-if="product.image_url"
            :src="product.image_url"
            :alt="product.name"
            class="w-full h-48 object-cover rounded-lg mb-4"
            @error="onImageError"
        />

        <div
            v-else
            class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center"
        >
            No Image Available
        </div>

        <h2 class="text-xl font-bold">{{ product.name }}</h2>
        <p class="text-gray-600">{{ product.description }}</p>
        <p class="text-green-600 font-semibold">Rs. {{ product.price }}</p>
        <p>Stock: {{ product.stock }}</p>
    </div>
</template>

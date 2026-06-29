<script setup>
import { router } from '@inertiajs/vue3';

defineProps({
    carts: Array,
    total: Number,
});

// Increase quantity
const increase = (id) => {
    router.patch(route('cart.update', id), {
        type: 'increase',
    }, {
        preserveScroll: true,
    });
};

// Decrease quantity
const decrease = (id) => {
    router.patch(route('cart.update', id), {
        type: 'decrease',
    }, {
        preserveScroll: true,
    });
};

// Remove item
const remove = (id) => {
    router.delete(route('cart.destroy', id), {
        preserveScroll: true,
    });
};

// Checkout (Stripe)
const checkout = () => {
    router.post(route('checkout'), {}, {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="max-w-6xl mx-auto py-10">

        <!-- Title -->
        <h1 class="text-3xl font-bold mb-8">
            My Cart
        </h1>

        <!-- Empty Cart -->
        <div v-if="carts.length === 0" class="text-center text-gray-500">
            Your cart is empty
        </div>

        <!-- Cart Items -->
        <div
            v-for="cart in carts"
            :key="cart.id"
            class="flex items-center justify-between border rounded-lg p-4 mb-4 shadow"
        >
            <div class="flex items-center gap-4">

                <!-- Product Image -->
                <img
                    :src="cart.product.image_url"
                    class="w-24 h-24 object-cover rounded"
                >

                <!-- Product Info -->
                <div>
                    <h2 class="font-bold text-xl">
                        {{ cart.product.name }}
                    </h2>

                    <p class="text-gray-600">
                        Rs. {{ cart.product.price }}
                    </p>

                    <!-- Quantity -->
                    <div class="flex items-center gap-3 mt-2">

                        <button
                            @click="decrease(cart.id)"
                            class="bg-red-500 text-white px-3 py-1 rounded"
                        >
                            -
                        </button>

                        <span class="font-bold">
                            {{ cart.quantity }}
                        </span>

                        <button
                            @click="increase(cart.id)"
                            class="bg-green-500 text-white px-3 py-1 rounded"
                        >
                            +
                        </button>

                    </div>
                </div>

            </div>

            <!-- Subtotal + Delete -->
            <div class="text-right">

                <div class="text-xl font-bold text-green-600 mb-3">
                    Rs. {{ cart.subtotal }}
                </div>

                <button
                    @click="remove(cart.id)"
                    class="bg-red-600 text-white px-4 py-2 rounded"
                >
                    Delete
                </button>

            </div>

        </div>

        <!-- Total + Checkout -->
        <div class="text-right mt-8 border-t pt-6">

            <h2 class="text-2xl font-bold">
                Total: Rs. {{ total }}
            </h2>

            <button
    v-if="carts.length > 0"
    @click="checkout"
    class="mt-4 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700"
>
    Checkout
</button>

        </div>

    </div>
</template>

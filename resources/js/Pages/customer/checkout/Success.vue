<template>
    <div class="max-w-3xl mx-auto text-center py-20">

        <h1 class="text-3xl font-bold text-green-600">
            Payment Successful 🎉
        </h1>

        <p class="mt-4 text-gray-600">
            Your order has been placed successfully.
        </p>

        <div class="mt-6">
            <p class="text-lg">
                Order ID: {{ order.id }}
            </p>

            <p class="text-lg">
                Total: Rs {{ order.total }}
            </p>
        </div>

        <a href="/customer/cart"
           class="mt-8 inline-block bg-blue-600 text-white px-6 py-2 rounded">
            Go Back to Shop
        </a>

    </div>
</template>

<script setup>
defineProps({
    order: Object
});
</script>

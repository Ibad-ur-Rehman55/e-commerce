<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: Object,
    categories: Array,
})

const form = useForm({
    category_id: props.product.category_id,
    name: props.product.name,
    description: props.product.description,
    price: props.product.price,
    stock: props.product.stock,
    status: props.product.status,
    image: null,
})

const submit = () => {
    form.post(`/admin/products/${props.product.id}?_method=PUT`)
}
</script>

<template>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">
            Edit Product
        </h1>

        <form @submit.prevent="submit">

            <!-- Name -->
            <div class="mb-3">
                <label>Name</label>

                <input
                    v-model="form.name"
                    class="border p-2 w-full"
                />

                <div class="text-red-500">
                    {{ form.errors.name }}
                </div>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label>Description</label>

                <textarea
                    v-model="form.description"
                    class="border p-2 w-full"
                ></textarea>

                <div class="text-red-500">
                    {{ form.errors.description }}
                </div>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label>Price</label>

                <input
                    type="number"
                    v-model="form.price"
                    class="border p-2 w-full"
                />

                <div class="text-red-500">
                    {{ form.errors.price }}
                </div>
            </div>

            <!-- Stock -->
            <div class="mb-3">
                <label>Stock</label>

                <input
                    type="number"
                    v-model="form.stock"
                    class="border p-2 w-full"
                />

                <div class="text-red-500">
                    {{ form.errors.stock }}
                </div>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label>Category</label>

                <select
                    v-model="form.category_id"
                    class="border p-2 w-full"
                >
                    <option value="">
                        Select Category
                    </option>

                    <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.id"
                    >
                        {{ cat.name }}
                    </option>
                </select>

                <div class="text-red-500">
                    {{ form.errors.category_id }}
                </div>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label>
                    <input
                        type="checkbox"
                        v-model="form.status"
                    />
                    Active
                </label>
            </div>

            <!-- Image Upload -->
            <div class="mb-3">
                <label>Image</label>

                <input
                    type="file"
                    @change="form.image = $event.target.files[0]"
                />

                <div class="text-red-500">
                    {{ form.errors.image }}
                </div>
            </div>

            <!-- Existing Image -->
            <div
                class="mb-3"
                v-if="product.image_url"
            >
                <img
                    :src="product.image_url"
                    alt="Product Image"
                    class="w-20 h-20 object-cover rounded"
                />
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded"
                :disabled="form.processing"
            >
                Update Product
            </button>

        </form>
    </div>
</template>

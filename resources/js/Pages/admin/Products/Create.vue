<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({
    categories: Array,
})

const form = useForm({
    category_id: '',
    name: '',
    description: '',
    price: '',
    stock: '',
    status: true,
    image: null,
})

const submit = () => {
    form.post('/admin/products')
}
</script>

<template>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Create Product</h1>

        <form @submit.prevent="submit">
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

            <div class="mb-3">
                <label>Price</label>
                <input
                    type="number"
                    step="0.01"
                    v-model="form.price"
                    class="border p-2 w-full"
                />
                <div class="text-red-500">
                    {{ form.errors.price }}
                </div>
            </div>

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

            <div class="mb-3">
                <label>Category</label>
                <select
                    v-model="form.category_id"
                    class="border p-2 w-full"
                >
                    <option value="">Select Category</option>

                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>

                <div class="text-red-500">
                    {{ form.errors.category_id }}
                </div>
            </div>

            <div class="mb-3">
                <label>
                    <input
                        type="checkbox"
                        v-model="form.status"
                    />
                    Active
                </label>
            </div>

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

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded"
                :disabled="form.processing"
            >
                Save Product
            </button>
        </form>
    </div>
</template>

<template>
    <div class="min-h-screen flex bg-gray-100">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-4">
            <h2 class="text-xl font-bold mb-6">Admin Panel</h2>

            <nav class="space-y-3">

                <Link href="/admin/dashboard" class="block hover:bg-gray-700 p-2 rounded">
                    Dashboard
                </Link>

                <Link href="/admin/categories" class="block hover:bg-gray-700 p-2 rounded">
                    Categories
                </Link>

                <Link href="/admin/products" class="block hover:bg-gray-700 p-2 rounded">
                    Products
                </Link>

                <Link href="/admin/user" class="block hover:bg-gray-700 p-2 rounded">
    Users
</Link>

<Link href="/admin/contacts" class="block hover:bg-gray-700 p-2 rounded">
    Contacts
</Link>

<Link
        href="/admin/orders"
        class="block hover:bg-gray-700 p-2 rounded"
    >
        Orders
    </Link>

                <Link href="/profile" class="block hover:bg-gray-700 p-2 rounded">
                    Profile
                </Link>

            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

            <div class="grid grid-cols-3 gap-4">

                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-gray-500">Total Categories</h3>
                    <p class="text-2xl font-bold">0</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-gray-500">Total Products</h3>
                    <p class="text-2xl font-bold">0</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-gray-500">Total Orders</h3>
                    <p class="text-2xl font-bold">0</p>
                </div>

            </div>
        </main>

    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

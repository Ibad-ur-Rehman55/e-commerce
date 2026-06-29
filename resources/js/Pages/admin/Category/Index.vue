<script setup>
import { Link, router } from '@inertiajs/vue3'

defineProps({
  categories: Array
})

const deleteCategory = (id) => {
  if (confirm('Are you sure you want to delete this category?')) {
    router.delete(`/admin/categories/${id}`)
  }
}
</script>

<template>
  <div>
    <h1>Categories</h1>

    <Link href="/admin/categories/create">
      <button>Create Category</button>
    </Link>

    <table border="1" cellpadding="10" cellspacing="0" v-if="categories && categories.length">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Slug</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="category in categories" :key="category.id">
          <td>{{ category.id }}</td>
          <td>{{ category.name }}</td>
          <td>{{ category.slug }}</td>

          <td>
            <Link :href="`/admin/categories/${category.id}/edit`">
              Edit
            </Link>

            <button @click="deleteCategory(category.id)">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <p v-else>No categories found</p>
  </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
  name: ''
})

const submit = () => {
  form.post('/categories')
}
</script>

<template>
  <div>
    <h1>Create Category</h1>

    <form @submit.prevent="submit">
      <input v-model="form.name" placeholder="Name" />

      <div v-if="form.errors.name" style="color:red">
        {{ form.errors.name }}
      </div>

      <button type="submit">Save</button>

      <Link href="/categories">Back</Link>
    </form>
  </div>
</template>

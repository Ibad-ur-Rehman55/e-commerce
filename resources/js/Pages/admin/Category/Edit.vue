<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
  category: Object
})

const form = useForm({
  name: props.category.name
})

const submit = () => {
  form.put(`/categories/${props.category.id}`)
}
</script>

<template>
  <div>
    <h1>Edit Category</h1>

    <form @submit.prevent="submit">
      <div>
        <label>Name</label>
        <input v-model="form.name" type="text" />

        <div v-if="form.errors.name" style="color:red">
          {{ form.errors.name }}
        </div>
      </div>

      <br />

      <button type="submit" :disabled="form.processing">
        Update
      </button>

      <Link href="/categories">Back</Link>
    </form>
  </div>
</template>

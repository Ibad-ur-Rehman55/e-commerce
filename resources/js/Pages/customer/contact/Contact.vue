```vue
<script setup>
import { useForm, usePage } from '@inertiajs/vue3'

const page = usePage()

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
})

const submit = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
        },
    })
}
</script>

<template>
    <div class="min-h-screen bg-gray-100 py-12">
        <div class="max-w-6xl mx-auto px-4">

            <div class="grid md:grid-cols-2 gap-8">

                <!-- Left Side -->
                <div
                    class="bg-gradient-to-br from-indigo-600 to-blue-700 text-white rounded-2xl p-10 shadow-xl"
                >
                    <h1 class="text-4xl font-bold mb-4">
                        Contact Us
                    </h1>

                    <p class="text-lg text-indigo-100 mb-8">
                        We'd love to hear from you. Send us your questions,
                        feedback, or project requirements and our team will
                        respond as soon as possible.
                    </p>

                    <div class="space-y-6">

                        <div>
                            <h3 class="font-semibold text-xl">
                                📧 Email
                            </h3>
                            <p class="text-indigo-100">
                                support@example.com
                            </p>
                        </div>

                        <div>
                            <h3 class="font-semibold text-xl">
                                📞 Phone
                            </h3>
                            <p class="text-indigo-100">
                                +92 300 1234567
                            </p>
                        </div>

                        <div>
                            <h3 class="font-semibold text-xl">
                                📍 Address
                            </h3>
                            <p class="text-indigo-100">
                                Karachi, Pakistan
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Right Side -->
                <div class="bg-white rounded-2xl shadow-xl p-8">

                    <h2 class="text-3xl font-bold text-gray-800 mb-6">
                        Send Message
                    </h2>

                    <!-- Flash Success -->
                    <div
                        v-if="page.props.flash?.success"
                        class="mb-4 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg"
                    >
                        {{ page.props.flash.success }}
                    </div>

                    <!-- Custom Error -->
                    <div
                        v-if="page.props.errors?.contact"
                        class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg"
                    >
                        {{ page.props.errors.contact }}
                    </div>

                    <form @submit.prevent="submit" class="space-y-5">

                        <div>
                            <label class="block mb-2 font-medium text-gray-700">
                                Full Name
                            </label>

                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="Enter your name"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            >

                            <p
                                v-if="form.errors.name"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium text-gray-700">
                                Email Address
                            </label>

                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="Enter your email"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            >

                            <p
                                v-if="form.errors.email"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium text-gray-700">
                                Subject
                            </label>

                            <input
                                v-model="form.subject"
                                type="text"
                                placeholder="Enter subject"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            >

                            <p
                                v-if="form.errors.subject"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.subject }}
                            </p>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium text-gray-700">
                                Message
                            </label>

                            <textarea
                                v-model="form.message"
                                rows="5"
                                placeholder="Write your message..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            ></textarea>

                            <p
                                v-if="form.errors.message"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.message }}
                            </p>
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold transition duration-300"
                        >
                            {{
                                form.processing
                                    ? 'Sending Message...'
                                    : 'Send Message'
                            }}
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</template>
```

<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({ email: '', password: '' })
</script>

<template>
    <form class="mx-auto mt-16 max-w-sm rounded-lg bg-white p-6 shadow" @submit.prevent="form.post('/login')">
        <h1 class="mb-4 text-2xl font-bold">Login</h1>
        <label>Email<input v-model="form.email" type="email" class="field" required></label>
        <label>Password<input v-model="form.password" type="password" class="field" required></label>
        <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
        <button class="btn" :disabled="form.processing">Login</button>
        <Link href="/register" class="mt-3 block text-center text-sm text-green-900">Create an account</Link>
    </form>
</template>

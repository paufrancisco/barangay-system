<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const fields = [
    ['name', 'Full name', 'text'],
    ['email', 'Email', 'email'],
    ['contact_number', 'Contact number', 'tel'],
    ['address', 'Address', 'text'],
    ['password', 'Password', 'password'],
    ['password_confirmation', 'Confirm password', 'password']
]
const form = useForm(Object.fromEntries(fields.map(([key]) => [key, ''])))
</script>

<template>
    <form class="mx-auto my-10 max-w-sm rounded-lg bg-white p-6 shadow" @submit.prevent="form.post('/register')">
        <h1 class="mb-4 text-2xl font-bold">Register</h1>
        <label v-for="[key, label, type] in fields" :key="key" class="block">
            {{ label }}<input v-model="form[key]" :type="type" class="field" required>
        </label>
        <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
        <button class="btn" :disabled="form.processing">Register</button>
        <Link href="/login" class="mt-3 block text-center text-sm text-green-900">I already have an account</Link>
    </form>
</template>

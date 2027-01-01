<script setup>
import { router, useForm } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ staff: Array })

const form = useForm({ name: '', email: '', password: '' })
const save = () => form.post('/staff', { onSuccess: () => form.reset() })
const remove = person => confirm(`Remove ${person.name}?`) && router.delete(`/staff/${person.id}`)
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Staff Accounts</h1>
        <form class="max-w-sm rounded-lg bg-white p-5 shadow" @submit.prevent="save">
            <input v-model="form.name" class="field" placeholder="Full name" required>
            <input v-model="form.email" type="email" class="field" placeholder="Email" required>
            <input v-model="form.password" type="password" class="field" placeholder="Password (min. 8)" autocomplete="new-password" required>
            <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
            <button class="btn" :disabled="form.processing">Add Staff</button>
        </form>
        <div v-for="person in staff" :key="person.id" class="mt-3 flex justify-between rounded-lg bg-white p-4 shadow">
            <span>{{ person.name }} · {{ person.email }}</span>
            <button class="text-red-700" @click="remove(person)">Remove</button>
        </div>
    </AppLayout>
</template>

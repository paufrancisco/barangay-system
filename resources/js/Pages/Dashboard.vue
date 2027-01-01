<script setup>
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '../Layouts/AppLayout.vue'

const user = computed(() => usePage().props.user)
const form = useForm({ valid_id: null })
</script>

<template>
    <AppLayout>
        <h1 class="text-2xl font-bold">Welcome, {{ user?.name }}</h1>
        <template v-if="user?.role === 'resident' && !user.verified_at">
            <p class="mt-3 rounded bg-yellow-50 p-3 text-yellow-800">
                {{ user.id_uploaded ? 'Your ID is waiting for review.' : 'Upload a valid ID to verify your account.' }}
            </p>
            <form class="mt-4 max-w-sm rounded-lg bg-white p-5 shadow" @submit.prevent="form.post('/verification')">
                <input type="file" class="field" accept=".jpg,.jpeg,.png,.pdf" required @change="form.valid_id = $event.target.files[0]">
                <p class="mb-3 text-xs text-slate-500">JPG, PNG or PDF, up to 2 MB.</p>
                <p v-if="form.errors.valid_id" class="mb-3 text-sm text-red-600">{{ form.errors.valid_id }}</p>
                <button class="btn" :disabled="form.processing">Upload ID</button>
            </form>
        </template>
        <p v-else-if="user?.role === 'resident'" class="mt-3 rounded bg-green-50 p-3 text-green-800">Your account is verified.</p>
    </AppLayout>
</template>

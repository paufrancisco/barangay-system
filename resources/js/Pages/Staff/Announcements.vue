<script setup>
import { router, useForm } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ announcements: Array })

const form = useForm({ title: '', body: '' })
const remove = item => confirm(`Delete "${item.title}"?`) && router.delete(`/announcements/${item.id}`)
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Announcements</h1>
        <form class="max-w-md rounded-lg bg-white p-5 shadow" @submit.prevent="form.post('/announcements', { onSuccess: () => form.reset() })">
            <input v-model="form.title" class="field" placeholder="Title" required>
            <textarea v-model="form.body" class="field" rows="4" placeholder="Message" required></textarea>
            <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
            <button class="btn" :disabled="form.processing">Post</button>
        </form>
        <div v-for="item in announcements" :key="item.id" class="mt-3 rounded-lg bg-white p-4 shadow">
            <p class="font-semibold">{{ item.title }}</p>
            <p class="whitespace-pre-line">{{ item.body }}</p>
            <button class="text-red-700" @click="remove(item)">Delete</button>
        </div>
    </AppLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ messages: Array })

const date = value => new Date(value).toLocaleString('en-PH', { dateStyle: 'medium', timeStyle: 'short', timeZone: 'Asia/Manila' })
const read = id => router.post(`/messages/${id}/read`, {}, { preserveScroll: true })
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Messages</h1>
        <p v-if="!messages.length" class="text-slate-600">No messages yet.</p>
        <div v-for="item in messages" :key="item.id" class="mt-3 rounded-lg bg-white p-4 shadow" :class="item.read_at ? 'opacity-60' : ''">
            <p class="font-semibold">{{ item.name }} · {{ item.contact }}</p>
            <p class="text-xs text-slate-500">{{ date(item.created_at) }}</p>
            <p class="mt-2 whitespace-pre-line">{{ item.message }}</p>
            <button v-if="!item.read_at" class="mt-2 text-green-700" @click="read(item.id)">Mark as read</button>
        </div>
    </AppLayout>
</template>

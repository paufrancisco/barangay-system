<script setup>
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ logs: Array })

const formatDate = value => new Date(value).toLocaleString('en-PH', { timeZone: 'Asia/Manila', dateStyle: 'medium', timeStyle: 'short' })
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Activity Logs</h1>
        <p v-if="!logs.length">No activity yet.</p>
        <div v-for="log in logs" :key="log.id" class="mb-2 rounded-lg bg-white p-3 shadow">
            <p class="font-semibold">{{ log.action }}</p>
            <p class="text-sm text-slate-500">{{ log.user?.name ?? 'Deleted account' }} · {{ formatDate(log.created_at) }}</p>
        </div>
    </AppLayout>
</template>

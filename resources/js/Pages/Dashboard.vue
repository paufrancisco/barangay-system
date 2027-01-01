<script setup>
import { computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const menus = {
    resident: ['Request Clearance', 'File Blotter', 'My Requests'],
    staff: ['Verify Residents', 'Clearance Requests', 'Blotter Cases', 'GCash QR', 'Announcements'],
    admin: ['Staff Accounts', 'Fees', 'Reports', 'Audit Log']
}
const user = computed(() => usePage().props.user)
</script>

<template>
    <div v-if="user" class="mx-auto max-w-5xl px-4 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">{{ user.name }} ({{ user.role }})</h1>
            <button class="text-red-700" @click="router.post('/logout')">Logout</button>
        </div>
        <p v-if="user.role === 'resident' && !user.verified_at" class="mt-3 rounded bg-yellow-50 p-3 text-yellow-800">
            Your account is not verified yet.
        </p>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            <div v-for="menu in menus[user.role]" :key="menu" class="rounded-lg bg-white p-5 shadow">{{ menu }}</div>
        </div>
    </div>
</template>

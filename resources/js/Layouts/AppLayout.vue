<script setup>
import { computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'

const menus = {
    resident: [['My Documents', '/requests'], ['File Blotter', '/blotter']],
    staff: [['Verify Residents', '/residents'], ['Document Requests', '/documents'], ['Blotter Cases', '/blotter-cases'], ['GCash QR', '/gcash'], ['Announcements', '/announcements'], ['Messages', '/messages']],
    admin: [['Staff Accounts', '/staff'], ['Fees', '/fees'], ['Reports', '/reports'], ['Activity Logs', '/logs']]
}
const user = computed(() => usePage().props.user)
</script>

<template>
    <div v-if="user" class="min-h-screen md:flex">
        <aside class="bg-green-900 p-4 text-green-50 md:w-60">
            <p class="text-lg font-extrabold">SALITRAN IV</p>
            <p class="mb-4 text-sm text-green-200">{{ user.name }} · {{ user.role }}</p>
            <Link href="/dashboard" class="block rounded px-3 py-2 hover:bg-green-800">Dashboard</Link>
            <template v-for="[label, url] in menus[user.role]" :key="label">
                <Link v-if="url" :href="url" class="block rounded px-3 py-2 hover:bg-green-800">{{ label }}</Link>
                <span v-else class="block px-3 py-2 text-green-400">{{ label }} (soon)</span>
            </template>
            <button class="mt-4 px-3 py-2 text-red-200" @click="router.post('/logout')">Logout</button>
        </aside>
        <main class="flex-1 p-6"><slot /></main>
    </div>
</template>

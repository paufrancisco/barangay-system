<script setup>
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ documents: [Object, Array], blotters: [Object, Array], collected: Number })
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Reports</h1>
        <div class="mb-4 max-w-md rounded-lg bg-white p-4 shadow">
            <p class="text-sm text-slate-500">Collected fees</p>
            <p class="text-2xl font-bold text-green-700">₱{{ collected.toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</p>
        </div>
        <div v-for="[title, rows] in [['Document requests', documents], ['Blotter cases', blotters]]" :key="title" class="mb-4 max-w-md rounded-lg bg-white p-4 shadow">
            <h2 class="mb-2 font-semibold">{{ title }}</h2>
            <p v-if="!Object.keys(rows).length" class="text-sm text-slate-500">No records yet.</p>
            <p v-for="(total, status) in rows" :key="status" class="flex justify-between">
                <span>{{ status }}</span>
                <span>{{ total }}</span>
            </p>
        </div>
    </AppLayout>
</template>

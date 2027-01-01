<script setup>
import { reactive } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ blotters: Array })

const page = usePage()
const next = {
    'Submitted': ['Under Review', 'Dismissed'],
    'Under Review': ['Scheduled for Hearing', 'Dismissed'],
    'Scheduled for Hearing': ['Scheduled for Hearing', 'Settled', 'Escalated', 'Dismissed']
}
const dates = reactive({})

const move = (item, status) => {
    const data = { status }
    if (status === 'Scheduled for Hearing') {
        data.hearing_at = dates[item.id]
    } else if (status !== 'Under Review') {
        data.remarks = prompt('Remarks')
        if (data.remarks === null) return
    }
    router.post(`/blotter-cases/${item.id}`, data, { preserveScroll: true })
}
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Blotter Cases</h1>
        <p v-for="error in page.props.errors" :key="error" class="mb-2 text-sm text-red-600">{{ error }}</p>
        <p v-if="!blotters.length">No cases yet.</p>
        <div v-for="item in blotters" :key="item.id" class="mb-3 rounded-lg bg-white p-4 shadow">
            <p class="font-semibold">{{ item.reference }} · <span class="text-green-700">{{ item.status }}</span></p>
            <p class="text-sm text-slate-500">Complainant: {{ item.user.name }} · {{ item.user.address }} · {{ item.user.contact_number }}</p>
            <p class="text-sm text-slate-500">Respondent: {{ item.respondent }} · {{ item.incident_date }} · {{ item.location }}</p>
            <p class="mt-2 whitespace-pre-line">{{ item.details }}</p>
            <p v-if="item.hearing_at" class="text-sm">Hearing: {{ item.hearing_at }}</p>
            <p v-if="item.remarks" class="text-sm">Remarks: {{ item.remarks }}</p>
            <div v-if="next[item.status]" class="mt-2 flex flex-wrap items-center gap-4">
                <input v-if="next[item.status].includes('Scheduled for Hearing')" v-model="dates[item.id]" type="datetime-local" class="rounded border border-slate-300 px-2 py-1">
                <button v-for="status in next[item.status]" :key="status" class="font-semibold text-green-700" @click="move(item, status)">{{ status }}</button>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ blotters: Array })

const page = usePage()
const form = useForm({ respondent: '', incident_date: '', location: '', details: '' })
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">File Blotter</h1>
        <p class="mb-3 rounded bg-red-50 p-3 text-red-800">For emergencies, call 911 immediately.</p>
        <p v-if="!page.props.user?.verified_at" class="rounded bg-yellow-50 p-3 text-yellow-800">Verify your account to file a report.</p>
        <form v-else class="max-w-md rounded-lg bg-white p-5 shadow" @submit.prevent="form.post('/blotter', { onSuccess: () => form.reset() })">
            <input v-model="form.respondent" class="field" placeholder="Person being complained about" required>
            <label>Date of incident<input v-model="form.incident_date" type="date" class="field" required></label>
            <input v-model="form.location" class="field" placeholder="Place of incident" required>
            <textarea v-model="form.details" class="field" rows="5" placeholder="What happened?" required></textarea>
            <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
            <button class="btn" :disabled="form.processing">Submit Report</button>
        </form>
        <div v-for="item in blotters" :key="item.id" class="mt-3 rounded-lg bg-white p-4 shadow">
            <p class="font-semibold">{{ item.reference }} · <span class="text-green-700">{{ item.status }}</span></p>
            <p class="text-sm text-slate-500">{{ item.respondent }} · {{ item.incident_date }} · {{ item.location }}</p>
            <p v-if="item.hearing_at" class="text-sm">Hearing: {{ item.hearing_at }}</p>
            <p v-if="item.remarks" class="text-sm">Remarks: {{ item.remarks }}</p>
        </div>
    </AppLayout>
</template>

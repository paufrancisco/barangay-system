<script setup>
import { reactive } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ requests: Array, types: Array })

const page = usePage()
const form = useForm({ type: '', purpose: '' })
const payments = reactive({})
const payment = id => (payments[id] ??= { gcash_ref: '', receipt: null })
const pay = id => router.post(`/requests/${id}/pay`, payment(id))
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">My Documents</h1>
        <p v-if="!page.props.user?.verified_at" class="rounded bg-yellow-50 p-3 text-yellow-800">Verify your account to request documents.</p>
        <form v-else class="max-w-md rounded-lg bg-white p-5 shadow" @submit.prevent="form.post('/requests', { onSuccess: () => form.reset() })">
            <select v-model="form.type" class="field" required>
                <option value="" disabled>Choose a document</option>
                <option v-for="type in types" :key="type">{{ type }}</option>
            </select>
            <input v-model="form.purpose" class="field" placeholder="Purpose" required>
            <button class="btn" :disabled="form.processing">Submit Request</button>
        </form>
        <p v-for="error in page.props.errors" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>

        <div v-for="item in requests" :key="item.id" class="mt-3 rounded-lg bg-white p-4 shadow">
            <p class="font-semibold">{{ item.type }} · <span class="text-green-700">{{ item.status }}</span></p>
            <p class="text-sm text-slate-500">{{ item.reference }} · {{ item.purpose }}<span v-if="item.fee !== null"> · ₱{{ item.fee }}</span></p>
            <p v-if="item.remarks" class="text-sm text-red-600">{{ item.remarks }}</p>
            <form v-if="item.status === 'For Payment'" class="mt-3 max-w-xs" @submit.prevent="pay(item.id)">
                <img :src="'/gcash/qr'" alt="GCash QR code is not available yet. You may pay in cash at the barangay hall." class="mb-3 w-full">
                <input v-model="payment(item.id).gcash_ref" class="field" placeholder="13-digit GCash reference no." required>
                <input type="file" accept="image/*" class="field" required @change="payment(item.id).receipt = $event.target.files[0]">
                <button class="btn">Send Receipt</button>
            </form>
        </div>
    </AppLayout>
</template>

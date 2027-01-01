<script setup>
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

const props = defineProps({ requests: Array, fees: [Object, Array] })

const page = usePage()
const actions = {
    'Pending': [['set_fee', 'Set fee'], ['reject', 'Reject']],
    'For Payment': [['paid', 'Paid in cash']],
    'Payment Verification': [['paid', 'Confirm payment'], ['bad_receipt', 'Reject receipt']],
    'Processing': [['ready', 'Ready for pickup']],
    'Ready for Pickup': [['release', 'Release']]
}

const act = (item, [action, label]) => {
    const data = {}
    if (action === 'set_fee') {
        data.fee = prompt('Fee in pesos (0 if free)', props.fees[item.type] ?? '')
    } else if (action === 'reject' || action === 'bad_receipt') {
        data.remarks = prompt('Reason')
    } else if (!confirm(`${label}: ${item.reference}?`)) {
        return
    }
    if (!Object.values(data).includes(null)) router.post(`/documents/${item.id}/${action}`, data)
}
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Document Requests</h1>
        <p v-for="error in page.props.errors" :key="error" class="mb-2 text-sm text-red-600">{{ error }}</p>
        <p v-if="!requests.length">No requests yet.</p>
        <div v-for="item in requests" :key="item.id" class="mb-3 rounded-lg bg-white p-4 shadow">
            <p class="font-semibold">{{ item.type }} · <span class="text-green-700">{{ item.status }}</span></p>
            <p class="text-sm text-slate-500">{{ item.reference }} · {{ item.user.name }} · {{ item.user.address }} · {{ item.purpose }}</p>
            <p v-if="item.gcash_ref" class="text-sm">GCash ref: {{ item.gcash_ref }} · <a :href="`/documents/${item.id}/receipt`" target="_blank" class="underline">View receipt</a></p>
            <div class="mt-2 flex gap-4">
                <button v-for="option in actions[item.status]" :key="option[0]" class="font-semibold text-green-700" @click="act(item, option)">{{ option[1] }}</button>
            </div>
        </div>
    </AppLayout>
</template>

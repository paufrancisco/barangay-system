<script setup>
import { router } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

defineProps({ residents: Array })

const act = (resident, action) => confirm(`${action} ${resident.name}?`) && router.post(`/residents/${resident.id}/${action}`)
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Verify Residents</h1>
        <p v-if="!residents.length">No pending residents.</p>
        <div v-for="resident in residents" :key="resident.id" class="mb-3 flex flex-wrap justify-between gap-3 rounded-lg bg-white p-4 shadow">
            <span>{{ resident.name }} · {{ resident.address }} · {{ resident.contact_number }}</span>
            <span class="flex gap-4">
                <a :href="`/residents/${resident.id}/id`" target="_blank" class="underline">View ID</a>
                <button class="text-green-700" @click="act(resident, 'approve')">approve</button>
                <button class="text-red-700" @click="act(resident, 'reject')">reject</button>
            </span>
        </div>
    </AppLayout>
</template>

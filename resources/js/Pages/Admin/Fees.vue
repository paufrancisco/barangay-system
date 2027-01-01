<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

const props = defineProps({ types: Array, fees: [Object, Array] })

const form = useForm({
    fees: Object.fromEntries(props.types.map(type => [type, props.fees[type] ?? '']))
})
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">Document Fees</h1>
        <form class="max-w-md rounded-lg bg-white p-4 shadow" @submit.prevent="form.post('/fees', { preserveScroll: true })">
            <label v-for="type in types" :key="type" class="mb-3 flex items-center justify-between gap-4">
                <span>{{ type }}</span>
                <input v-model="form.fees[type]" type="number" min="0" max="100000" step="0.01" class="w-32 rounded border-slate-300">
            </label>
            <p v-for="error in form.errors" :key="error" class="mb-2 text-sm text-red-600">{{ error }}</p>
            <button :disabled="form.processing" class="rounded bg-green-600 px-4 py-2 font-semibold text-white">Save fees</button>
            <span v-if="form.recentlySuccessful" class="ml-3 text-sm text-green-700">Saved</span>
        </form>
    </AppLayout>
</template>

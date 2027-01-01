<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

const form = useForm({ qr: null })
const version = ref(Date.now())
const save = () => form.post('/gcash', { onSuccess: () => (version.value = Date.now()) })
</script>

<template>
    <AppLayout>
        <h1 class="mb-4 text-2xl font-bold">GCash QR</h1>
        <form class="max-w-sm rounded-lg bg-white p-5 shadow" @submit.prevent="save">
            <img :src="`/gcash/qr?v=${version}`" alt="No QR code uploaded yet." class="mb-3 w-full">
            <input type="file" accept="image/*" class="field" required @change="form.qr = $event.target.files[0]">
            <p v-if="form.errors.qr" class="mb-3 text-sm text-red-600">{{ form.errors.qr }}</p>
            <button class="btn" :disabled="form.processing">Upload QR</button>
        </form>
    </AppLayout>
</template>

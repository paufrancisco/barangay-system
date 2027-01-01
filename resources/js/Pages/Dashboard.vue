<script setup>
import { usePage } from '@inertiajs/vue3'
import AppLayout from '../Layouts/AppLayout.vue'

const page = usePage()
</script>

<template>
    <AppLayout>
        <h1 class="text-2xl font-bold">Welcome, {{ page.props.user?.name }}</h1>
        <p v-if="page.props.user?.role === 'resident' && !page.props.user?.verified_at" class="mt-3 rounded bg-yellow-50 p-3 text-yellow-800">
            Your account is not verified yet.
        </p>
    </AppLayout>
</template>

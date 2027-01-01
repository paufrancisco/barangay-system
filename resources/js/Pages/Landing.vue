<script setup>
import { Link } from '@inertiajs/vue3'

const services = [
    { title: 'Barangay Clearance', text: 'Request online and track your status.' },
    { title: 'Online Blotter', text: 'File a complaint and follow its progress.' },
    { title: 'GCash Payment', text: 'Pay using the QR code and upload your receipt.' }
]
</script>

<template>
    <header class="bg-blue-900 text-white">
        <div class="mx-auto max-w-5xl px-4 py-16 text-center">
            <h1 class="text-4xl font-bold">Barangay Online Services</h1>
            <p class="mt-3 text-blue-100">Clearances, blotter reports and announcements in one place.</p>
            <div class="mt-6 flex justify-center gap-3"><Link href="/login" class="rounded bg-white px-5 py-2 font-semibold text-blue-900">Login</Link><Link href="/register" class="rounded border border-white px-5 py-2 font-semibold">Register</Link></div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-10">
        <section class="grid gap-4 md:grid-cols-3">
            <div v-for="service in services" :key="service.title" class="rounded-lg bg-white p-5 shadow">
                <h2 class="font-semibold">{{ service.title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ service.text }}</p>
            </div>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">Announcements</h2>
            <p class="mt-2 text-slate-600">No announcements yet.</p>
        </section>

        <section class="mt-10 rounded-lg bg-red-50 p-5 text-red-800">
            <h2 class="font-semibold">Emergency</h2>
            <p class="mt-1">Call 911 immediately.</p>
        </section>
    </main>
</template>

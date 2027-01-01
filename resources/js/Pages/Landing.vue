<script setup>
import { Link } from '@inertiajs/vue3'

const documents = [
    ['Barangay Clearance', 'For employment, bank, loan and other requirements.'],
    ['Certificate of Residency', 'Proof that you live in Salitran IV.'],
    ['Certificate of Indigency', 'For medical, burial, educational and financial assistance.'],
    ['Business Clearance', 'For new and renewing businesses.']
]
const steps = ['Register', 'Get verified', 'Request and pay', 'Claim your document']
</script>

<template>
    <nav class="sticky top-0 bg-white shadow">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <span class="font-bold text-blue-900">Barangay Salitran IV</span>
            <div class="flex items-center gap-4 text-sm">
                <a href="#documents">Documents</a>
                <a href="#blotter">Blotter</a>
                <a href="#announcements">Announcements</a>
                <Link href="/login" class="rounded bg-blue-900 px-4 py-2 font-semibold text-white">Login</Link>
            </div>
        </div>
    </nav>

    <header class="bg-blue-900 text-center text-white">
        <div class="mx-auto max-w-5xl px-4 py-20">
            <p class="text-blue-200">City of Dasmariñas, Cavite</p>
            <h1 class="mt-2 text-4xl font-bold">Barangay Salitran IV Online Services</h1>
            <p class="mt-3 text-blue-100">Request documents and file reports online.</p>
            <Link href="/register" class="mt-6 inline-block rounded bg-white px-6 py-3 font-semibold text-blue-900">Create an account</Link>
        </div>
    </header>

    <main class="mx-auto max-w-5xl space-y-12 px-4 py-10">
        <section class="grid gap-3 text-center md:grid-cols-4">
            <div v-for="(step, index) in steps" :key="step" class="rounded-lg bg-blue-50 p-4">
                <p class="text-2xl font-bold text-blue-900">{{ index + 1 }}</p>
                <p>{{ step }}</p>
            </div>
        </section>

        <section id="documents" class="scroll-mt-20">
            <h2 class="text-2xl font-bold">Documents</h2>
            <p class="text-slate-600">Track each request from pending to release. Pay through GCash or in cash.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div v-for="[title, text] in documents" :key="title" class="rounded-lg bg-white p-5 shadow">
                    <h3 class="font-semibold">{{ title }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ text }}</p>
                </div>
            </div>
        </section>

        <section id="blotter" class="scroll-mt-20">
            <h2 class="text-2xl font-bold">Peace and Order</h2>
            <p class="mt-1 text-slate-600">File a blotter report online and follow it through hearing and settlement.</p>
        </section>

        <section id="announcements" class="scroll-mt-20">
            <h2 class="text-2xl font-bold">Announcements</h2>
            <p class="mt-1 text-slate-600">No announcements yet.</p>
        </section>

        <section class="rounded-lg bg-red-50 p-5 text-red-800">
            <h2 class="font-semibold">Emergency</h2>
            <p>Call 911 immediately.</p>
        </section>
    </main>

    <footer class="bg-slate-900 py-6 text-center text-sm text-slate-300">
        Barangay Salitran IV, City of Dasmariñas, Cavite. Personal data is handled under the Data Privacy Act of 2012.
    </footer>
</template>

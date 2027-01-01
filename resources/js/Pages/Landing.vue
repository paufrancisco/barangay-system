<script setup>
import { Link } from '@inertiajs/vue3'

const nav = [['Home', 'home'], ['Services', 'services'], ['How It Works', 'how'], ['FAQ', 'faq'], ['Contact Us', 'contact']]
const cards = [['📄 Barangay Clearance', 'Ready for pickup'], ['🔔 New request', 'Certificate of Indigency'], ['📢 Announcement', 'Community clean-up'], ['🛡️ Blotter case', 'Settled']]
const services = [
    ['Barangay Clearance', 'Employment, residency, loans, bank and utility requirements.'],
    ['Certificate of Indigency', 'Medical, burial, educational and financial assistance.'],
    ['Business Clearance', 'New, renewal or temporary business clearance.'],
    ['Liquor Permit', 'For stores and establishments selling liquor.'],
    ['Signboard Permit', 'For business signs and their wording.'],
    ['Pet Registration', 'Register your pet and its rabies vaccination.'],
    ['Blotter and Complaints', 'Record an incident for mediation and settlement.'],
    ['Events and Programs', 'Medical missions, clean-ups, sports and assemblies.']
]
const steps = [['Register', 'Create your resident profile.'], ['Get verified', 'Staff check your ID.'], ['Request', 'Choose a document and pay.'], ['Track and claim', 'Claim it at the barangay hall.']]
const statuses = [['Pending', 'Waiting for review'], ['For Payment', 'Pay via GCash or cash'], ['Processing', 'Being prepared'], ['Ready for Pickup', 'Signed and waiting'], ['Released', 'Claimed']]
const faqs = [
    ['What do I bring when I claim a document?', 'A valid ID and your reference number.'],
    ['I do not have a smartphone. Can I still be served?', 'Yes. Visit the barangay hall.'],
    ['How do I pay?', 'Scan the GCash QR code and upload your receipt, or pay in cash on pickup.']
]
</script>

<template>
    <div id="home" class="bg-linear-to-br from-blue-950 via-blue-900 to-blue-700 text-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5">
            <span class="text-xl font-extrabold">SALITRAN IV</span>
            <div class="flex flex-wrap gap-6 text-sm font-semibold">
                <a v-for="[label, id] in nav" :key="id" :href="`#${id}`" class="hover:text-yellow-300">{{ label }}</a>
            </div>
            <Link href="/login" class="rounded-full bg-linear-to-r from-blue-950 to-red-600 px-6 py-3 text-sm font-bold">LOGIN</Link>
        </nav>

        <header class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-20 md:grid-cols-2">
            <div>
                <h1 class="text-5xl font-extrabold leading-tight">Serving Salitran IV Through <span class="text-yellow-400">Digital Governance</span></h1>
                <p class="mt-5 text-lg text-blue-100">Request documents, file reports and follow their status online. City of Dasmariñas, Cavite.</p>
                <div class="mt-8 flex gap-4">
                    <Link href="/register" class="rounded-full bg-linear-to-r from-blue-950 to-red-600 px-7 py-3 font-bold">GET STARTED →</Link>
                    <a href="#services" class="rounded-full border-2 border-white/70 px-7 py-3 font-bold">Explore Services</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div v-for="([title, text], index) in cards" :key="title" class="rounded-2xl bg-white/95 p-4 text-slate-800 shadow-xl" :class="index % 2 ? 'translate-y-6' : ''">
                    <p class="font-bold">{{ title }}</p>
                    <p class="text-sm text-slate-500">{{ text }}</p>
                </div>
            </div>
        </header>
        <svg viewBox="0 0 1440 80" class="block w-full fill-slate-50"><path d="M0 40C360 100 1080-20 1440 40V80H0Z" /></svg>
    </div>

    <main class="mx-auto max-w-6xl space-y-16 px-4 py-12">
        <section id="services">
            <h2 class="text-3xl font-extrabold text-blue-950">What you can request</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="[title, text] in services" :key="title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold">{{ title }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ text }}</p>
                </div>
            </div>
        </section>

        <section id="how">
            <h2 class="text-3xl font-extrabold text-blue-950">Four steps to your document</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-4">
                <div v-for="([title, text], index) in steps" :key="title" class="rounded-2xl bg-blue-50 p-5">
                    <p class="text-3xl font-extrabold text-blue-900">{{ index + 1 }}</p>
                    <h3 class="font-bold">{{ title }}</h3>
                    <p class="text-sm text-slate-600">{{ text }}</p>
                </div>
            </div>
            <div class="mt-6 grid gap-3 md:grid-cols-5">
                <div v-for="[title, text] in statuses" :key="title" class="rounded-xl bg-white p-3 shadow-sm">
                    <p class="font-semibold text-blue-900">{{ title }}</p>
                    <p class="text-xs text-slate-500">{{ text }}</p>
                </div>
            </div>
        </section>

        <section id="faq">
            <h2 class="text-3xl font-extrabold text-blue-950">Good to know</h2>
            <details v-for="[question, answer] in faqs" :key="question" class="mt-3 rounded-xl bg-white p-4 shadow-sm">
                <summary class="cursor-pointer font-semibold">{{ question }}</summary>
                <p class="mt-2 text-slate-600">{{ answer }}</p>
            </details>
        </section>

        <section id="contact" class="grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold">Contact Us</h2>
                <p class="mt-2 text-slate-600">Visit the Barangay Salitran IV hall, Dasmariñas, Cavite.</p>
            </div>
            <div class="rounded-2xl bg-red-50 p-6 text-red-800">
                <h2 class="text-xl font-bold">Urgent concerns</h2>
                <p class="mt-2">Call 911 for emergencies.</p>
            </div>
        </section>
    </main>

    <footer class="bg-blue-950 py-8 text-center text-sm text-blue-200">
        Barangay Salitran IV. Personal data is handled under the Data Privacy Act of 2012.
    </footer>
</template>

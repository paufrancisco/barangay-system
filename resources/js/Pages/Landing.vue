<script setup>
import { Link, useForm } from '@inertiajs/vue3'

defineProps({ announcements: Array })

const form = useForm({ name: '', contact: '', message: '' })
const send = () => form.post('/contact', { preserveScroll: true, onSuccess: () => form.reset() })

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
    <div id="home" class="bg-linear-to-br from-green-200 via-green-100 to-lime-50 text-green-950">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5">
            <span class="text-xl font-extrabold">SALITRAN IV</span>
            <div class="flex flex-wrap gap-6 text-sm font-semibold">
                <a v-for="[label, id] in nav" :key="id" :href="`#${id}`" class="hover:text-green-600">{{ label }}</a>
            </div>
            <Link href="/login" class="rounded-full bg-green-700 text-white px-6 py-3 text-sm font-bold">LOGIN</Link>
        </nav>

        <header class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-20 md:grid-cols-2">
            <div>
                <h1 class="text-5xl font-extrabold leading-tight">Serving Salitran IV Through <span class="text-green-600">Digital Governance</span></h1>
                <p class="mt-5 text-lg text-green-800">Request documents, file reports and follow their status online. City of Dasmariñas, Cavite.</p>
                <div class="mt-8 flex gap-4">
                    <Link href="/register" class="rounded-full bg-green-700 text-white px-7 py-3 font-bold">GET STARTED →</Link>
                    <a href="#services" class="rounded-full border-2 border-green-700 px-7 py-3 font-bold">Explore Services</a>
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
            <h2 class="text-3xl font-extrabold text-green-950">What you can request</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="[title, text] in services" :key="title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold">{{ title }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ text }}</p>
                </div>
            </div>
        </section>

        <section id="how">
            <h2 class="text-3xl font-extrabold text-green-950">Four steps to your document</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-4">
                <div v-for="([title, text], index) in steps" :key="title" class="rounded-2xl bg-green-50 p-5">
                    <p class="text-3xl font-extrabold text-green-900">{{ index + 1 }}</p>
                    <h3 class="font-bold">{{ title }}</h3>
                    <p class="text-sm text-slate-600">{{ text }}</p>
                </div>
            </div>
            <div class="mt-6 grid gap-3 md:grid-cols-5">
                <div v-for="[title, text] in statuses" :key="title" class="rounded-xl bg-white p-3 shadow-sm">
                    <p class="font-semibold text-green-900">{{ title }}</p>
                    <p class="text-xs text-slate-500">{{ text }}</p>
                </div>
            </div>
        </section>

        <section id="announcements">
            <h2 class="text-3xl font-extrabold text-green-950">Announcements</h2>
            <p v-if="!announcements.length" class="mt-3 text-slate-600">No announcements yet.</p>
            <div v-for="item in announcements" :key="item.id" class="mt-3 rounded-xl bg-white p-4 shadow-sm">
                <h3 class="font-bold">{{ item.title }}</h3>
                <p class="whitespace-pre-line text-slate-600">{{ item.body }}</p>
            </div>
        </section>

        <section id="faq">
            <h2 class="text-3xl font-extrabold text-green-950">Good to know</h2>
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
            <form class="rounded-2xl bg-white p-6 shadow-sm md:col-span-2" @submit.prevent="send">
                <h2 class="text-xl font-bold">Send us a message</h2>
                <div class="mt-3 grid gap-x-4 md:grid-cols-2">
                    <input v-model="form.name" class="field" placeholder="Full name" maxlength="100" required>
                    <input v-model="form.contact" class="field" placeholder="Contact number or email" maxlength="100" required>
                </div>
                <textarea v-model="form.message" class="field" rows="4" placeholder="Your message" maxlength="1000" required></textarea>
                <p v-for="error in form.errors" :key="error" class="mb-3 text-sm text-red-600">{{ error }}</p>
                <p v-if="form.wasSuccessful" class="mb-3 text-sm text-green-700">Your message has been sent.</p>
                <p class="mb-3 text-xs text-slate-500">Your details are used only to respond to your message.</p>
                <button class="btn" :disabled="form.processing">Send</button>
            </form>
        </section>
    </main>

    <footer class="bg-green-950 py-8 text-center text-sm text-green-200">
        Barangay Salitran IV. Personal data is handled under the Data Privacy Act of 2012.
    </footer>
</template>

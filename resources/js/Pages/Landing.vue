<script setup>
const services = [
    { title: 'Barangay Clearance', text: 'Mag-request online at i-track ang status.' },
    { title: 'Online Blotter', text: 'Mag-file ng reklamo at sundan ang update.' },
    { title: 'GCash Payment', text: 'Magbayad gamit ang QR at i-upload ang resibo.' }
]
</script>

<template>
    <header class="bg-blue-900 text-white">
        <div class="mx-auto max-w-5xl px-4 py-16 text-center">
            <h1 class="text-4xl font-bold">Barangay Online Services</h1>
            <p class="mt-3 text-blue-100">Clearance, blotter at announcements sa iisang lugar.</p>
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
            <p class="mt-2 text-slate-600">Wala pang announcement.</p>
        </section>

        <section class="mt-10 rounded-lg bg-red-50 p-5 text-red-800">
            <h2 class="font-semibold">Emergency</h2>
            <p class="mt-1">Tumawag agad sa 911.</p>
        </section>
    </main>
</template>

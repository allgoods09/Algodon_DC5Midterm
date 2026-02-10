<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="relative min-h-screen flex flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0">
        <div class="absolute top-4 left-4">
            <Link
                href="/"
                class="rounded-lg px-4 py-2 text-gray-700 ring-1 ring-blue-300 hover:ring-orange-500 transition mr-3"
            >
                &larr; Back to Home
            </Link>
        </div>

        <div>
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current text-gray-500" />
            </Link>
        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg"
        >
            <slot />
        </div>
    </div>
</template>

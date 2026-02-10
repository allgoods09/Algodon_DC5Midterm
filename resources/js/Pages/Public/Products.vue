<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    products: Object,
});
</script>

<template>
    <Head title="Products - Lazhopee" />
    <div class="min-h-screen bg-gradient-to-br from-orange-50 to-blue-50">
        <!-- Header -->
        <header class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <Link :href="route('welcome')" class="text-3xl font-bold bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent">
                        Lazhopee
                    </Link>
                    <nav class="flex gap-6">
                        <Link :href="route('welcome')" class="text-gray-700 hover:text-orange-600 font-semibold transition">
                            Home
                        </Link>
                        <Link :href="route('public.products')" class="text-orange-600 font-semibold">
                            Products
                        </Link>
                        <Link :href="route('public.about')" class="text-gray-700 hover:text-orange-600 font-semibold transition">
                            About
                        </Link>
                        <Link v-if="!$page.props.auth.user" :href="route('login')" class="text-gray-700 hover:text-blue-600 font-semibold transition">
                            Get Started
                        </Link>
                        <Link v-else :href="route('dashboard')" class="text-blue-600 font-semibold">
                            Dashboard
                        </Link>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Products Section -->
        <main class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-8">Our Products</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <div
                    v-for="product in products.data"
                    :key="product.id"
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition overflow-hidden"
                >
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
                        <img
                            v-if="product.image_url"
                            :src="product.image_url"
                            :alt="product.name"
                            class="w-full h-full object-cover"
                        />
                        <div v-else class="text-6xl">📦</div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ product.name }}</h3>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ product.description }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-orange-600">${{ product.price }}</span>
                            <span class="text-sm text-gray-500">Stock: {{ product.stock }}</span>
                        </div>
                        <span class="inline-block mt-3 px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                            {{ product.category }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="products.links.length > 3" class="mt-8 flex justify-center gap-2">
                <Link
                    v-for="(link, index) in products.links"
                    :key="index"
                    :href="link.url"
                    v-html="link.label"
                    :class="[
                        'px-4 py-2 rounded-lg font-semibold transition',
                        link.active
                            ? 'bg-orange-500 text-white'
                            : 'bg-white text-gray-700 hover:bg-orange-100'
                    ]"
                    :disabled="!link.url"
                />
            </div>
        </main>
    </div>
</template>
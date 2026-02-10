<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <Head title="Welcome to Lazhopee" />
    <div class="bg-gradient-to-br from-orange-50 to-blue-50 min-h-screen">
        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-orange-500 selection:text-white">
            <div class="relative w-full max-w-7xl px-6">
                <!-- Header -->
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                    <div class="flex lg:col-start-2 lg:justify-center">
                        <h1 class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-orange-600 bg-clip-text text-transparent">
                            Lazhopee
                        </h1>
                    </div>
                    <nav v-if="canLogin" class="-mx-3 flex flex-1 justify-end">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-lg px-4 py-2 bg-orange-500 text-white font-semibold hover:bg-orange-600 transition"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-lg px-4 py-2 text-gray-700 ring-1 ring-orange-300 hover:ring-orange-500 transition mr-3"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-lg px-4 py-2 bg-blue-500 text-white font-semibold hover:bg-blue-600 transition"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </header>

                <!-- Hero Section -->
                <main class="mt-12">
                    <div class="text-center mb-16">
                        <h2 class="text-6xl font-extrabold text-gray-900 mb-4">
                            Shop Smarter, Live Better
                        </h2>
                        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                            Discover amazing products at unbeatable prices. Your one-stop shop for everything you need.
                        </p>
                        <div class="flex gap-4 justify-center">
                            <Link
                                :href="route('public.products')"
                                class="px-8 py-4 bg-orange-500 text-white font-bold rounded-lg hover:bg-orange-600 transition shadow-lg"
                            >
                                Browse Products
                            </Link>
                            <Link
                                :href="route('public.about')"
                                class="px-8 py-4 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 transition shadow-lg"
                            >
                                Learn More
                            </Link>
                        </div>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid gap-8 lg:grid-cols-3 mb-16">
                        <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition border-t-4 border-orange-500">
                            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Quality Products</h3>
                            <p class="text-gray-600">
                                Hand-picked items from trusted brands. Every product is carefully selected for quality and value.
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition border-t-4 border-blue-500">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Best Prices</h3>
                            <p class="text-gray-600">
                                Competitive pricing on all items. Get the best deals without compromising on quality.
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition border-t-4 border-orange-500">
                            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Fast Delivery</h3>
                            <p class="text-gray-600">
                                Quick and reliable shipping. Your orders arrive safely and on time, every time.
                            </p>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white rounded-2xl p-12 shadow-xl">
                        <h3 class="text-3xl font-bold text-center mb-8 text-gray-900">Popular Categories</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-orange-100 to-orange-50 hover:shadow-lg transition cursor-pointer">
                                <div class="text-4xl mb-2">📱</div>
                                <p class="font-semibold text-gray-800">Electronics</p>
                            </div>
                            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 hover:shadow-lg transition cursor-pointer">
                                <div class="text-4xl mb-2">🏠</div>
                                <p class="font-semibold text-gray-800">Home & Kitchen</p>
                            </div>
                            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-orange-100 to-orange-50 hover:shadow-lg transition cursor-pointer">
                                <div class="text-4xl mb-2">💪</div>
                                <p class="font-semibold text-gray-800">Sports & Fitness</p>
                            </div>
                            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 hover:shadow-lg transition cursor-pointer">
                                <div class="text-4xl mb-2">👜</div>
                                <p class="font-semibold text-gray-800">Bags & Accessories</p>
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="py-12 text-center text-sm text-gray-600 mt-16">
                    <p>© 2024 Lazhopee. All rights reserved.</p>
                </footer>
            </div>
        </div>
    </div>
</template>
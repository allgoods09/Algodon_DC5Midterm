<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="About Us - Lazhopee" />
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
                        <Link :href="route('public.products')" class="text-gray-700 hover:text-orange-600 font-semibold transition">
                            Products
                        </Link>
                        <Link :href="route('public.about')" class="text-orange-600 font-semibold">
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

        <!-- About Content -->
        <main class="max-w-5xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl p-12">
                <h1 class="text-5xl font-bold text-gray-900 mb-6 text-center">About Lazhopee</h1>
                
                <div class="prose prose-lg max-w-none">
                    <p class="text-xl text-gray-600 mb-8 text-center">
                        Your trusted e-commerce destination for quality products at amazing prices.
                    </p>

                    <div class="mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Story</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Founded with a vision to make online shopping accessible and enjoyable for everyone, Lazhopee has grown to become a trusted name in e-commerce. We believe that everyone deserves access to quality products without breaking the bank.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Our team works tirelessly to curate the best products from around the world, ensuring that every item meets our high standards for quality, value, and customer satisfaction.
                        </p>
                    </div>

                    <div class="mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Mission</h2>
                        <p class="text-gray-700 leading-relaxed">
                            To provide customers with an exceptional shopping experience by offering a wide range of quality products, competitive prices, and outstanding customer service. We strive to make every purchase a delightful experience.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8 mb-12">
                        <div class="text-center p-6 bg-orange-50 rounded-xl">
                            <div class="text-5xl mb-3">🎯</div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Quality First</h3>
                            <p class="text-gray-600">Every product is carefully selected and tested</p>
                        </div>
                        <div class="text-center p-6 bg-blue-50 rounded-xl">
                            <div class="text-5xl mb-3">💰</div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Best Value</h3>
                            <p class="text-gray-600">Competitive pricing without compromising quality</p>
                        </div>
                        <div class="text-center p-6 bg-orange-50 rounded-xl">
                            <div class="text-5xl mb-3">❤️</div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Customer Focus</h3>
                            <p class="text-gray-600">Your satisfaction is our top priority</p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-orange-100 to-blue-100 rounded-xl p-8 text-center">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Join Our Community</h2>
                        <p class="text-gray-700 mb-6">
                            Start shopping today and experience the Lazhopee difference!
                        </p>
                        <Link
                            :href="route('public.products')"
                            class="inline-block px-8 py-4 bg-orange-500 text-white font-bold rounded-lg hover:bg-orange-600 transition shadow-lg"
                        >
                            Browse Products
                        </Link>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
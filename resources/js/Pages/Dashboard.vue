<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- User Info Card -->
                <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-l-4 border-orange-500">
                        <h3 class="text-2xl font-bold mb-4">Welcome back!</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Name</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $page.props.auth.user.name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $page.props.auth.user.email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm">Manage</p>
                                <p class="text-2xl font-bold">Products</p>
                            </div>
                            <div class="text-5xl opacity-50">📦</div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">Manage</p>
                                <p class="text-2xl font-bold">Customers</p>
                            </div>
                            <div class="text-5xl opacity-50">👥</div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm">Manage</p>
                                <p class="text-2xl font-bold">Orders</p>
                            </div>
                            <div class="text-5xl opacity-50">🛒</div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-xl font-bold mb-3">Getting Started</h3>
                        <p class="text-gray-600 mb-4">
                            Use the navigation menu above to manage your products, customers, and orders. 
                            You can create, edit, and delete records as needed.
                        </p>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="p-4 bg-orange-50 rounded-lg border border-orange-200">
                                <p class="font-semibold text-orange-900 mb-1">Products</p>
                                <p class="text-sm text-gray-600">Add and manage your product catalog</p>
                            </div>
                            <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <p class="font-semibold text-blue-900 mb-1">Customers</p>
                                <p class="text-sm text-gray-600">Keep track of your customer base</p>
                            </div>
                            <div class="p-4 bg-orange-50 rounded-lg border border-orange-200">
                                <p class="font-semibold text-orange-900 mb-1">Orders</p>
                                <p class="text-sm text-gray-600">Process and manage customer orders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
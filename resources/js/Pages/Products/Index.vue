<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    products: Object,
});

const deleteProduct = (id) => {
    if (confirm('Are you sure you want to delete this product?')) {
        router.delete(route('products.destroy', id));
    }
};
</script>

<template>
    <Head title="Products" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Products
                </h2>
                <Link
                    :href="route('products.create')"
                    class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-semibold"
                >
                    Add New Product
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="product in products.data"
                        :key="product.id"
                        class="bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition"
                    >
                        <div class="relative h-48 bg-gray-100 flex items-center justify-center">
                            <img
                                v-if="product.image_url"
                                :src="product.image_url"
                                :alt="product.name"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="h-full w-full flex items-center justify-center text-4xl text-gray-300"
                            >
                                📦
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900 truncate">
                                {{ product.name }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                {{ product.description }}
                            </p>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ product.category }}
                                </span>
                                <span class="text-sm font-semibold text-gray-900">
                                    ${{ product.price }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-sm text-gray-500">
                                    Stock: {{ product.stock }}
                                </span>

                                <div class="flex items-center space-x-2">
                                    <Link
                                        :href="route('products.edit', product.id)"
                                        class="text-blue-600 hover:text-blue-900 text-sm"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="deleteProduct(product.id)"
                                        class="text-red-600 hover:text-red-900 text-sm"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="products.links.length > 3" class="mt-6 flex justify-center gap-2">
                    <Link
                        v-for="(link, index) in products.links"
                        :key="index"
                        :href="link.url"
                        v-html="link.label"
                        :class="[
                            'px-4 py-2 rounded-lg font-semibold transition',
                            link.active
                                ? 'bg-orange-500 text-white'
                                : 'bg-white text-gray-700 hover:bg-orange-100 border border-gray-300'
                        ]"
                        :disabled="!link.url"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

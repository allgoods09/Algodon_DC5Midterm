<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    order: Object,
    customers: Array,
    products: Array,
});

const form = useForm({
    customer_id: props.order.customer_id,
    product_id: props.order.product_id,
    quantity: props.order.quantity,
    status: props.order.status,
});

const submit = () => {
    form.put(route('orders.update', props.order.id));
};
</script>

<template>
    <Head title="Edit Order" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit Order #{{ order.id }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <InputLabel for="customer_id" value="Customer" />
                                <select
                                    id="customer_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm"
                                    v-model="form.customer_id"
                                    required
                                >
                                    <option value="">Select a customer</option>
                                    <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                                        {{ customer.name }} - {{ customer.email }}
                                    </option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.customer_id" />
                            </div>

                            <div>
                                <InputLabel for="product_id" value="Product" />
                                <select
                                    id="product_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm"
                                    v-model="form.product_id"
                                    required
                                >
                                    <option value="">Select a product</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }} - ${{ product.price }} (Stock: {{ product.stock }})
                                    </option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.product_id" />
                            </div>

                            <div>
                                <InputLabel for="quantity" value="Quantity" />
                                <TextInput
                                    id="quantity"
                                    type="number"
                                    min="1"
                                    class="mt-1 block w-full"
                                    v-model="form.quantity"
                                    required
                                />
                                <InputError class="mt-2" :message="form.errors.quantity" />
                            </div>

                            <div>
                                <InputLabel for="status" value="Status" />
                                <select
                                    id="status"
                                    class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm"
                                    v-model="form.status"
                                    required
                                >
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.status" />
                            </div>

                            <div class="flex items-center gap-4">
                                <PrimaryButton :disabled="form.processing">Update Order</PrimaryButton>
                                <a :href="route('orders.index')" class="text-sm text-gray-600 hover:text-gray-900">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
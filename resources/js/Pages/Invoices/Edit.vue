<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    invoice: Object,
});

const form = useForm({
    status: props.invoice.status,
    paid_amount: props.invoice.paid_amount,
});

const submit = () => {
    form.put(route('invoices.update', props.invoice.id));
};
</script>

<template>
    <Head title="Edit Invoice" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Invoice {{ invoice.number }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <!-- Invoice Header -->
                        <div class="mb-6 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Client</p>
                                <p class="font-bold">{{ invoice.client?.company_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Invoice Date</p>
                                <p class="font-bold">{{ new Date(invoice.created_at).toLocaleDateString() }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-2xl font-bold text-blue-600">{{ invoice.total }} DZD</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Balance Due</p>
                                <p class="text-2xl font-bold" :class="invoice.total - invoice.paid_amount > 0 ? 'text-red-600' : 'text-green-600'">
                                    {{ (invoice.total - invoice.paid_amount).toFixed(2) }} DZD
                                </p>
                            </div>
                        </div>

                        <!-- Lines -->
                        <table class="w-full text-left mb-6">
                            <thead>
                                <tr class="border-b dark:border-gray-700">
                                    <th class="px-4 py-2">Description</th>
                                    <th class="px-4 py-2">Qty</th>
                                    <th class="px-4 py-2">Price</th>
                                    <th class="px-4 py-2">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="line in invoice.lines" :key="line.id" class="border-b dark:border-gray-700">
                                    <td class="px-4 py-2">{{ line.description }}</td>
                                    <td class="px-4 py-2">{{ line.quantity }}</td>
                                    <td class="px-4 py-2">{{ line.unit_price }}</td>
                                    <td class="px-4 py-2 font-bold">{{ line.total_price }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Update Form -->
                        <form @submit.prevent="submit" class="space-y-4 border-t pt-4 dark:border-gray-700">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                    <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <option value="draft">Draft</option>
                                        <option value="sent">Sent</option>
                                        <option value="paid">Paid</option>
                                        <option value="overdue">Overdue</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paid Amount</label>
                                    <input type="number" v-model="form.paid_amount" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                </div>
                            </div>
                            <div class="flex justify-end gap-4">
                                <Link :href="route('invoices.index')" class="text-gray-600 dark:text-gray-400 hover:underline px-4 py-2">Cancel</Link>
                                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-500" :disabled="form.processing">Update Invoice</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

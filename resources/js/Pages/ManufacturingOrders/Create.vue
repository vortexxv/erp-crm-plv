<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const props = defineProps({
    salesOrders: Array,
    sourceSalesOrder: Object
});

const form = useForm({
    sales_order_id: '',
    due_date: '',
    status: 'draft',
});

onMounted(() => {
    if (props.sourceSalesOrder) {
        form.sales_order_id = props.sourceSalesOrder.id;
    }
});

const submit = () => {
    form.post(route('manufacturing_orders.store'));
};
</script>

<template>
    <Head title="Create Manufacturing Order" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Create Manufacturing Order</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div v-if="sourceSalesOrder" class="mb-4 bg-blue-100 text-blue-800 p-4 rounded">
                            Creating MO for Sales Order #{{ sourceSalesOrder.id }} ({{ sourceSalesOrder.client?.company_name }})
                        </div>
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sales Order</label>
                                    <select v-model="form.sales_order_id" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                        <option value="" disabled>Select Sales Order</option>
                                        <option v-for="so in salesOrders" :key="so.id" :value="so.id">
                                            #{{ so.id }} - {{ so.client?.company_name }} ({{ so.total }} DZD)
                                        </option>
                                        <option v-if="sourceSalesOrder" :value="sourceSalesOrder.id">
                                            #{{ sourceSalesOrder.id }} - {{ sourceSalesOrder.client?.company_name }}
                                        </option>
                                    </select>
                                    <div v-if="form.errors.sales_order_id" class="text-red-600 text-sm mt-1">{{ form.errors.sales_order_id }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Due Date</label>
                                    <input type="date" v-model="form.due_date" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4 border-t dark:border-gray-700">
                                <Link :href="route('manufacturing_orders.index')" class="text-gray-600 dark:text-gray-400 hover:underline px-4 py-2">Cancel</Link>
                                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-500" :disabled="form.processing">Create MO</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

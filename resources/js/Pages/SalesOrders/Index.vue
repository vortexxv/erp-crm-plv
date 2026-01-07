<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    orders: Array,
});
</script>

<template>
    <Head :title="t('sales_orders')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('sales_orders') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('sales_orders') }}</h3>
                            <Link :href="route('sales_orders.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b dark:border-gray-700">
                                        <th class="px-4 py-2">{{ t('reference') }}</th>
                                        <th class="px-4 py-2">{{ t('client') }}</th>
                                        <th class="px-4 py-2">{{ t('date') }}</th>
                                        <th class="px-4 py-2">{{ t('status') }}</th>
                                        <th class="px-4 py-2 text-right">{{ t('total') }}</th>
                                        <th class="px-4 py-2 text-center">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="order in orders" :key="order.id" class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 font-bold">#{{ order.id }}</td>
                                        <td class="px-4 py-3">{{ order.client.company_name }}</td>
                                        <td class="px-4 py-3">{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-yellow-200 text-yellow-800': order.status === 'pending',
                                                    'bg-blue-200 text-blue-800': order.status === 'production',
                                                    'bg-green-200 text-green-800': order.status === 'done',
                                                    'bg-red-200 text-red-800': order.status === 'cancelled',
                                                }">
                                                {{ t(order.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold">{{ order.total }} DZD</td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-4">
                                            <Link :href="route('sales_orders.edit', order.id)" class="text-blue-600 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <Link :href="route('manufacturing_orders.create', { sales_order_id: order.id })" 
                                                  class="text-purple-600 hover:underline"
                                                  v-if="order.status === 'pending'">
                                                {{ t('to_prod') }}
                                            </Link>
                                            <Link :href="route('invoices.create', { sales_order_id: order.id })" 
                                                  class="text-green-600 hover:underline"
                                                  v-if="order.status === 'done'">
                                                {{ t('invoice') }}
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="orders.length === 0">
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500 italic">{{ t('no_data') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

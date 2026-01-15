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
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('sales_orders') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium text-white">{{ t('sales_orders') }}</h3>
                            <Link :href="route('sales_orders.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-2">{{ t('reference') }}</th>
                                        <th class="px-4 py-2">{{ t('client') }}</th>
                                        <th class="px-4 py-2">{{ t('date') }}</th>
                                        <th class="px-4 py-2">{{ t('status') }}</th>
                                        <th class="px-4 py-2 text-right">{{ t('total') }}</th>
                                        <th class="px-4 py-2 text-center">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="order in orders" :key="order.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 font-bold text-white">#{{ order.id }}</td>
                                        <td class="px-4 py-3 text-white">{{ order.client.company_name }}</td>
                                        <td class="px-4 py-3 text-white">{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-yellow-700 text-yellow-300': order.status === 'pending',
                                                    'bg-blue-700 text-blue-300': order.status === 'production',
                                                    'bg-green-700 text-green-300': order.status === 'done',
                                                    'bg-red-700 text-red-300': order.status === 'cancelled',
                                                }">
                                                {{ t(order.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold">{{ order.total }} {{ t('currency_symbol') }}</td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-4">
                                            <Link :href="route('sales_orders.edit', order.id)" class="text-blue-400 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <Link :href="route('manufacturing_orders.create', { sales_order_id: order.id })" 
                                                  class="text-purple-400 hover:underline"
                                                  v-if="order.status === 'pending'">
                                                {{ t('to_prod') }}
                                            </Link>
                                            <Link :href="route('invoices.create', { sales_order_id: order.id })" 
                                                  class="text-green-400 hover:underline"
                                                  v-if="order.status === 'done'">
                                                {{ t('invoice') }}
                                            </Link>
                                            <a :href="route('sales_orders.download', order.id)" 
                                               class="text-teal-400 hover:underline flex items-center gap-1"
                                               target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                PDF
                                            </a>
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

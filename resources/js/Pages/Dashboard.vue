<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    stats: Object,
    recent_orders: Array,
});
</script>

<template>
    <Head :title="t('dashboard')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                {{ t('dashboard') }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- KPI Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Clients -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('clients') }}</p>
                        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ stats.total_clients }}</p>
                    </div>
                    
                    <!-- Pending Quotations -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('quotations') }} ({{ t('draft') }})</p>
                        <p class="text-3xl font-bold text-yellow-500 dark:text-yellow-400">{{ stats.pending_quotations }}</p>
                    </div>

                    <!-- Active Production -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('production') }} ({{ t('in_progress') }})</p>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ stats.active_orders }}</p>
                    </div>

                    <!-- Monthly Revenue -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('total') }} ({{ new Date().toLocaleString('default', { month: 'long' }) }})</p>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.monthly_revenue }} DZD</p>
                    </div>
                </div>

                <!-- Recent Orders & Alerts -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Recent Orders -->
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3 class="text-lg font-bold mb-4">{{ t('sales_orders') }} ({{ t('recent') || 'Recent' }})</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-400 border-b dark:border-gray-700">
                                        <th class="pb-2">{{ t('client') }}</th>
                                        <th class="pb-2">{{ t('date') }}</th>
                                        <th class="pb-2">{{ t('status') }}</th>
                                        <th class="pb-2 text-right">{{ t('total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="order in recent_orders" :key="order.id" class="border-b dark:border-gray-700 last:border-0">
                                        <td class="py-3 font-medium">{{ order.client?.company_name }}</td>
                                        <td class="py-3 text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                        <td class="py-3 items-center">
                                            <span class="px-2 py-1 rounded-full text-xs uppercase"
                                                :class="{
                                                    'bg-yellow-100 text-yellow-800': order.status === 'pending',
                                                    'bg-blue-100 text-blue-800': order.status === 'production',
                                                    'bg-green-100 text-green-800': order.status === 'done',
                                                }">
                                                {{ t(order.status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right font-bold">{{ order.total }} DZD</td>
                                    </tr>
                                    <tr v-if="recent_orders.length === 0">
                                        <td colspan="4" class="py-4 text-center text-gray-500">{{ t('no_data') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Financial Health -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3 class="text-lg font-bold mb-4">{{ t('invoices') || 'Financials' }}</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">{{ t('pending_invoices') || 'Pending Payments' }}</p>
                                <p class="text-2xl font-bold text-red-600">{{ stats.pending_invoices }} DZD</p>
                            </div>
                            <div class="pt-4 border-t dark:border-gray-700">
                                <Link :href="route('invoices.index')" class="text-blue-600 hover:underline text-sm font-medium">
                                    {{ t('view_all') || 'View all' }} →
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

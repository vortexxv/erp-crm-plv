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
            <h2 class="text-xl font-semibold leading-tight text-white">
                {{ t('dashboard') }}
            </h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <!-- KPI Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Clients -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <p class="text-sm font-medium text-gray-500">{{ t('clients') }}</p>
                        <p class="text-3xl font-bold text-blue-500">{{ stats.total_clients }}</p>
                    </div>
                    
                    <!-- Pending Quotations -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <p class="text-sm font-medium text-gray-500">{{ t('quotations') }} ({{ t('draft') }})</p>
                        <p class="text-3xl font-bold text-yellow-500">{{ stats.pending_quotations }}</p>
                    </div>

                    <!-- Active Production -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <p class="text-sm font-medium text-gray-500">{{ t('production') }} ({{ t('in_progress') }})</p>
                        <p class="text-3xl font-bold text-purple-500">{{ stats.active_orders }}</p>
                    </div>

                    <!-- Monthly Revenue -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <p class="text-sm font-medium text-gray-500">{{ t('total_this_month') }}</p>
                        <p class="text-2xl font-bold text-green-500">{{ stats.monthly_revenue }} {{ t('currency_symbol') }}</p>
                    </div>
                </div>

                <!-- Recent Orders & Alerts -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Recent Orders -->
                    <div class="lg:col-span-2 bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <h3 class="text-lg font-bold mb-4 text-white">{{ t('sales_orders') }} ({{ t('recent') || 'Recent' }})</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="pb-2">{{ t('client') }}</th>
                                        <th class="pb-2">{{ t('date') }}</th>
                                        <th class="pb-2">{{ t('status') }}</th>
                                        <th class="pb-2 text-right">{{ t('total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="order in recent_orders" :key="order.id" class="border-b border-gray-800 last:border-0">
                                        <td class="py-3 font-medium text-white">{{ order.client?.company_name }}</td>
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
                                        <td class="py-3 text-right font-bold">{{ order.total }} {{ t('currency_symbol') }}</td>
                                    </tr>
                                    <tr v-if="recent_orders.length === 0">
                                        <td colspan="4" class="py-4 text-center text-gray-500 italic">{{ t('no_data') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Financial Health -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <h3 class="text-lg font-bold mb-4 text-white">{{ t('invoices') || 'Financials' }}</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">{{ t('pending_invoices') || 'Pending Payments' }}</p>
                                <p class="text-2xl font-bold text-red-600">{{ stats.pending_invoices }} {{ t('currency_symbol') }}</p>
                            </div>
                            <div class="pt-4 border-t border-gray-800">
                                <Link :href="route('invoices.index')" class="text-blue-500 hover:underline text-sm font-medium">
                                    {{ t('view_all') || 'View all' }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Section -->
                <div v-if="$page.props.auth.user?.role === 'Admin'" class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <h3 class="text-lg font-bold mb-4 text-white">{{ t('settings') }}</h3>
                    <div class="flex gap-3">
                        <Link :href="route('admin.settings')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition">
                            {{ t('settings') }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

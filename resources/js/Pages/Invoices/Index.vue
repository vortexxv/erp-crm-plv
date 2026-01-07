<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    invoices: Array,
});
</script>

<template>
    <Head :title="t('invoices')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('invoices') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('invoices') }}</h3>
                            <Link :href="route('invoices.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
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
                                        <th class="px-4 py-2">{{ t('total') }}</th>
                                        <th class="px-4 py-2">{{ t('paid') }}</th>
                                        <th class="px-2 py-2">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="inv in invoices" :key="inv.id" class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-2 font-bold">{{ inv.number }}</td>
                                        <td class="px-4 py-2">{{ inv.client?.company_name }}</td>
                                        <td class="px-4 py-2">{{ new Date(inv.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-gray-200 text-gray-800': inv.status === 'draft',
                                                    'bg-blue-200 text-blue-800': inv.status === 'sent',
                                                    'bg-green-200 text-green-800': inv.status === 'paid',
                                                    'bg-red-200 text-red-800': inv.status === 'overdue',
                                                }">
                                                {{ t(inv.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 font-bold">{{ inv.total }} DZD</td>
                                        <td class="px-4 py-2">{{ inv.paid_amount }} DZD</td>
                                        <td class="px-4 py-2 flex items-center gap-2">
                                            <Link :href="route('invoices.edit', inv.id)" class="text-blue-600 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <a :href="route('invoices.download', inv.id)" class="text-green-600 hover:underline" target="_blank">
                                                PDF
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="invoices.length === 0">
                                        <td colspan="7" class="px-4 py-2 text-center text-gray-500">{{ t('no_data') }}</td>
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

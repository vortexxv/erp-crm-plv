<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    quotations: Array,
});
</script>

<template>
    <Head :title="t('quotations')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('quotations') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('quotations') }}</h3>
                            <Link :href="route('quotations.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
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
                                    <tr v-for="quote in quotations" :key="quote.id" class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 font-bold">#{{ quote.id }}</td>
                                        <td class="px-4 py-3">{{ quote.client.company_name }}</td>
                                        <td class="px-4 py-3">{{ new Date(quote.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-gray-200 text-gray-800': quote.status === 'draft',
                                                    'bg-blue-200 text-blue-800': quote.status === 'sent',
                                                    'bg-green-200 text-green-800': quote.status === 'accepted',
                                                    'bg-red-200 text-red-800': quote.status === 'rejected',
                                                }">
                                                {{ t(quote.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold">{{ quote.total }} DZD</td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-4">
                                            <Link :href="route('quotations.edit', quote.id)" class="text-blue-600 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <Link :href="route('sales_orders.create', { quotation_id: quote.id })" 
                                                  class="text-green-600 hover:underline"
                                                  v-if="quote.status !== 'accepted'">
                                                {{ t('to_order') }}
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="quotations.length === 0">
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

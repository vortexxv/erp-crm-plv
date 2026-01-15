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
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('quotations') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium text-white">{{ t('quotations') }}</h3>
                            <Link :href="route('quotations.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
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
                                    <tr v-for="quote in quotations" :key="quote.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 font-bold">#{{ quote.id }}</td>
                                        <td class="px-4 py-3 text-white">{{ quote.client.company_name }}</td>
                                        <td class="px-4 py-3 text-white">{{ new Date(quote.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-gray-700 text-gray-300': quote.status === 'draft',
                                                    'bg-blue-700 text-blue-300': quote.status === 'sent',
                                                    'bg-green-700 text-green-300': quote.status === 'accepted',
                                                    'bg-red-700 text-red-300': quote.status === 'rejected',
                                                }">
                                                {{ t(quote.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold">{{ quote.total }} {{ t('currency_symbol') }}</td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-4">
                                            <Link :href="route('quotations.edit', quote.id)" class="text-blue-400 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <Link :href="route('sales_orders.create', { quotation_id: quote.id })" 
                                                  class="text-green-400 hover:underline"
                                                  v-if="quote.status !== 'accepted'">
                                                {{ t('to_order') }}
                                            </Link>
                                            <a :href="route('quotations.download', quote.id)" 
                                               class="text-teal-400 hover:underline flex items-center gap-1"
                                               target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                PDF
                                            </a>
                                            
                                            <!-- Transform Dropdown or Links -->
                                            <div class="relative group" v-if="quote.status !== 'accepted'">
                                                <button type="button" class="text-purple-400 hover:text-purple-300 flex items-center gap-1 text-sm font-bold">
                                                    Transform
                                                </button>
                                                <div class="absolute right-0 mt-0 w-40 bg-gray-800 border border-gray-700 rounded shadow-xl hidden group-hover:block z-50">
                                                    <Link :href="route('invoices.create', { quotation_id: quote.id, type: 'invoice' })" class="block px-4 py-2 hover:bg-gray-700 text-white text-sm">
                                                        → Facture
                                                    </Link>
                                                    <Link :href="route('invoices.create', { quotation_id: quote.id, type: 'delivery_note' })" class="block px-4 py-2 hover:bg-gray-700 text-white text-sm">
                                                        → Bon Livraison
                                                    </Link>
                                                </div>
                                            </div>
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

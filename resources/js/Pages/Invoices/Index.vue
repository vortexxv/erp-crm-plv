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
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('invoices') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium text-white">{{ t('invoices') }}</h3>
                            <Link :href="route('invoices.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-2">{{ t('reference') }}</th>
                                        <th class="px-4 py-2">TYPE</th>
                                        <th class="px-4 py-2">{{ t('client') }}</th>
                                        <th class="px-4 py-2">{{ t('date') }}</th>
                                        <th class="px-4 py-2">{{ t('status') }}</th>
                                        <th class="px-4 py-2">{{ t('total') }}</th>
                                        <th class="px-4 py-2">{{ t('paid') }}</th>
                                        <th class="px-2 py-2">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="inv in invoices" :key="inv.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-2 font-bold">{{ inv.number }}</td>
                                        <td class="px-4 py-2">
                                            <span class="text-xs uppercase px-2 py-1 rounded" :class="inv.type === 'delivery_note' ? 'bg-purple-900 text-purple-200' : 'bg-blue-900 text-blue-200'">
                                                {{ inv.type === 'delivery_note' ? 'BL' : 'Facture' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">{{ inv.client?.company_name }}</td>
                                        <td class="px-4 py-2">{{ new Date(inv.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-gray-700 text-gray-300': inv.status === 'draft',
                                                    'bg-blue-700 text-blue-300': inv.status === 'sent',
                                                    'bg-green-700 text-green-300': inv.status === 'paid',
                                                    'bg-red-700 text-red-300': inv.status === 'overdue',
                                                }">
                                                {{ t(inv.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 font-bold">{{ inv.total }} {{ t('currency_symbol') }}</td>
                                        <td class="px-4 py-2">{{ inv.paid_amount }} {{ t('currency_symbol') }}</td>
                                        <td class="px-4 py-2 flex items-center gap-2">
                                            <Link :href="route('invoices.edit', inv.id)" class="text-blue-400 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <a :href="route('invoices.download', inv.id)" class="text-green-400 hover:underline" target="_blank">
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

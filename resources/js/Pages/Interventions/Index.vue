<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    interventions: Array,
});
</script>

<template>
    <Head :title="t('interventions') || 'Interventions'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-white">
                    {{ t('interventions') || 'Interventions' }}
                </h2>
                <Link
                    :href="route('interventions.create')"
                    class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium"
                >
                    {{ t('create') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                                                <table class="w-full text-left">
                                                    <thead>
                                                        <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                                            <th class="pb-2">{{ t('date') }}</th>
                                                            <th class="pb-2 text-center">{{ t('sales_orders') }}</th>
                                                            <th class="pb-2">{{ t('client') }}</th>
                                                            <th class="pb-2">{{ t('technician') }}</th>
                                                            <th class="pb-2">{{ t('status') }}</th>
                                                            <th class="pb-2 text-right">{{ t('actions') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-sm">
                                                        <tr v-for="it in interventions" :key="it.id" class="border-b border-gray-800 last:border-0 hover:bg-gray-900/50">
                                                            <td class="py-3">{{ new Date(it.date).toLocaleDateString() }}</td>
                                                            <td class="py-3 text-center text-white">#{{ it.sales_order_id }}</td>
                                                            <td class="py-3 font-medium text-white">{{ it.sales_order?.client?.company_name }}</td>
                                                            <td class="py-3 text-white">{{ it.technician_name || '-' }}</td>
                                                            <td class="py-3">
                                                                <span class="px-2 py-1 rounded-full text-xs uppercase" :class="{
                                                                    'bg-gray-700 text-gray-300': it.status === 'scheduled',
                                                                    'bg-blue-700 text-blue-300': it.status === 'in_progress',
                                                                    'bg-green-700 text-green-300': it.status === 'completed',
                                                                    'bg-red-700 text-red-300': it.status === 'cancelled',
                                                                }">
                                                                    {{ t(it.status) }}
                                                                </span>
                                                            </td>
                                                            <td class="py-3 text-right">
                                                                <Link :href="route('interventions.edit', it.id)" class="text-blue-400 hover:underline">
                                                                    {{ t('edit') }}
                                                                </Link>
                                                            </td>
                                                        </tr>
                                                        <tr v-if="interventions.length === 0">
                                                            <td colspan="6" class="py-8 text-center text-gray-500">{{ t('no_data') }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

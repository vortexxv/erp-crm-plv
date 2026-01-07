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
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    {{ t('interventions') || 'Interventions' }}
                </h2>
                <Link
                    :href="route('interventions.create')"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500"
                >
                    {{ t('create') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs uppercase text-gray-400 border-b dark:border-gray-700">
                                    <th class="pb-2">{{ t('date') }}</th>
                                    <th class="pb-2 text-center">{{ t('sales_orders') }}</th>
                                    <th class="pb-2">{{ t('client') }}</th>
                                    <th class="pb-2">{{ t('technician') || 'Technician' }}</th>
                                    <th class="pb-2">{{ t('status') }}</th>
                                    <th class="pb-2 text-right">{{ t('actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <tr v-for="it in interventions" :key="it.id" class="border-b dark:border-gray-700 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                    <td class="py-3">{{ new Date(it.date).toLocaleDateString() }}</td>
                                    <td class="py-3 text-center">#{{ it.sales_order_id }}</td>
                                    <td class="py-3 font-medium">{{ it.sales_order?.client?.company_name }}</td>
                                    <td class="py-3">{{ it.technician_name || '-' }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 rounded-full text-xs uppercase" :class="{
                                            'bg-gray-200 text-gray-800': it.status === 'scheduled',
                                            'bg-blue-200 text-blue-800': it.status === 'in_progress',
                                            'bg-green-200 text-green-800': it.status === 'completed',
                                            'bg-red-200 text-red-800': it.status === 'cancelled',
                                        }">
                                            {{ t(it.status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <Link :href="route('interventions.edit', it.id)" class="text-blue-600 hover:underline">
                                            {{ t('edit') }}
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="interventions.length === 0">
                                    <td colspan="6" class="py-8 text-center text-gray-500">
                                        {{ t('no_data') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

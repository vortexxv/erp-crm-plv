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
    <Head :title="t('production')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('production') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('production') }}</h3>
                            <Link :href="route('manufacturing_orders.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b dark:border-gray-700">
                                        <th class="px-4 py-2">{{ t('reference') }}</th>
                                        <th class="px-4 py-2">{{ t('sales_orders') }}</th>
                                        <th class="px-4 py-2">{{ t('client') }}</th>
                                        <th class="px-4 py-2">{{ t('due_date') }}</th>
                                        <th class="px-4 py-2">{{ t('status') }}</th>
                                        <th class="px-4 py-2">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="mo in orders" :key="mo.id" class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-2 font-bold">#{{ mo.id }}</td>
                                        <td class="px-4 py-2">#{{ mo.sales_order_id }}</td>
                                        <td class="px-4 py-2">{{ mo.sales_order?.client?.company_name }}</td>
                                        <td class="px-4 py-2">{{ mo.due_date ? new Date(mo.due_date).toLocaleDateString() : '-' }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs rounded uppercase" 
                                                :class="{
                                                    'bg-gray-200 text-gray-800': mo.status === 'draft',
                                                    'bg-yellow-200 text-yellow-800': mo.status === 'in_progress',
                                                    'bg-green-200 text-green-800': mo.status === 'done',
                                                }">
                                                {{ t(mo.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            <Link :href="route('manufacturing_orders.edit', mo.id)" class="text-blue-600 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="orders.length === 0">
                                        <td colspan="6" class="px-4 py-2 text-center text-gray-500">{{ t('no_data') }}</td>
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

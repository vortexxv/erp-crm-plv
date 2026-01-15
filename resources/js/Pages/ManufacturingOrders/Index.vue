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
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('production') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium text-white">{{ t('production_orders') || 'Ordres de Fabrication' }}</h3>
                            <div class="flex gap-3">
                                <Link :href="route('manufacturing_orders.agent')" class="bg-emerald-600 px-4 py-2 text-white rounded-md hover:bg-emerald-500 transition font-medium border border-emerald-500 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                                    </svg>
                                    {{ t('agent_mode') || 'Mode Atelier' }}
                                </Link>
                                <Link :href="route('manufacturing_orders.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ t('create') }}
                                </Link>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="pb-3 pl-4">{{ t('reference') }}</th>
                                        <th class="pb-3">{{ t('client') }}</th>
                                        <th class="pb-3">{{ t('due_date') }}</th>
                                        <th class="pb-3 text-center">{{ t('status') }}</th>
                                        <th class="pb-3 pr-4 text-right">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="mo in orders" :key="mo.id" class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">
                                        <td class="px-4 py-4 font-bold text-white">{{ mo.sales_order?.number || '#' + mo.id }}</td>
                                        <td class="px-4 py-4 text-gray-300">{{ mo.sales_order?.client?.company_name }}</td>
                                        <td class="px-4 py-4 text-gray-300">{{ mo.due_date ? new Date(mo.due_date).toLocaleDateString() : '-' }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider" 
                                                :class="{
                                                    'bg-gray-700/50 text-gray-400 border border-gray-600': mo.status === 'draft',
                                                    'bg-blue-900/40 text-blue-400 border border-blue-800': mo.status === 'in_progress',
                                                    'bg-emerald-900/40 text-emerald-400 border border-emerald-800': mo.status === 'done',
                                                }">
                                                {{ t(mo.status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-right">
                                            <Link :href="route('manufacturing_orders.edit', mo.id)" class="text-blue-400 hover:text-blue-300 font-medium inline-flex items-center gap-1 bg-blue-900/20 px-3 py-1.5 rounded-lg border border-blue-900/50 hover:border-blue-700 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                {{ t('view_manage') || 'Voir / Gérer' }}
                                            </Link>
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

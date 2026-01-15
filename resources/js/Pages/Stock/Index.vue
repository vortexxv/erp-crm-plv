<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    moves: Array,
    stockLevels: Object,
    products: Array,
});
</script>

<template>
    <Head :title="t('stock')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('stock') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <!-- Stock Levels -->
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-bold text-white">{{ t('stock_levels') }}</h3>
                            <Link :href="route('stock.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                                + {{ t('create') }}
                            </Link>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div v-for="product in products" :key="product.id" 
                                 class="p-4 rounded-lg border border-gray-700 bg-gray-800"
                                 :class="(stockLevels[product.id] || 0) <= 0 ? 'bg-red-900/20' : 'bg-green-900/20'">
                                <p class="text-xs text-gray-400 font-medium uppercase">{{ product.name }}</p>
                                <p class="text-3xl font-bold mt-1" :class="(stockLevels[product.id] || 0) <= 0 ? 'text-red-600' : 'text-green-600'">
                                    {{ stockLevels[product.id] || 0 }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Movement History -->
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <h3 class="text-lg font-bold mb-6 border-b border-gray-700 pb-2 text-white">{{ t('recent') }}</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-2 pb-3">{{ t('date') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('product') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('type') }}</th>
                                        <th class="px-4 py-2 pb-3 text-right">{{ t('quantity') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('reference') }}</th>
                                        <th class="px-4 py-2 pb-3 text-center">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="move in moves" :key="move.id" class="border-b border-gray-800 last:border-0 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 text-white">{{ new Date(move.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3 font-medium text-white">{{ move.product?.name }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase font-bold"
                                                :class="{
                                                    'bg-green-700 text-green-300': move.type === 'in',
                                                    'bg-red-700 text-red-300': move.type === 'out',
                                                    'bg-yellow-700 text-yellow-300': move.type === 'adjustment'
                                                }">
                                                {{ t(move.type) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold" :class="move.quantity > 0 ? 'text-green-600' : 'text-red-600'">
                                            {{ move.quantity > 0 ? '+' : '' }}{{ move.quantity }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-400 text-xs">{{ move.reference || '-' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <a :href="route('stock.download', move.id)" 
                                               target="_blank"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-lg transition-all shadow-sm"
                                               title="Ouvrir PDF">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                PDF
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="moves.length === 0">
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

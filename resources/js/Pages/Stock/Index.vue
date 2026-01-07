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
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('stock') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Stock Levels -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('stock_levels') }}</h3>
                            <Link :href="route('stock.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
                                + {{ t('create') }}
                            </Link>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div v-for="product in products" :key="product.id" 
                                 class="p-4 rounded-lg border dark:border-gray-700"
                                 :class="(stockLevels[product.id] || 0) <= 0 ? 'bg-red-50 dark:bg-red-900/20' : 'bg-green-50 dark:bg-green-900/20'">
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">{{ product.name }}</p>
                                <p class="text-3xl font-bold mt-1" :class="(stockLevels[product.id] || 0) <= 0 ? 'text-red-600' : 'text-green-600'">
                                    {{ stockLevels[product.id] || 0 }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Movement History -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6 border-b dark:border-gray-700 pb-2">{{ t('recent') }}</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-400 border-b dark:border-gray-700">
                                        <th class="px-4 py-2 pb-3">{{ t('date') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('product') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('type') }}</th>
                                        <th class="px-4 py-2 pb-3 text-right">{{ t('quantity') }}</th>
                                        <th class="px-4 py-2 pb-3">{{ t('reference') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="move in moves" :key="move.id" class="border-b dark:border-gray-700 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                        <td class="px-4 py-3">{{ new Date(move.created_at).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3 font-medium">{{ move.product?.name }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase font-bold"
                                                :class="{
                                                    'bg-green-100 text-green-800': move.type === 'in',
                                                    'bg-red-100 text-red-800': move.type === 'out',
                                                    'bg-yellow-100 text-yellow-800': move.type === 'adjustment'
                                                }">
                                                {{ t(move.type) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold" :class="move.quantity > 0 ? 'text-green-600' : 'text-red-600'">
                                            {{ move.quantity > 0 ? '+' : '' }}{{ move.quantity }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-500 text-xs">{{ move.reference || '-' }}</td>
                                    </tr>
                                    <tr v-if="moves.length === 0">
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500 italic">{{ t('no_data') }}</td>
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

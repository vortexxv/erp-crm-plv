<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    products: Array,
});

const deleteProduct = (id) => {
    if (confirm(t('confirm_delete'))) {
        router.delete(route('products.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('products')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ t('products') }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium">{{ t('products') }}</h3>
                            <Link :href="route('products.create')" class="bg-blue-600 px-4 py-2 text-white rounded hover:bg-blue-500">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b dark:border-gray-700">
                                        <th class="px-4 py-2">{{ t('name') }}</th>
                                        <th class="px-4 py-2">{{ t('type') }}</th>
                                        <th class="px-4 py-2 text-right">{{ t('price') }}</th>
                                        <th class="px-4 py-2 text-center">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="product in products" :key="product.id" class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 font-medium">{{ product.name }}</td>
                                        <td class="px-4 py-3 uppercase text-xs">
                                            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-900 rounded">
                                                {{ t(product.type) || product.type }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold">{{ product.price }} DZD</td>
                                        <td class="px-4 py-3 text-center">
                                            <Link :href="route('products.edit', product.id)" class="text-blue-600 hover:underline mr-3">{{ t('edit') }}</Link>
                                            <button @click="deleteProduct(product.id)" class="text-red-600 hover:underline">{{ t('delete') }}</button>
                                        </td>
                                    </tr>
                                    <tr v-if="products.length === 0">
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500 italic">{{ t('no_data') }}</td>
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

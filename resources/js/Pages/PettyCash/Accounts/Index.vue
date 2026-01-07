<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    accounts: Array,
});

const deleteForm = useForm({});

const deleteAccount = (id) => {
    if (confirm(t('confirm_delete'))) {
        deleteForm.delete(route('petty_cash_accounts.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('petty_cash')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ t('petty_cash') }} - {{ t('accounts') || 'Comptes' }}
                </h2>
                <Link :href="route('petty_cash_accounts.create')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-md">
                    + {{ t('create') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="account in accounts" :key="account.id" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ account.name }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ account.description }}</p>
                                </div>
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300 uppercase tracking-wider">
                                    ID: {{ account.id }}
                                </span>
                            </div>
                            
                            <div class="mt-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('balance') }}</p>
                                <p class="text-3xl font-bold" :class="account.current_balance >= 0 ? 'text-green-600' : 'text-red-600'">
                                    {{ account.current_balance }} DZD
                                </p>
                            </div>

                            <div class="mt-6 flex gap-2">
                                <Link :href="route('petty_cash.index', { account_id: account.id })" class="flex-1 bg-gray-100 dark:bg-gray-700 text-center py-2 rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                    {{ t('history') || 'Historique' }}
                                </Link>
                                <Link :href="route('petty_cash_accounts.edit', account.id)" class="px-3 py-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L14.707 11.293a1 1 0 01-.451.246l-4 1a1 1 0 01-1.213-1.213 l1-4a1 1 0 01.246-.451L16.5 3.5z"/></svg>
                                </Link>
                                <button @click="deleteAccount(account.id)" class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <Link :href="route('petty_cash_accounts.create')" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl flex flex-col items-center justify-center p-6 text-gray-500 hover:border-blue-500 hover:text-blue-500 transition group">
                        <svg class="w-12 h-12 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        <span class="font-medium">{{ t('create_account') || 'Nouvel Compte' }}</span>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

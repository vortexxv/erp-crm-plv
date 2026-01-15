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
                <h2 class="font-semibold text-xl text-white leading-tight">
                    {{ t('petty_cash') }} - {{ t('accounts') || 'Comptes' }}
                </h2>
                <Link :href="route('petty_cash_accounts.create')" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg transition shadow-lg shadow-blue-900/40 font-medium">
                    + {{ t('create') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="account in accounts" :key="account.id" class="bg-gray-900 rounded-3xl p-6 border border-gray-800 shadow-xl flex flex-col justify-between hover:border-blue-500/30 transition-all duration-300">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-xl font-bold text-white mb-1">{{ account.name }}</h3>
                                    <p class="text-sm text-gray-400">{{ account.description || '-' }}</p>
                                </div>
                                <span class="bg-blue-900/40 text-blue-400 border border-blue-800 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">
                                    ID: {{ account.id }}
                                </span>
                            </div>
                            
                            <div class="space-y-4 mb-8">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">{{ t('balance') }}</p>
                                    <p class="text-3xl font-bold" :class="account.current_balance >= 0 ? 'text-emerald-400' : 'text-rose-400'">
                                        {{ Number(account.current_balance).toLocaleString() }} <span class="text-base text-gray-500 font-normal">{{ account.currency }}</span>
                                    </p>
                                </div>
                                
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <span v-if="account.is_personal" class="bg-purple-900/40 text-purple-400 border border-purple-800 px-2 py-1 rounded">
                                        {{ t('personal') || 'Personnel' }}
                                    </span>
                                    <span v-else class="bg-gray-800 text-gray-300 border border-gray-700 px-2 py-1 rounded">
                                        {{ t('general') || 'Général' }}
                                    </span>
                                    <span v-if="account.user" class="text-gray-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ account.user.name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-auto pt-4 border-t border-gray-800">
                            <Link :href="route('petty_cash.index', { account_id: account.id })" class="flex-1 bg-gray-800 text-white text-center py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition shadow">
                                {{ t('access') || 'Saisir' }}
                            </Link>
                            <Link :href="route('petty_cash_accounts.edit', account.id)" class="px-3 py-2.5 bg-yellow-900/30 text-yellow-500 border border-yellow-800 rounded-xl hover:bg-yellow-900/50 transition flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L14.707 11.293a1 1 0 01-.451.246l-4 1a1 1 0 01-1.213-1.213 l1-4a1 1 0 01.246-.451L16.5 3.5z"/></svg>
                            </Link>
                            <button @click="deleteAccount(account.id)" class="px-3 py-2.5 bg-red-900/30 text-red-500 border border-red-800 rounded-xl hover:bg-red-900/50 transition flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    <Link :href="route('petty_cash_accounts.create')" class="border-2 border-dashed border-gray-700 rounded-3xl flex flex-col items-center justify-center p-6 text-gray-500 hover:border-blue-500 hover:text-blue-500 hover:bg-gray-900/50 transition-all duration-300 group cursor-pointer h-full min-h-[300px]">
                        <div class="w-16 h-16 rounded-full bg-gray-800 flex items-center justify-center mb-4 group-hover:bg-blue-900/20 group-hover:scale-110 transition-all">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        </div>
                        <span class="font-bold text-lg">{{ t('create_account') || 'Nouveau Compte' }}</span>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

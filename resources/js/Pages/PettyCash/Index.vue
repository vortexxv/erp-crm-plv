<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    transactions: Array,
    accounts: Array,
    selectedAccountId: Number,
    balance: Number,
    showPersonal: Boolean,
});

const switchAccount = (id) => {
    router.get(route('petty_cash.index'), { 
        account_id: id,
        personal: props.showPersonal 
    }, { preserveState: true });
};

const togglePersonal = () => {
    router.get(route('petty_cash.index'), { 
        account_id: props.selectedAccountId,
        personal: !props.showPersonal 
    }, { preserveState: true });
};

const deleteForm = useForm({});
const deleteTx = (id) => {
    if (confirm(t('confirm_delete'))) {
        deleteForm.delete(route('petty_cash.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('petty_cash')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-semibold leading-tight text-white">
                        {{ t('petty_cash') }}
                    </h2>
                    <select 
                        @change="switchAccount($event.target.value)" 
                        :value="selectedAccountId"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                    >
                        <option :value="0">{{ t('all_accounts') || 'Tous les comptes' }}</option>
                        <option v-for="acc in accounts" :key="acc.id" :value="acc.id">{{ acc.name }}</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button
                        @click="togglePersonal"
                        class="rounded-md px-4 py-2 text-sm font-semibold shadow-sm transition"
                        :class="showPersonal ? 'bg-purple-500 text-white hover:bg-purple-400' : 'bg-gray-700 text-gray-300 hover:bg-gray-600'"
                    >
                        {{ t('all_personal') || 'Mes comptes' }}
                    </button>
                    <Link
                        :href="route('petty_cash_accounts.index')"
                        class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-600"
                    >
                        {{ t('manage_accounts') || 'Gérer les comptes' }}
                    </Link>
                    <template v-if="selectedAccountId">
                        <Link
                            :href="route('petty_cash.create', { account_id: selectedAccountId, type: 'income' })"
                            class="rounded-md bg-green-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-400"
                        >
                            {{ t('add_income') || '+ Entrée' }}
                        </Link>
                        <Link
                            :href="route('petty_cash.create', { account_id: selectedAccountId, type: 'expense' })"
                            class="rounded-md bg-red-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-400"
                        >
                            {{ t('add_expense') || '- Dépense' }}
                        </Link>
                    </template>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <!-- Balance Card -->
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800 border-l-4" :class="balance >= 0 ? 'border-green-500' : 'border-red-500'">
                    <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">{{ t('balance') }}</p>
                    <p class="text-3xl font-bold" :class="balance >= 0 ? 'text-green-500' : 'text-red-500'">{{ balance.toLocaleString() }} {{ t('currency_symbol') }}</p>
                </div>

                <!-- Transactions Table -->
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-3 pb-2">{{ t('date') }}</th>
                                        <th class="px-4 py-3 pb-2">{{ t('account') || 'Compte' }}</th>
                                        <th class="px-4 py-3 pb-2">{{ t('category') || 'Catégorie' }}</th>
                                        <th class="px-4 py-3 pb-2">{{ t('description') }}</th>
                                        <th class="px-4 py-3 pb-2">{{ t('link') || 'Lien' }}</th>
                                        <th class="px-4 py-3 pb-2">{{ t('type') }}</th>
                                        <th class="px-4 py-3 pb-2 text-right">{{ t('amount') }}</th>
                                        <th class="px-4 py-3 pb-2 text-right">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="tx in transactions" :key="tx.id" class="border-b border-gray-800 last:border-0 hover:bg-gray-900/50">
                                        <td class="px-4 py-4 whitespace-nowrap">{{ new Date(tx.date).toLocaleDateString() }}</td>
                                        <td class="px-4 py-4">{{ tx.account?.name }}</td>
                                        <td class="px-4 py-4">
                                            <span v-if="tx.category" class="text-xs text-gray-400 bg-gray-700 px-2 py-0.5 rounded uppercase">
                                                {{ t(tx.category) || tx.category }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 min-w-[200px]">
                                            <p class="font-medium text-white">{{ tx.description }}</p>
                                            <p class="text-xs text-gray-400">{{ tx.user?.name }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div v-if="tx.sales_order_id" class="flex flex-col">
                                                <span class="text-xs font-semibold text-blue-400 uppercase">SO #{{ tx.sales_order_id }}</span>
                                                <span class="text-[10px] text-gray-400 truncate max-w-[150px]">{{ tx.sales_order?.client?.company_name }}</span>
                                            </div>
                                            <div v-if="tx.manufacturing_order_id" class="flex flex-col">
                                                <span class="text-xs font-semibold text-purple-400 uppercase">MO #{{ tx.manufacturing_order_id }}</span>
                                            </div>
                                            <span v-if="!tx.sales_order_id && !tx.manufacturing_order_id" class="text-gray-400">-</span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider" :class="tx.type === 'income' ? 'bg-green-700 text-green-300' : 'bg-red-700 text-red-300'">
                                                {{ t(tx.type) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-right font-bold" :class="tx.type === 'income' ? 'text-green-500' : 'text-red-500'">
                                            {{ tx.type === 'income' ? '+' : '-' }}{{ tx.amount.toLocaleString() }}
                                        </td>
                                        <td class="px-4 py-4 text-right">
                                            <button @click="deleteTx(tx.id)" class="text-red-400 hover:text-red-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="transactions.length === 0">
                                        <td colspan="8" class="px-4 py-12 text-center text-gray-500 italic">
                                            {{ t('no_data') }}
                                        </td>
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

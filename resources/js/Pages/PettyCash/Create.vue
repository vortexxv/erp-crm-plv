<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const { t } = useTranslation();

const props = defineProps({
    accounts: Array,
    sales_orders: Array,
    manufacturing_orders: Array,
    preselected_account_id: Number,
    preselected_type: String,
    categories: Array,
});

const form = useForm({
    petty_cash_account_id: props.preselected_account_id || (props.accounts[0]?.id || ''),
    amount: '',
    type: props.preselected_type || 'expense',
    description: '',
    category: 'general',
    date: new Date().toISOString().split('T')[0],
    sales_order_id: '',
    manufacturing_order_id: '',
});

const submit = () => {
    form.post(route('petty_cash.store'));
};
</script>

<template>
    <Head :title="t('petty_cash')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-white">
                {{ t('create') }} - {{ t('petty_cash') }}
            </h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800 max-w-2xl">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel :value="t('account') || 'Compte'" />
                                    <select
                                        v-model="form.petty_cash_account_id"
                                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        required
                                    >
                                        <option value="" disabled>{{ t('select_option') }}</option>
                                        <option v-for="acc in accounts" :key="acc.id" :value="acc.id">{{ acc.name }}</option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.petty_cash_account_id" />
                                </div>

                                <div>
                                    <InputLabel :value="t('type')" />
                                    <select
                                        v-model="form.type"
                                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        required
                                    >
                                        <option value="income">{{ t('income') }}</option>
                                        <option value="expense">{{ t('expense') }}</option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.type" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel :value="t('amount')" />
                                    <input
                                        v-model="form.amount"
                                        type="number"
                                        step="0.01"
                                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        required
                                    />
                                    <InputError class="mt-2" :message="form.errors.amount" />
                                </div>

                                <div>
                                    <InputLabel :value="t('date')" />
                                    <input
                                        v-model="form.date"
                                        type="date"
                                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        required
                                    />
                                    <InputError class="mt-2" :message="form.errors.date" />
                                </div>
                            </div>

                            <div>
                                <InputLabel :value="t('category') || 'Catégorie'" />
                                <select
                                    v-model="form.category"
                                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                >
                                    <option v-for="cat in categories" :key="cat" :value="cat">{{ t(cat) || cat }}</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.category" />
                            </div>

                            <div>
                                <InputLabel :value="t('description')" />
                                <input
                                    v-model="form.description"
                                    type="text"
                                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                    required
                                />
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div class="border-t border-gray-800 pt-6">
                                <h3 class="text-sm font-medium text-gray-400 mb-4">{{ t('link_optional') || 'Lien optionnel' }}</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <InputLabel :value="t('sales_order') || 'Commande Client'" />
                                        <select
                                            v-model="form.sales_order_id"
                                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        >
                                            <option value="">{{ t('none') || 'Aucun' }}</option>
                                            <option v-for="so in sales_orders" :key="so.id" :value="so.id">
                                                SO #{{ so.id }} - {{ so.client?.company_name }}
                                            </option>
                                        </select>
                                        <InputError class="mt-2" :message="form.errors.sales_order_id" />
                                    </div>

                                    <div>
                                        <InputLabel :value="t('manufacturing_order') || 'Ordre de Production'" />
                                        <select
                                            v-model="form.manufacturing_order_id"
                                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                        >
                                            <option value="">{{ t('none') || 'Aucun' }}</option>
                                            <option v-for="mo in manufacturing_orders" :key="mo.id" :value="mo.id">
                                                MO #{{ mo.id }} (SO #{{ mo.sales_order_id }})
                                            </option>
                                        </select>
                                        <InputError class="mt-2" :message="form.errors.manufacturing_order_id" />
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end border-t border-gray-800 pt-6">
                                <PrimaryButton :disabled="form.processing">{{ t('save') }}</PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

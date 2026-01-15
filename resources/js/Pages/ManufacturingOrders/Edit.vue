<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import { computed } from 'vue';

const { t } = useTranslation();

const props = defineProps({
    order: Object,
    products: Array,
    accounts: Array,
});

const form = useForm({
    due_date: props.order.due_date,
    status: props.order.status,
});

const consumptionForm = useForm({
    product_id: '',
    quantity: 1,
    notes: '',
});

const expenseForm = useForm({
    petty_cash_account_id: '',
    amount: '',
    description: '',
});

const submit = () => {
    form.put(route('manufacturing_orders.update', props.order.id));
};

const logConsumption = () => {
    consumptionForm.post(route('manufacturing_orders.consumption', props.order.id), {
        onSuccess: () => {
            consumptionForm.reset();
        }
    });
};

const logExpense = () => {
    expenseForm.post(route('manufacturing_orders.storeExpense', props.order.id), {
        onSuccess: () => {
            expenseForm.reset();
        }
    });
};

const formatPrice = (val) => Number(val).toFixed(2);

const totalMaterialCost = computed(() => {
    return props.order.consumptions.reduce((sum, c) => {
        const price = c.product ? Number(c.product.price) : 0;
        return sum + (c.quantity * price);
    }, 0);
});

const totalExpenses = computed(() => {
    return props.order.expenses ? props.order.expenses.reduce((sum, e) => sum + Number(e.amount), 0) : 0;
});

const grandTotal = computed(() => {
    return totalMaterialCost.value + totalExpenses.value;
});
</script>

<template>
    <Head :title="t('production') + ' #' + order.id" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl leading-tight text-white">
                    {{ t('edit') }} MO #{{ order.id }}
                </h2>
                <div class="text-emerald-400 font-bold text-lg">
                    Coût Total: {{ formatPrice(grandTotal) }} DZD
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- KPI CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800 flex flex-col justify-between">
                        <span class="text-gray-400 text-sm uppercase font-bold">{{ t('material_cost') }}</span>
                        <div class="text-3xl font-bold text-white mt-2">{{ formatPrice(totalMaterialCost) }} <span class="text-sm text-gray-500">DZD</span></div>
                    </div>
                    <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800 flex flex-col justify-between">
                        <span class="text-gray-400 text-sm uppercase font-bold">{{ t('expenses') }}</span>
                        <div class="text-3xl font-bold text-orange-400 mt-2">{{ formatPrice(totalExpenses) }} <span class="text-sm text-gray-500">DZD</span></div>
                    </div>
                    <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800 flex flex-col justify-between">
                        <span class="text-gray-400 text-sm uppercase font-bold">Total Projet</span>
                        <div class="text-3xl font-bold text-emerald-400 mt-2">{{ formatPrice(grandTotal) }} <span class="text-sm text-gray-500">DZD</span></div>
                    </div>
                </div>

                <!-- Main Order Info & Status -->
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-800/50 p-6 rounded-2xl border border-gray-700/50">
                            <div>
                                <p class="text-sm font-medium text-gray-400 mb-1">{{ t('sales_orders') }}</p>
                                <p class="text-lg font-bold text-white">#{{ order.sales_order_id }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-400 mb-1">{{ t('client') }}</p>
                                <p class="text-lg font-bold text-white">{{ order.sales_order?.client?.company_name || '-' }}</p>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-2">{{ t('due_date') }}</label>
                                    <input type="date" v-model="form.due_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-2">{{ t('status') }}</label>
                                    <select v-model="form.status" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 transition-all text-sm text-white">
                                        <option value="draft">{{ t('draft') }}</option>
                                        <option value="in_progress">{{ t('in_progress') }}</option>
                                        <option value="done">{{ t('done') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-6 border-t border-gray-800">
                                <Link :href="route('manufacturing_orders.index')" class="text-gray-400 hover:text-white hover:underline px-4 py-2 transition-colors">
                                    {{ t('cancel') }}
                                </Link>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-lg shadow-blue-900/40" :disabled="form.processing">
                                    {{ t('update') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Two Column Layout for Consumption and Expenses -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <!-- Material Consumption Section -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <div class="text-white">
                            <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                {{ t('consumption_logs') || 'Matières Consommées' }}
                            </h3>

                            <!-- Add Consumption Form Removed -->

                            <!-- Consumption History -->
                            <div class="overflow-hidden rounded-xl border border-gray-700">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-800">
                                        <tr>
                                            <th class="px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('product') }}</th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('qty') }}</th>
                                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Coût</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-700">
                                        <tr v-for="log in order.consumptions" :key="log.id" class="bg-gray-800/50 hover:bg-gray-800 transition-colors">
                                            <td class="px-4 py-3 text-sm text-white font-medium">{{ log.product?.name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-300 text-center">{{ log.quantity }}</td>
                                            <td class="px-4 py-3 text-sm text-emerald-400 font-bold text-right">
                                                {{ formatPrice(log.quantity * (log.product?.price || 0)) }}
                                            </td>
                                        </tr>
                                        <tr v-if="order.consumptions.length === 0">
                                            <td colspan="3" class="px-4 py-8 text-center text-gray-500 italic">
                                                {{ t('no_data') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Expenses Section -->
                    <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                        <div class="text-white">
                            <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                                Dépenses / Autres Achats
                            </h3>

                            <!-- Add Expense Form Removed -->

                            <!-- Expenses History -->
                            <div class="overflow-hidden rounded-xl border border-gray-700">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-800">
                                        <tr>
                                            <th class="px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Description</th>
                                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-700">
                                        <tr v-for="exp in order.expenses" :key="exp.id" class="bg-gray-800/50 hover:bg-gray-800 transition-colors">
                                            <td class="px-4 py-3 text-sm text-white font-medium">
                                                {{ exp.description }}<br>
                                                <span class="text-xs text-gray-500">{{ new Date(exp.date).toLocaleDateString() }}</span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-orange-400 font-bold text-right">
                                                {{ formatPrice(exp.amount) }}
                                            </td>
                                        </tr>
                                        <tr v-if="!order.expenses || order.expenses.length === 0">
                                            <td colspan="2" class="px-4 py-8 text-center text-gray-500 italic">
                                                Aucune dépense
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

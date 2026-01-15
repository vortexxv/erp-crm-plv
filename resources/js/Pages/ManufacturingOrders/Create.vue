<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    salesOrders: Array,
    sourceSalesOrder: Object
});

const form = useForm({
    sales_order_id: '',
    due_date: '',
    status: 'draft',
});

onMounted(() => {
    if (props.sourceSalesOrder) {
        form.sales_order_id = props.sourceSalesOrder.id;
    }
});

const submit = () => {
    form.post(route('manufacturing_orders.store'));
};
</script>

<template>
    <Head :title="t('create_mo')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('create_mo') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div v-if="sourceSalesOrder" class="mb-4 bg-blue-900/20 text-blue-300 p-4 rounded-xl border border-blue-500/30">
                            {{ t('creating_mo_for_so') }} #{{ sourceSalesOrder.id }} ({{ sourceSalesOrder.client?.company_name }})
                        </div>
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('sales_orders') }}</label>
                                    <select v-model="form.sales_order_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required>
                                        <option value="" disabled>{{ t('select_sales_order') }}</option>
                                        <option v-for="so in salesOrders" :key="so.id" :value="so.id">
                                            #{{ so.id }} - {{ so.client?.company_name }} ({{ so.total }} {{ t('currency_symbol') }})
                                        </option>
                                        <option v-if="sourceSalesOrder" :value="sourceSalesOrder.id">
                                            #{{ sourceSalesOrder.id }} - {{ sourceSalesOrder.client?.company_name }}
                                        </option>
                                    </select>
                                    <div v-if="form.errors.sales_order_id" class="text-red-500 text-sm mt-1">{{ form.errors.sales_order_id }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('due_date') }}</label>
                                    <input type="date" v-model="form.due_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                    <div v-if="form.errors.due_date" class="text-red-500 text-sm mt-1">{{ form.errors.due_date }}</div>
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4 border-t border-gray-800">
                                <Link :href="route('manufacturing_orders.index')" class="text-gray-400 hover:underline px-4 py-2">{{ t('cancel') }}</Link>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40" :disabled="form.processing">{{ t('create_mo_button') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

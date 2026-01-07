<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const { t } = useTranslation();

const props = defineProps({
    order: Object,
    products: Array,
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
</script>

<template>
    <Head :title="t('production') + ' #' + order.id" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ t('edit') }} MO #{{ order.id }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Main Form -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg">
                            <div>
                                <p class="text-sm text-gray-500">{{ t('sales_orders') }}</p>
                                <p class="font-bold">#{{ order.sales_order_id }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">{{ t('client') }}</p>
                                <p class="font-bold">{{ order.sales_order?.client?.company_name }}</p>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel :value="t('due_date')" />
                                    <TextInput type="date" v-model="form.due_date" class="mt-1 block w-full" />
                                </div>
                                <div>
                                    <InputLabel :value="t('status')" />
                                    <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                                        <option value="draft">{{ t('draft') }}</option>
                                        <option value="in_progress">{{ t('in_progress') }}</option>
                                        <option value="done">{{ t('done') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4 border-t dark:border-gray-700">
                                <Link :href="route('manufacturing_orders.index')" class="text-gray-600 dark:text-gray-400 hover:underline px-4 py-2">
                                    {{ t('cancel') }}
                                </Link>
                                <PrimaryButton :disabled="form.processing">
                                    {{ t('update') }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Material Consumption Section -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold mb-4 border-b dark:border-gray-700 pb-2">
                            {{ t('consumption_logs') || 'Consommation Matières' }}
                        </h3>

                        <!-- Add Consumption Form -->
                        <form @submit.prevent="logConsumption" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 items-end bg-blue-50/50 dark:bg-blue-900/10 p-4 rounded-lg border border-blue-100 dark:border-blue-900/30">
                            <div class="md:col-span-2">
                                <InputLabel :value="t('product')" />
                                <select v-model="consumptionForm.product_id" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-700" required>
                                    <option value="">{{ t('select_option') }}</option>
                                    <option v-for="p in products" :key="p.id" :value="p.id">
                                        {{ p.name }} ({{ p.sku }})
                                    </option>
                                </select>
                            </div>
                            <div>
                                <InputLabel :value="t('quantity')" />
                                <TextInput type="number" v-model="consumptionForm.quantity" class="mt-1 block w-full" required />
                            </div>
                            <div>
                                <PrimaryButton class="w-full text-center justify-center">{{ t('save') }}</PrimaryButton>
                            </div>
                        </form>

                        <!-- Consumption History -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b dark:border-gray-700">
                                        <th class="py-2">{{ t('product') }}</th>
                                        <th class="py-2 text-center">{{ t('quantity') }}</th>
                                        <th class="py-2">{{ t('date') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="log in order.consumptions" :key="log.id" class="border-b dark:border-gray-700 last:border-0">
                                        <td class="py-3 font-medium">{{ log.product?.name }}</td>
                                        <td class="py-3 text-center">{{ log.quantity }}</td>
                                        <td class="py-3 text-gray-500">{{ new Date(log.created_at).toLocaleDateString() }}</td>
                                    </tr>
                                    <tr v-if="order.consumptions.length === 0">
                                        <td colspan="3" class="py-4 text-center text-gray-400 italic">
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

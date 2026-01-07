<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const { t } = useTranslation();

defineProps({
    salesOrders: Array,
});

const form = useForm({
    sales_order_id: '',
    date: new Date().toISOString().split('T')[0],
    status: 'scheduled',
    technician_name: '',
    address: '',
    notes: '',
});

const submit = () => {
    form.post(route('interventions.store'));
};
</script>

<template>
    <Head :title="t('interventions') || 'Interventions'" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                {{ t('create') }} - {{ t('interventions') || 'Intervention' }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel :value="t('sales_orders')" />
                            <select
                                v-model="form.sales_order_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-700"
                                required
                            >
                                <option value="">{{ t('select_option') }}</option>
                                <option v-for="so in salesOrders" :key="so.id" :value="so.id">
                                    #{{ so.id }} - {{ so.client?.company_name }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.sales_order_id" />
                        </div>

                        <div>
                            <InputLabel :value="t('status')" />
                            <select
                                v-model="form.status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-700"
                            >
                                <option value="scheduled">{{ t('scheduled') || 'Scheduled' }}</option>
                                <option value="in_progress">{{ t('in_progress') }}</option>
                                <option value="completed">{{ t('completed') || 'Completed' }}</option>
                                <option value="cancelled">{{ t('cancelled') }}</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.status" />
                        </div>

                        <div>
                            <InputLabel :value="t('date')" />
                            <TextInput
                                v-model="form.date"
                                type="date"
                                class="mt-1 block w-full"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.date" />
                        </div>

                        <div>
                            <InputLabel :value="t('technician') || 'Technician'" />
                            <TextInput
                                v-model="form.technician_name"
                                type="text"
                                class="mt-1 block w-full"
                            />
                            <InputError class="mt-2" :message="form.errors.technician_name" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel :value="t('address')" />
                            <TextInput
                                v-model="form.address"
                                type="text"
                                class="mt-1 block w-full"
                            />
                            <InputError class="mt-2" :message="form.errors.address" />
                        </div>

                        <div class="md:col-span-2">
                            <InputLabel :value="t('notes')" />
                            <textarea
                                v-model="form.notes"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-900 dark:border-gray-700"
                                rows="3"
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.notes" />
                        </div>

                        <div class="md:col-span-2">
                            <PrimaryButton :disabled="form.processing">{{ t('save') }}</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

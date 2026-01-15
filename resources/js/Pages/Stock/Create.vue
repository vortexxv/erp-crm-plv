<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    products: Array,
});

const form = useForm({
    product_id: '',
    quantity: 1,
    type: 'in',
    reference: '',
    notes: '',
});

const submit = () => {
    form.post(route('stock.store'));
};
</script>

<template>
    <Head :title="t('new_stock_movement')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('new_stock_movement') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8 max-w-2xl">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('product') }}</label>
                                <select v-model="form.product_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required>
                                    <option value="" disabled>{{ t('select_product') }}</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                                </select>
                                <div v-if="form.errors.product_id" class="text-red-500 text-sm mt-1">{{ form.errors.product_id }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('type') }}</label>
                                <select v-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white">
                                    <option value="in">{{ t('entry_in') }}</option>
                                    <option value="out">{{ t('exit_out') }}</option>
                                    <option value="adjustment">{{ t('adjustment') }}</option>
                                </select>
                                <div v-if="form.errors.type" class="text-red-500 text-sm mt-1">{{ form.errors.type }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('quantity') }}</label>
                                <input type="number" v-model="form.quantity" min="1" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required />
                                <div v-if="form.errors.quantity" class="text-red-500 text-sm mt-1">{{ form.errors.quantity }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('reference_optional') }}</label>
                                <input type="text" v-model="form.reference" :placeholder="t('reference_placeholder')" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                <div v-if="form.errors.reference" class="text-red-500 text-sm mt-1">{{ form.errors.reference }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('notes_optional') }}</label>
                                <textarea v-model="form.notes" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"></textarea>
                                <div v-if="form.errors.notes" class="text-red-500 text-sm mt-1">{{ form.errors.notes }}</div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4 border-t border-gray-800">
                                <Link :href="route('stock.index')" class="text-gray-400 hover:underline px-4 py-2">{{ t('cancel') }}</Link>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40" :disabled="form.processing">{{ t('record_movement_button') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

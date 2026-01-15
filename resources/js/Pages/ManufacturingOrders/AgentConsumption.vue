<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import { ref } from 'vue';

const { t } = useTranslation();

const props = defineProps({
    orders: Array,
    products: Array,
});

const form = useForm({
    manufacturing_order_id: '',
    product_id: '',
    quantity: 1,
    notes: '',
});

const submit = () => {
    form.post(route('manufacturing_orders.agent.store'), {
        onSuccess: () => {
            form.reset('product_id', 'quantity', 'notes');
            // Keep selected OF for ease of use
            alert(t('saved_successfully') || 'Consommation enregistrée !');
        }
    });
};
</script>

<template>
    <Head :title="t('agent_consumption') || 'Atelier - Saisie Consommation'" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">
                {{ t('agent_consumption') || 'Atelier - Saisie Consommation' }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800 shadow-2xl">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-8">
                            
                            <!-- Select OF -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">
                                    {{ t('manufacturing_order') || 'Ordre de Fabrication (OF)' }}
                                </label>
                                <select v-model="form.manufacturing_order_id" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-4 text-lg focus:outline-none focus:border-blue-500 transition-all text-white" required>
                                    <option value="" disabled>{{ t('select_option') }}</option>
                                    <option v-for="order in orders" :key="order.id" :value="order.id">
                                        OF #{{ order.id }} - {{ order.sales_order?.client?.company_name || 'Client Inconnu' }}
                                        ({{ new Date(order.created_at).toLocaleDateString() }})
                                    </option>
                                </select>
                            </div>

                            <div class="border-t border-gray-800 my-6"></div>

                            <!-- Product & Qty -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">
                                    {{ t('product') || 'Produit / Matière' }}
                                </label>
                                <select v-model="form.product_id" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-4 text-lg focus:outline-none focus:border-emerald-500 transition-all text-white" required>
                                    <option value="" disabled>{{ t('select_option') }}</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }} ({{ product.sku || '-' }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">
                                    {{ t('quantity') || 'Quantité Consommée' }}
                                </label>
                                <input type="number" v-model="form.quantity" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-4 text-2xl font-bold text-center focus:outline-none focus:border-emerald-500 transition-all text-white" required min="1" />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">
                                    {{ t('notes') || 'Notes (Optionnel)' }}
                                </label>
                                <textarea v-model="form.notes" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 transition-all text-white" placeholder="Remarques..."></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-5 rounded-2xl text-xl shadow-lg shadow-emerald-900/40 transform active:scale-95 transition-all" :disabled="form.processing">
                                    {{ form.processing ? 'Enregistrement...' : (t('confirm_consumption') || 'ENREGISTRER CONSOMMATION') }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

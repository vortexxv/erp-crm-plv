<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    clients: Array,
    products: Array,
    salesOrders: Array,
    sourceSalesOrder: Object,
    sourceQuotation: Object,
    nextNumber: String,
    type: String
});

const form = useForm({
    client_id: '',
    sales_order_id: '',
    due_date: '',
    has_vat: true,
    type: props.type || 'invoice',
    number: props.nextNumber, 
    lines: [
        // Lines will be added here
    ],
});

// New line input
const newLine = ref({
    product_id: '',
    description: '',
    quantity: 1,
    unit_price: 0,
    price_type: 'client', // client, subcontractor
});

const resetNewLine = () => {
    newLine.value = {
        product_id: '',
        description: '',
        quantity: 1,
        unit_price: 0,
        price_type: 'client',
    };
};

const onMountedLogic = () => {
    if (props.sourceSalesOrder && props.sourceSalesOrder.lines) {
        form.client_id = props.sourceSalesOrder.client_id;
        form.sales_order_id = props.sourceSalesOrder.id;
        form.has_vat = !!props.sourceSalesOrder.has_vat;
        form.lines = props.sourceSalesOrder.lines.map(line => ({
            product_id: line.product_id,
            description: line.description || '',
            quantity: Math.max(1, Number(line.quantity) || 1),
            unit_price: Number(line.unit_price || 0),
            price_type: 'client' 
        }));
    } else if (props.sourceQuotation && props.sourceQuotation.lines) {
        form.client_id = props.sourceQuotation.client_id;
        form.has_vat = !!props.sourceQuotation.has_vat;
        form.lines = props.sourceQuotation.lines.map(line => ({
            product_id: line.product_id,
            description: line.description || '',
            quantity: Math.max(1, Number(line.quantity) || 1),
            unit_price: Number(line.unit_price || 0),
            price_type: 'client'
        }));
    }
};

onMounted(onMountedLogic);

const addLine = () => {
    if (!newLine.value.description && !newLine.value.product_id) return;

    form.lines.push({ 
        product_id: newLine.value.product_id, 
        description: newLine.value.description, 
        quantity: newLine.value.quantity, 
        unit_price: newLine.value.unit_price 
    });
    
    resetNewLine();
};

const removeLine = (index) => {
    form.lines.splice(index, 1);
};

const onNewProductChange = () => {
    const product = props.products.find(p => p.id == newLine.value.product_id);
    if (product) {
        newLine.value.description = product.name;
        if (newLine.value.price_type === 'subcontractor') {
             newLine.value.unit_price = Number(product.subcontractor_price || 0);
        } else {
             newLine.value.unit_price = Number(product.price);
        }
    }
};

const onPriceTypeChange = () => {
     const product = props.products.find(p => p.id == newLine.value.product_id);
     if (product) {
        if (newLine.value.price_type === 'subcontractor') {
             newLine.value.unit_price = Number(product.subcontractor_price || 0);
        } else {
             newLine.value.unit_price = Number(product.price);
        }
     }
};

const computedNewLineTotal = () => {
    return (newLine.value.quantity * newLine.value.unit_price).toFixed(2);
};

const submit = () => {
    form.post(route('invoices.store'));
};
</script>

<template>
    <Head :title="t('create_invoice')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('create_invoice') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <!-- Global Error Alert -->
                        <div v-if="Object.keys(form.errors).length > 0" class="mb-6 bg-red-900/30 border border-red-500/50 rounded-xl p-4 flex items-start gap-3">
                            <span class="text-red-400 text-xl">⚠️</span>
                            <div>
                                <h4 class="font-bold text-red-400 mb-1">{{ t('form_errors') || 'Erreurs dans le formulaire' }}</h4>
                                <ul class="list-disc list-inside text-sm text-red-300">
                                    <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-4 bg-gray-800 p-4 rounded-xl border border-gray-700 flex flex-col md:flex-row gap-4 items-center justify-between">
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-400 mb-1">{{ t('invoice_number') }}</label>
                                <input type="text" v-model="form.number" class="w-full bg-gray-900 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white font-bold" :class="{'border-red-500': form.errors.number}" />
                                <p v-if="form.errors.number" class="text-red-500 text-xs mt-1">{{ form.errors.number }}</p>
                            </div>
                            <div class="text-sm text-gray-500 italic">
                                {{ t('next_number_auto') || 'Automatique : ' + nextNumber }}
                            </div>
                        </div>
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('client') }}</label>
                                    <select v-model="form.client_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" :class="{'border-red-500': form.errors.client_id}" required>
                                        <option value="" disabled>{{ t('select_option') }}</option>
                                        <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.company_name }}</option>
                                    </select>
                                    <div v-if="form.errors.client_id" class="text-red-500 text-sm mt-1">{{ form.errors.client_id }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Type de Document</label>
                                    <select v-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white">
                                        <option value="invoice">Facture</option>
                                        <option value="delivery_note">Bon de Livraison (BL)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('due_date') }}</label>
                                    <input type="date" v-model="form.due_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                </div>
                                <div class="flex items-end pb-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" v-model="form.has_vat" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        <span class="ml-3 text-sm font-medium text-gray-300">Appliquer TVA (19%)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- ADD NEW LINE - Single Input Row -->
                            <div class="mt-8">
                                <h3 class="text-lg font-bold mb-4 text-white flex items-center gap-2">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                    {{ t('add_line') }}
                                </h3>
                                <div class="bg-gradient-to-r from-emerald-900/30 to-gray-800 p-4 rounded-xl border border-emerald-700/50">
                                    <div class="grid grid-cols-12 gap-3 items-end">
                                        <!-- Price Type Selector -->
                                        <div class="col-span-12 flex gap-4 mb-2">
                                            <div class="flex items-center">
                                                <input type="radio" id="price_client" value="client" v-model="newLine.price_type" @change="onPriceTypeChange" class="w-4 h-4 text-emerald-600 bg-gray-700 border-gray-600 focus:ring-emerald-500">
                                                <label for="price_client" class="ml-2 text-sm font-medium text-gray-300">Prix Client Final</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="radio" id="price_subcontractor" value="subcontractor" v-model="newLine.price_type" @change="onPriceTypeChange" class="w-4 h-4 text-emerald-600 bg-gray-700 border-gray-600 focus:ring-emerald-500">
                                                <label for="price_subcontractor" class="ml-2 text-sm font-medium text-gray-300">Prix Sous-traitant</label>
                                            </div>
                                        </div>

                                        <!-- Product Select -->
                                        <div class="col-span-12 md:col-span-3">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">{{ t('product') }}</label>
                                            <select v-model="newLine.product_id" @change="onNewProductChange" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all text-white">
                                                <option value="">{{ t('custom_item') }}</option>
                                                <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Description -->
                                        <div class="col-span-12 md:col-span-3">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">{{ t('description') }}</label>
                                            <input type="text" v-model="newLine.description" :placeholder="t('description')" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all text-white" />
                                        </div>

                                        <!-- Qty -->
                                        <div class="col-span-4 md:col-span-1">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">{{ t('quantity') }}</label>
                                            <input type="number" v-model="newLine.quantity" min="1" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all text-white text-center" />
                                        </div>

                                        <!-- Unit Price -->
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">{{ t('unit_price') }}</label>
                                            <input type="number" v-model="newLine.unit_price" step="0.01" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all text-white text-right" />
                                        </div>

                                        <!-- Preview Total -->
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">{{ t('total') }}</label>
                                            <div class="w-full text-sm bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2.5 text-emerald-400 font-bold text-right">
                                                {{ computedNewLineTotal() }}
                                            </div>
                                        </div>

                                        <!-- Add Button -->
                                        <div class="col-span-12 md:col-span-1">
                                            <button type="button" @click="addLine" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-4 rounded-lg transition-all shadow-lg shadow-emerald-900/40 flex items-center justify-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- LINES TABLE -->
                            <div class="mt-8">
                                <h3 class="text-lg font-bold mb-4 text-white flex items-center gap-2">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    {{ t('items') }} 
                                    <span class="text-sm font-normal text-gray-400">({{ form.lines.length }})</span>
                                </h3>
                                
                                <div v-if="form.lines.length === 0" class="text-center py-12 bg-gray-800/50 rounded-xl border border-gray-700 border-dashed">
                                    <p class="text-gray-500">{{ t('no_items') }}</p>
                                    <p v-if="form.errors.lines" class="text-red-500 text-sm mt-2 font-bold">{{ t('lines_required_error') || 'Veuillez ajouter au moins une ligne.' }}</p>
                                </div>

                                <div v-else class="overflow-hidden rounded-xl border border-gray-700">
                                    <table class="w-full">
                                        <thead class="bg-gray-800">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">#</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">{{ t('description') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase">{{ t('quantity') }}</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase">{{ t('unit_price') }}</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase">{{ t('total') }}</th>
                                                <th class="px-4 py-3 w-16"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-700">
                                            <tr v-for="(line, index) in form.lines" :key="index" class="bg-gray-800/50 hover:bg-gray-800 transition-colors">
                                                <td class="px-4 py-3 text-sm text-gray-500">{{ index + 1 }}</td>
                                                <td class="px-4 py-3 text-sm text-white font-medium">{{ line.description || '-' }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-300 text-center">{{ line.quantity }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-300 text-right">{{ Number(line.unit_price).toFixed(2) }}</td>
                                                <td class="px-4 py-3 text-sm text-blue-400 font-bold text-right">{{ (line.quantity * line.unit_price).toFixed(2) }}</td>
                                                <td class="px-4 py-3 text-center">
                                                    <button type="button" @click="removeLine(index)" class="text-red-400 hover:text-red-300 hover:bg-red-900/30 p-1.5 rounded-lg">X</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-800">
                                <div class="text-xl font-bold">
                                    {{ t('total') }} {{ form.has_vat ? 'TTC' : 'HT' }}: {{ (form.lines.reduce((acc, line) => acc + (line.quantity * line.unit_price), 0) * (form.has_vat ? 1.19 : 1)).toFixed(2) }} {{ t('currency_symbol') }}
                                </div>
                                <div class="flex gap-4">
                                    <Link :href="route('invoices.index')" class="text-gray-400 hover:underline px-4 py-2">{{ t('cancel') }}</Link>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40" :disabled="form.processing">{{ t('create_invoice_button') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

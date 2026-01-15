<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import { ref } from 'vue';

const { t } = useTranslation();

const props = defineProps({
    quotation: Object,
    clients: Array,
    products: Array,
});

const form = useForm({
    client_id: props.quotation.client_id,
    valid_until: props.quotation.valid_until,
    has_vat: !!props.quotation.has_vat,
    status: props.quotation.status,
    lines: props.quotation.lines.map(line => ({
        product_id: line.product_id,
        description: line.description,
        quantity: line.quantity,
        unit_price: line.unit_price,
        total_price: line.total_price
    })),
});

// New line input form (single row that resets)
const newLine = ref({
    product_id: '',
    description: '',
    quantity: 1,
    unit_price: 0,
    price_type: 'client',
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

const addLine = () => {
    if (!newLine.value.description && !newLine.value.product_id) return;
    
    form.lines.push({
        product_id: newLine.value.product_id,
        description: newLine.value.description,
        quantity: newLine.value.quantity,
        unit_price: newLine.value.unit_price,
        total_price: newLine.value.quantity * newLine.value.unit_price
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
    form.put(route('quotations.update', props.quotation.id));
};
</script>

<template>
    <Head :title="t('edit_quotation')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('edit_quotation') }} #{{ quotation.id }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Header Info -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('client') }}</label>
                                    <select v-model="form.client_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required>
                                        <option value="" disabled>{{ t('select_option') }}</option>
                                        <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.company_name }}</option>
                                    </select>
                                    <div v-if="form.errors.client_id" class="text-red-500 text-sm mt-1">{{ form.errors.client_id }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('valid_until') }}</label>
                                    <input type="date" v-model="form.valid_until" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                </div>
                                <div class="flex items-end pb-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" v-model="form.has_vat" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-800 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        <span class="ml-3 text-sm font-medium text-gray-300">Appliquer TVA (19%)</span>
                                    </label>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">{{ t('status') }}</label>
                                    <select v-model="form.status" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white">
                                        <option value="draft">{{ t('draft') }}</option>
                                        <option value="sent">{{ t('sent') }}</option>
                                        <option value="accepted">{{ t('accepted') }}</option>
                                        <option value="rejected">{{ t('rejected') }}</option>
                                    </select>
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

                            <!-- LINES TABLE - Clean Display -->
                            <div class="mt-8">
                                <h3 class="text-lg font-bold mb-4 text-white flex items-center gap-2">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    {{ t('items') }} 
                                    <span class="text-sm font-normal text-gray-400">({{ form.lines.length }})</span>
                                </h3>
                                
                                <!-- Empty State -->
                                <div v-if="form.lines.length === 0" class="text-center py-12 bg-gray-800/50 rounded-xl border border-gray-700 border-dashed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="text-gray-500">{{ t('no_items') }}</p>
                                    <p class="text-gray-600 text-sm mt-1">{{ t('add_line') }}</p>
                                </div>

                                <!-- Table -->
                                <div v-else class="overflow-hidden rounded-xl border border-gray-700">
                                    <table class="w-full">
                                        <thead class="bg-gray-800">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">#</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('description') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('quantity') }}</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('unit_price') }}</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ t('total') }}</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider w-16"></th>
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
                                                    <button type="button" @click="removeLine(index)" class="text-red-400 hover:text-red-300 hover:bg-red-900/30 p-1.5 rounded-lg transition-all">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="flex justify-between items-center pt-6 border-t border-gray-800">
                                <div class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                    {{ t('total') }} {{ form.has_vat ? 'TTC' : 'HT' }}: {{ (form.lines.reduce((acc, line) => acc + (line.quantity * line.unit_price), 0) * (form.has_vat ? 1.19 : 1)).toFixed(2) }} {{ t('currency_symbol') }}
                                </div>
                                <div class="flex gap-4">
                                    <Link :href="route('quotations.index')" class="text-gray-400 hover:text-white hover:underline px-6 py-3 transition-colors">{{ t('cancel') }}</Link>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg shadow-blue-900/40" :disabled="form.processing">
                                        {{ t('update_quotation') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

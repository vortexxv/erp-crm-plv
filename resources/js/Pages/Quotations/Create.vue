<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { watch } from 'vue';

const props = defineProps({
    clients: Array,
    products: Array,
});

const form = useForm({
    client_id: '',
    valid_until: '',
    lines: [
        { product_id: '', description: '', quantity: 1, unit_price: 0, total_price: 0 }
    ],
});

const addLine = () => {
    form.lines.push({ product_id: '', description: '', quantity: 1, unit_price: 0, total_price: 0 });
};

const removeLine = (index) => {
    if (form.lines.length > 1) {
        form.lines.splice(index, 1);
    }
};

const updateLineTotal = (line) => {
    line.total_price = line.quantity * line.unit_price;
};

const onProductChange = (line) => {
    const product = props.products.find(p => p.id === line.product_id);
    if (product) {
        line.description = product.name; // Default desc
        // line.unit_price = product.price; // We keep it manual or auto-fill, let's auto-fill
        line.unit_price = Number(product.price);
        updateLineTotal(line);
    }
};

const submit = () => {
    form.post(route('quotations.store'));
};
</script>

<template>
    <Head title="Create Quotation" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Create Quotation</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Header Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Client</label>
                                    <select v-model="form.client_id" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                        <option value="" disabled>Select Client</option>
                                        <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.company_name }}</option>
                                    </select>
                                    <div v-if="form.errors.client_id" class="text-red-600 text-sm mt-1">{{ form.errors.client_id }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Valid Until</label>
                                    <input type="date" v-model="form.valid_until" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                </div>
                            </div>

                            <!-- Lines -->
                            <div class="mt-6">
                                <h3 class="text-lg font-medium mb-2">Items</h3>
                                <div class="space-y-2">
                                    <div v-for="(line, index) in form.lines" :key="index" class="flex flex-col md:flex-row gap-2 items-start md:items-center bg-gray-50 dark:bg-gray-900 p-3 rounded">
                                        <!-- Product Select -->
                                        <div class="md:w-1/4 w-full">
                                            <select v-model="line.product_id" @change="onProductChange(line)" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                <option value="">Custom Item</option>
                                                <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Description -->
                                        <div class="md:w-1/3 w-full">
                                            <input type="text" v-model="line.description" placeholder="Description" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                        </div>

                                        <!-- Qty -->
                                        <div class="w-20">
                                            <input type="number" v-model="line.quantity" @input="updateLineTotal(line)" min="1" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                        </div>

                                        <!-- Unit Price -->
                                        <div class="w-32">
                                            <input type="number" v-model="line.unit_price" @input="updateLineTotal(line)" step="0.01" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                        </div>

                                        <!-- Total -->
                                        <div class="w-32 font-bold text-right">
                                            {{ (line.quantity * line.unit_price).toFixed(2) }}
                                        </div>

                                        <!-- Remove -->
                                        <button type="button" @click="removeLine(index)" class="text-red-500 hover:text-red-700 px-2">X</button>
                                    </div>
                                </div>
                                
                                <button type="button" @click="addLine" class="mt-2 text-sm text-blue-600 hover:underline">+ Add Line</button>
                            </div>

                            <!-- Footer -->
                            <div class="flex justify-between items-center pt-4 border-t dark:border-gray-700">
                                <div class="text-xl font-bold">
                                    Total: {{ form.lines.reduce((acc, line) => acc + (line.quantity * line.unit_price), 0).toFixed(2) }} DZD
                                </div>
                                <div class="flex gap-4">
                                    <Link :href="route('quotations.index')" class="text-gray-600 dark:text-gray-400 hover:underline px-4 py-2">Cancel</Link>
                                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-500" :disabled="form.processing">Save Quotation</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

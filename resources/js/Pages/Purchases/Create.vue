<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    suppliers: Array,
    nextNumber: String,
});

const form = useForm({
    supplier_id: '',
    number: props.nextNumber,
    date: new Date().toISOString().split('T')[0],
    due_date: '',
    notes: '',
    lines: [],
});

const newLine = ref({
    description: '',
    quantity: 1,
    unit_price: 0,
});

const resetNewLine = () => {
    newLine.value = { description: '', quantity: 1, unit_price: 0 };
};

const addLine = () => {
    if (!newLine.value.description) return;
    form.lines.push({ ...newLine.value });
    resetNewLine();
};

const removeLine = (index) => {
    form.lines.splice(index, 1);
};

const computedTotal = () => {
    return form.lines.reduce((sum, line) => sum + (line.quantity * line.unit_price), 0).toFixed(2);
};

const submit = () => {
    form.post(route('purchases.store'));
};
</script>

<template>
    <Head title="Nouvelle Facture d'Achat" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Nouvelle Facture d'Achat</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <!-- Error Alert -->
                        <div v-if="Object.keys(form.errors).length > 0" class="mb-6 bg-red-900/30 border border-red-500/50 rounded-xl p-4">
                            <h4 class="font-bold text-red-400 mb-1">Erreurs</h4>
                            <ul class="list-disc list-inside text-sm text-red-300">
                                <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                            </ul>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Fournisseur *</label>
                                    <select v-model="form.supplier_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" required>
                                        <option value="" disabled>Sélectionner...</option>
                                        <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.company_name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Numéro Facture *</label>
                                    <input type="text" v-model="form.number" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Date *</label>
                                    <input type="date" v-model="form.date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Date d'Échéance</label>
                                    <input type="date" v-model="form.due_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" />
                                </div>
                            </div>

                            <!-- Add Line -->
                            <div class="mt-8">
                                <h3 class="text-lg font-bold mb-4 text-white flex items-center gap-2">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                    Ajouter Ligne
                                </h3>
                                <div class="bg-gradient-to-r from-emerald-900/30 to-gray-800 p-4 rounded-xl border border-emerald-700/50">
                                    <div class="grid grid-cols-12 gap-3 items-end">
                                        <div class="col-span-12 md:col-span-5">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">Description</label>
                                            <input type="text" v-model="newLine.description" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 text-white" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">Quantité</label>
                                            <input type="number" v-model="newLine.quantity" min="1" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 text-white text-center" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">Prix Unitaire</label>
                                            <input type="number" v-model="newLine.unit_price" step="0.01" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 focus:outline-none focus:border-emerald-500 text-white text-right" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-400 mb-1">Total</label>
                                            <div class="w-full text-sm bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2.5 text-emerald-400 font-bold text-right">
                                                {{ (newLine.quantity * newLine.unit_price).toFixed(2) }}
                                            </div>
                                        </div>
                                        <div class="col-span-12 md:col-span-1">
                                            <button type="button" @click="addLine" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-4 rounded-lg transition-all">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Lines Table -->
                            <div class="mt-6">
                                <h3 class="text-lg font-bold mb-4 text-white">Lignes ({{ form.lines.length }})</h3>
                                <div v-if="form.lines.length === 0" class="text-center py-8 bg-gray-800/50 rounded-xl border border-gray-700 border-dashed">
                                    <p class="text-gray-500">Aucune ligne ajoutée</p>
                                </div>
                                <div v-else class="overflow-hidden rounded-xl border border-gray-700">
                                    <table class="w-full">
                                        <thead class="bg-gray-800">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">#</th>
                                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Description</th>
                                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase">Qté</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase">P.U.</th>
                                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase">Total</th>
                                                <th class="px-4 py-3 w-16"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-700">
                                            <tr v-for="(line, index) in form.lines" :key="index" class="bg-gray-800/50">
                                                <td class="px-4 py-3 text-sm text-gray-500">{{ index + 1 }}</td>
                                                <td class="px-4 py-3 text-sm text-white">{{ line.description }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-300 text-center">{{ line.quantity }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-300 text-right">{{ Number(line.unit_price).toFixed(2) }}</td>
                                                <td class="px-4 py-3 text-sm text-blue-400 font-bold text-right">{{ (line.quantity * line.unit_price).toFixed(2) }}</td>
                                                <td class="px-4 py-3 text-center">
                                                    <button type="button" @click="removeLine(index)" class="text-red-400 hover:text-red-300">X</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Notes</label>
                                <textarea v-model="form.notes" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white"></textarea>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-800">
                                <div class="text-xl font-bold">
                                    Total: {{ computedTotal() }} DA
                                </div>
                                <div class="flex gap-4">
                                    <Link :href="route('purchases.index')" class="text-gray-400 hover:underline px-4 py-2">Annuler</Link>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-xl transition" :disabled="form.processing">Créer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

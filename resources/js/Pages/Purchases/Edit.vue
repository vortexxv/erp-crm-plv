<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    purchase: Object,
    suppliers: Array,
});

const form = useForm({
    supplier_id: props.purchase.supplier_id,
    date: props.purchase.date.split('T')[0],
    due_date: props.purchase.due_date ? props.purchase.due_date.split('T')[0] : '',
    paid_amount: Number(props.purchase.paid_amount),
    notes: props.purchase.notes || '',
    lines: props.purchase.lines.map(line => ({
        description: line.description,
        quantity: line.quantity,
        unit_price: Number(line.unit_price),
    })),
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

const remainingAmount = () => {
    return (parseFloat(computedTotal()) - form.paid_amount).toFixed(2);
};

const submit = () => {
    form.put(route('purchases.update', props.purchase.id));
};
</script>

<template>
    <Head title="Modifier Achat" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Modifier Achat #{{ purchase.number }}</h2>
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
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Fournisseur</label>
                                    <select v-model="form.supplier_id" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" required>
                                        <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.company_name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Numéro</label>
                                    <input type="text" :value="purchase.number" disabled class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-gray-400" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Date</label>
                                    <input type="date" v-model="form.date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Échéance</label>
                                    <input type="date" v-model="form.due_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Montant Payé</label>
                                    <input type="number" v-model="form.paid_amount" step="0.01" min="0" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 transition-all text-white" />
                                </div>
                            </div>

                            <!-- Add Line -->
                            <div class="mt-8">
                                <h3 class="text-lg font-bold mb-4 text-white">Ajouter Ligne</h3>
                                <div class="bg-gradient-to-r from-emerald-900/30 to-gray-800 p-4 rounded-xl border border-emerald-700/50">
                                    <div class="grid grid-cols-12 gap-3 items-end">
                                        <div class="col-span-12 md:col-span-5">
                                            <input type="text" v-model="newLine.description" placeholder="Description" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 text-white" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <input type="number" v-model="newLine.quantity" min="1" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-center" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <input type="number" v-model="newLine.unit_price" step="0.01" class="w-full text-sm bg-gray-800 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-right" />
                                        </div>
                                        <div class="col-span-4 md:col-span-2">
                                            <div class="w-full text-sm bg-gray-700/50 border border-gray-600 rounded-lg px-3 py-2.5 text-emerald-400 font-bold text-right">
                                                {{ (newLine.quantity * newLine.unit_price).toFixed(2) }}
                                            </div>
                                        </div>
                                        <div class="col-span-12 md:col-span-1">
                                            <button type="button" @click="addLine" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-4 rounded-lg">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Lines -->
                            <div class="mt-6">
                                <h3 class="text-lg font-bold mb-4 text-white">Lignes ({{ form.lines.length }})</h3>
                                <div v-if="form.lines.length === 0" class="text-center py-8 bg-gray-800/50 rounded-xl border border-gray-700 border-dashed">
                                    <p class="text-gray-500">Aucune ligne</p>
                                </div>
                                <div v-else class="overflow-hidden rounded-xl border border-gray-700">
                                    <table class="w-full">
                                        <thead class="bg-gray-800">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs text-gray-400">#</th>
                                                <th class="px-4 py-3 text-left text-xs text-gray-400">Description</th>
                                                <th class="px-4 py-3 text-center text-xs text-gray-400">Qté</th>
                                                <th class="px-4 py-3 text-right text-xs text-gray-400">P.U.</th>
                                                <th class="px-4 py-3 text-right text-xs text-gray-400">Total</th>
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
                                <textarea v-model="form.notes" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white"></textarea>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-800">
                                <div>
                                    <div class="text-lg">Total: <span class="font-bold">{{ computedTotal() }} DA</span></div>
                                    <div class="text-sm text-gray-400">Payé: <span class="text-green-400">{{ form.paid_amount.toFixed(2) }} DA</span></div>
                                    <div class="text-sm" :class="remainingAmount() > 0 ? 'text-red-400' : 'text-green-400'">
                                        Reste: {{ remainingAmount() }} DA
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <Link :href="route('purchases.index')" class="text-gray-400 hover:underline px-4 py-2">Annuler</Link>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-xl transition" :disabled="form.processing">Enregistrer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

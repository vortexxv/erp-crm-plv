<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    purchases: Array,
});

const statusColors = {
    draft: 'bg-gray-700 text-gray-300',
    pending: 'bg-yellow-700 text-yellow-300',
    partial: 'bg-orange-700 text-orange-300',
    paid: 'bg-green-700 text-green-300',
};

const statusLabels = {
    draft: 'Brouillon',
    pending: 'En attente',
    partial: 'Partiel',
    paid: 'Payé',
};
</script>

<template>
    <Head title="Achats" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Achats</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium text-white">Factures d'Achat</h3>
                            <Link :href="route('purchases.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                                + Nouvelle Facture
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-2">N°</th>
                                        <th class="px-4 py-2">Fournisseur</th>
                                        <th class="px-4 py-2">Date</th>
                                        <th class="px-4 py-2">Échéance</th>
                                        <th class="px-4 py-2 text-right">Total</th>
                                        <th class="px-4 py-2 text-right">Payé</th>
                                        <th class="px-4 py-2 text-right">Reste</th>
                                        <th class="px-4 py-2">Statut</th>
                                        <th class="px-4 py-2 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="purchase in purchases" :key="purchase.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 font-bold text-white">{{ purchase.number }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ purchase.supplier?.company_name }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ new Date(purchase.date).toLocaleDateString() }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ purchase.due_date ? new Date(purchase.due_date).toLocaleDateString() : '-' }}</td>
                                        <td class="px-4 py-3 text-right font-bold">{{ Number(purchase.total).toFixed(2) }} DA</td>
                                        <td class="px-4 py-3 text-right text-green-400">{{ Number(purchase.paid_amount).toFixed(2) }} DA</td>
                                        <td class="px-4 py-3 text-right" :class="(purchase.total - purchase.paid_amount) > 0 ? 'text-red-400 font-bold' : 'text-green-400'">
                                            {{ (purchase.total - purchase.paid_amount).toFixed(2) }} DA
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded uppercase" :class="statusColors[purchase.status]">
                                                {{ statusLabels[purchase.status] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-3">
                                            <Link :href="route('purchases.edit', purchase.id)" class="text-blue-400 hover:underline">
                                                Modifier
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="purchases.length === 0">
                                        <td colspan="9" class="px-4 py-8 text-center text-gray-500 italic">Aucun achat</td>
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

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    supplier: Object,
    purchases: Array,
    totalPurchased: Number,
    totalPaid: Number,
    balance: Number,
});

const statusLabels = {
    draft: 'Brouillon',
    pending: 'En attente',
    partial: 'Partiel',
    paid: 'Payé',
};
</script>

<template>
    <Head :title="'Historique - ' + supplier.company_name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('debts.index')" class="text-gray-400 hover:text-white">
                    ← Retour
                </Link>
                <h2 class="font-semibold text-xl leading-tight text-white">Historique Fournisseur: {{ supplier.company_name }}</h2>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-gray-900 rounded-xl p-4 border border-gray-800">
                        <div class="text-sm text-gray-400">Total Acheté</div>
                        <div class="text-xl font-bold text-white">{{ Number(totalPurchased).toFixed(2) }} DA</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4 border border-gray-800">
                        <div class="text-sm text-gray-400">Total Payé</div>
                        <div class="text-xl font-bold text-green-400">{{ Number(totalPaid).toFixed(2) }} DA</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4 border border-gray-800">
                        <div class="text-sm text-gray-400">Reste à Payer</div>
                        <div class="text-xl font-bold" :class="balance > 0 ? 'text-red-400' : 'text-green-400'">{{ Number(balance).toFixed(2) }} DA</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4 border border-gray-800">
                        <a :href="route('debts.supplier.download', supplier.id)" target="_blank" class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-lg transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Imprimer Situation
                        </a>
                    </div>
                </div>

                <!-- Purchase List -->
                <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800">
                    <h3 class="text-lg font-bold text-white mb-4">Factures d'Achat</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                    <th class="px-4 py-2">N°</th>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Échéance</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                    <th class="px-4 py-2 text-right">Payé</th>
                                    <th class="px-4 py-2 text-right">Reste</th>
                                    <th class="px-4 py-2">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="purchase in purchases" :key="purchase.id" class="border-b border-gray-800 hover:bg-gray-800/50">
                                    <td class="px-4 py-3 font-bold text-white">{{ purchase.number }}</td>
                                    <td class="px-4 py-3 text-gray-300">{{ new Date(purchase.date).toLocaleDateString() }}</td>
                                    <td class="px-4 py-3 text-gray-300">{{ purchase.due_date ? new Date(purchase.due_date).toLocaleDateString() : '-' }}</td>
                                    <td class="px-4 py-3 text-right font-bold">{{ Number(purchase.total).toFixed(2) }} DA</td>
                                    <td class="px-4 py-3 text-right text-green-400">{{ Number(purchase.paid_amount).toFixed(2) }} DA</td>
                                    <td class="px-4 py-3 text-right" :class="(purchase.total - purchase.paid_amount) > 0 ? 'text-red-400 font-bold' : 'text-green-400'">
                                        {{ (purchase.total - purchase.paid_amount).toFixed(2) }} DA
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded uppercase" :class="{
                                            'bg-gray-700 text-gray-300': purchase.status === 'draft',
                                            'bg-yellow-700 text-yellow-300': purchase.status === 'pending',
                                            'bg-orange-700 text-orange-300': purchase.status === 'partial',
                                            'bg-green-700 text-green-300': purchase.status === 'paid',
                                        }">
                                            {{ statusLabels[purchase.status] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-if="purchases.length === 0">
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 italic">Aucun achat</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

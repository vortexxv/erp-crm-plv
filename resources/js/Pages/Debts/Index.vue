<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    receivables: Array,
    payables: Array,
    totalReceivables: Number,
    totalPayables: Number,
});
</script>

<template>
    <Head title="Gestion des Dettes" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Gestion des Dettes</h2>
        </template>

        <div class="py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- RECEIVABLES (Clients who owe money) -->
                <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                            Qui me doit (Créances)
                        </h3>
                        <div class="text-2xl font-bold text-green-400">
                            {{ Number(totalReceivables).toFixed(2) }} DA
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div v-if="receivables.length === 0" class="text-center py-8 text-gray-500 italic">
                            Aucune créance en cours
                        </div>
                        <Link 
                            v-for="client in receivables" 
                            :key="client.id" 
                            :href="route('debts.client', client.id)"
                            class="block p-4 bg-gray-800 hover:bg-gray-700 rounded-xl transition cursor-pointer border border-gray-700/50"
                        >
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-bold text-white">{{ client.company_name }}</div>
                                    <div class="text-xs text-gray-400">Cliquer pour voir l'historique</div>
                                </div>
                                <div class="text-xl font-bold text-green-400">
                                    {{ Number(client.balance).toFixed(2) }} DA
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- PAYABLES (Suppliers to pay) -->
                <div class="bg-gray-900 rounded-3xl p-6 border border-gray-800">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                            À qui je dois (Dettes)
                        </h3>
                        <div class="text-2xl font-bold text-red-400">
                            {{ Number(totalPayables).toFixed(2) }} DA
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div v-if="payables.length === 0" class="text-center py-8 text-gray-500 italic">
                            Aucune dette en cours
                        </div>
                        <Link 
                            v-for="supplier in payables" 
                            :key="supplier.id" 
                            :href="route('debts.supplier', supplier.id)"
                            class="block p-4 bg-gray-800 hover:bg-gray-700 rounded-xl transition cursor-pointer border border-gray-700/50"
                        >
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-bold text-white">{{ supplier.company_name }}</div>
                                    <div class="text-xs text-gray-400">Cliquer pour voir l'historique</div>
                                </div>
                                <div class="text-xl font-bold text-red-400">
                                    {{ Number(supplier.balance).toFixed(2) }} DA
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="mt-8 bg-gray-900 rounded-3xl p-6 border border-gray-800">
                <h3 class="text-lg font-bold text-white mb-4">Résumé</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-green-900/30 p-4 rounded-xl border border-green-700/50">
                        <div class="text-sm text-green-400 mb-1">Total Créances</div>
                        <div class="text-2xl font-bold text-green-400">{{ Number(totalReceivables).toFixed(2) }} DA</div>
                    </div>
                    <div class="bg-red-900/30 p-4 rounded-xl border border-red-700/50">
                        <div class="text-sm text-red-400 mb-1">Total Dettes</div>
                        <div class="text-2xl font-bold text-red-400">{{ Number(totalPayables).toFixed(2) }} DA</div>
                    </div>
                    <div class="p-4 rounded-xl border" :class="(totalReceivables - totalPayables) >= 0 ? 'bg-blue-900/30 border-blue-700/50' : 'bg-orange-900/30 border-orange-700/50'">
                        <div class="text-sm mb-1" :class="(totalReceivables - totalPayables) >= 0 ? 'text-blue-400' : 'text-orange-400'">Solde Net</div>
                        <div class="text-2xl font-bold" :class="(totalReceivables - totalPayables) >= 0 ? 'text-blue-400' : 'text-orange-400'">
                            {{ (totalReceivables - totalPayables).toFixed(2) }} DA
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

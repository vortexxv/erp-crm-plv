<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    suppliers: Array,
});
</script>

<template>
    <Head title="Fournisseurs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Fournisseurs</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-medium text-white">Liste des Fournisseurs</h3>
                            <Link :href="route('suppliers.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                                + Ajouter
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="px-4 py-2">Société</th>
                                        <th class="px-4 py-2">Contact</th>
                                        <th class="px-4 py-2">Téléphone</th>
                                        <th class="px-4 py-2">Email</th>
                                        <th class="px-4 py-2 text-right">Dette</th>
                                        <th class="px-4 py-2 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="supplier in suppliers" :key="supplier.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 font-bold text-white">{{ supplier.company_name }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ supplier.contact_name || '-' }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ supplier.phone || '-' }}</td>
                                        <td class="px-4 py-3 text-gray-300">{{ supplier.email || '-' }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <span :class="supplier.debt > 0 ? 'text-red-400 font-bold' : 'text-green-400'">
                                                {{ Number(supplier.debt || 0).toFixed(2) }} DA
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center flex justify-center gap-4">
                                            <Link :href="route('suppliers.edit', supplier.id)" class="text-blue-400 hover:underline">
                                                Modifier
                                            </Link>
                                            <Link :href="route('debts.supplier', supplier.id)" class="text-purple-400 hover:underline">
                                                Historique
                                            </Link>
                                        </td>
                                    </tr>
                                    <tr v-if="suppliers.length === 0">
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500 italic">Aucun fournisseur</td>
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

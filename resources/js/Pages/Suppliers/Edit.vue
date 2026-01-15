<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    supplier: Object,
});

const form = useForm({
    company_name: props.supplier.company_name,
    contact_name: props.supplier.contact_name || '',
    email: props.supplier.email || '',
    phone: props.supplier.phone || '',
    address: props.supplier.address || '',
});

const submit = () => {
    form.put(route('suppliers.update', props.supplier.id));
};
</script>

<template>
    <Head title="Modifier Fournisseur" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">Modifier Fournisseur</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6 max-w-2xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Nom de la Société *</label>
                                <input type="text" v-model="form.company_name" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" :class="{'border-red-500': form.errors.company_name}" required />
                                <p v-if="form.errors.company_name" class="text-red-500 text-xs mt-1">{{ form.errors.company_name }}</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Nom du Contact</label>
                                    <input type="text" v-model="form.contact_name" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-1">Téléphone</label>
                                    <input type="text" v-model="form.phone" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Email</label>
                                <input type="email" v-model="form.email" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Adresse</label>
                                <textarea v-model="form.address" rows="3" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-white"></textarea>
                            </div>

                            <div class="flex justify-end gap-4 pt-4 border-t border-gray-800">
                                <Link :href="route('suppliers.index')" class="text-gray-400 hover:underline px-4 py-2">Annuler</Link>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-6 rounded-xl transition" :disabled="form.processing">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

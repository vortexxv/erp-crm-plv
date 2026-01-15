<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

defineProps({
    clients: Array,
});

const deleteClient = (id) => {
    if (confirm(t('confirm_delete'))) {
        router.delete(route('clients.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('clients')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('clients') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="flex justify-between mb-6">
                            <h3 class="text-lg font-bold mb-4 text-white">{{ t('clients') }}</h3>
                            <Link :href="route('clients.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition">
                                + {{ t('create') }}
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-gray-700">
                                        <th class="px-4 py-2">{{ t('company_name') }}</th>
                                        <th class="px-4 py-2">{{ t('contact_name') }}</th>
                                        <th class="px-4 py-2">{{ t('phone') }}</th>
                                        <th class="px-4 py-2">{{ t('email') }}</th>
                                        <th class="px-4 py-2">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="client in clients" :key="client.id" class="border-b border-gray-800 hover:bg-gray-900/50">
                                        <td class="px-4 py-3 font-medium text-white">{{ client.company_name }}</td>
                                        <td class="px-4 py-3">{{ client.contact_name || '-' }}</td>
                                        <td class="px-4 py-3">{{ client.phone || '-' }}</td>
                                        <td class="px-4 py-3">{{ client.email || '-' }}</td>
                                        <td class="px-4 py-3 flex space-x-3">
                                            <Link :href="route('clients.edit', client.id)" class="text-blue-500 hover:underline">
                                                {{ t('edit') }}
                                            </Link>
                                            <button @click="deleteClient(client.id)" class="text-red-500 hover:underline">
                                                {{ t('delete') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="clients.length === 0">
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500 italic">{{ t('no_data') }}</td>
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

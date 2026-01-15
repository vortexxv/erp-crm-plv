<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    templates: Array,
});

const deleteTemplate = (id) => {
    if (confirm(t('confirm_delete'))) {
        useForm({}).delete(route('document_templates.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('document_templates')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-white">
                    {{ t('document_templates') }}
                </h2>
                <Link :href="route('document_templates.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium">
                    {{ t('create_template') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-left">
                                                        <thead>
                                                            <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                                                <th class="pb-2">{{ t('name') }}</th>
                                                                <th class="pb-2">{{ t('type') }}</th>
                                                                <th class="pb-2">{{ t('default') }}</th>
                                                                <th class="pb-2">{{ t('actions') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-sm">
                                                            <tr v-for="template in templates" :key="template.id" class="border-b border-gray-800 last:border-0 hover:bg-gray-900/50">
                                                                <td class="py-3 font-medium text-white">{{ template.name }}</td>
                                                                <td class="py-3">{{ t(template.type) }}</td>
                                                                <td class="py-3">
                                                                    <span v-if="template.is_default" class="text-green-500">✓</span>
                                                                    <span v-else>-</span>
                                                                </td>
                                                                <td class="py-3 space-x-2">
                                                                    <Link :href="route('document_templates.edit', template.id)" class="text-blue-400 hover:text-blue-300">
                                                                        {{ t('edit') }}
                                                                    </Link>
                                                                    <button @click="deleteTemplate(template.id)" class="text-red-400 hover:text-red-300">
                                                                        {{ t('delete') }}
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            <tr v-if="templates.length === 0">
                                                                <td colspan="4" class="py-8 text-center text-gray-500">{{ t('no_templates') }}</td>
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
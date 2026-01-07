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
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    {{ t('document_templates') }}
                </h2>
                <Link :href="route('document_templates.create')" class="btn-primary">
                    {{ t('create_template') }}
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-400 border-b dark:border-gray-700">
                                        <th class="pb-2">{{ t('name') }}</th>
                                        <th class="pb-2">{{ t('type') }}</th>
                                        <th class="pb-2">{{ t('default') }}</th>
                                        <th class="pb-2">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="template in templates" :key="template.id" class="border-b dark:border-gray-700 last:border-0">
                                        <td class="py-3 font-medium">{{ template.name }}</td>
                                        <td class="py-3">{{ template.type }}</td>
                                        <td class="py-3">
                                            <span v-if="template.is_default" class="text-green-500">✓</span>
                                            <span v-else>-</span>
                                        </td>
                                        <td class="py-3 space-x-2">
                                            <Link :href="route('document_templates.edit', template.id)" class="text-blue-500 hover:text-blue-700">
                                                {{ t('edit') }}
                                            </Link>
                                            <button @click="deleteTemplate(template.id)" class="text-red-500 hover:text-red-700">
                                                {{ t('delete') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="templates.length === 0">
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            {{ t('no_templates') }}
                                        </td>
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
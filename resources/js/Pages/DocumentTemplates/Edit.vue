<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    template: Object,
});

const form = useForm({
    name: props.template.name,
    type: props.template.type,
    content: props.template.content,
    is_default: props.template.is_default,
    settings: props.template.settings || {},
});

const submit = () => {
    form.put(route('document_templates.update', props.template.id));
};
</script>

<template>
    <Head :title="t('edit_template')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                {{ t('edit_template') }}: {{ template.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('name') }}</label>
                                <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required />
                                <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('type') }}</label>
                                <select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                    <option value="invoice">{{ t('invoice') }}</option>
                                    <option value="quotation">{{ t('quotation') }}</option>
                                    <option value="sales_order">{{ t('sales_order') }}</option>
                                    <option value="delivery_note">{{ t('delivery_note') }}</option>
                                </select>
                                <div v-if="form.errors.type" class="text-red-600 text-sm mt-1">{{ form.errors.type }}</div>
                            </div>

                            <!-- Content (HTML Template) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('content') }}</label>
                                <textarea v-model="form.content" rows="10" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white font-mono text-sm"></textarea>
                                <div v-if="form.errors.content" class="text-red-600 text-sm mt-1">{{ form.errors.content }}</div>
                            </div>

                            <!-- Default Checkbox -->
                            <div class="flex items-center">
                                <input v-model="form.is_default" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                                <label class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                    {{ t('set_as_default') }}
                                </label>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end space-x-3">
                                <Link :href="route('document_templates.index')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                    {{ t('cancel') }}
                                </Link>
                                <button type="submit" :disabled="form.processing" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 disabled:opacity-50">
                                    {{ t('update') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const form = useForm({
    name: '',
    type: 'invoice',
    content: '',
    is_default: false,
    settings: {},
});

const submit = () => {
    form.post(route('document_templates.store'));
};

const preview = async () => {
    try {
        const response = await fetch(route('document_templates.preview'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                content: form.content,
                type: form.type
            })
        });
        
        if (!response.ok) throw new Error('Network response was not ok');
        
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        window.open(url, '_blank');
    } catch (error) {
        console.error('Preview error:', error);
        alert('Error generating preview. Please check console.');
    }
};
</script>

<template>
    <Head :title="t('create_template')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-white">
                {{ t('create_template') }}
            </h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('name') }}</label>
                                <input v-model="form.name" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required />
                                <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('type') }}</label>
                                <select v-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required>
                                    <option value="invoice">{{ t('invoice') }}</option>
                                    <option value="quotation">{{ t('quotation') }}</option>
                                    <option value="sales_order">{{ t('sales_order') }}</option>
                                    <option value="delivery_note">{{ t('delivery_note') }}</option>
                                </select>
                                <div v-if="form.errors.type" class="text-red-500 text-sm mt-1">{{ form.errors.type }}</div>
                            </div>

                            <!-- Content (HTML Template) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-400">{{ t('content') }}</label>
                                <textarea v-model="form.content" rows="10" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white font-mono" placeholder="<html>...</html>"></textarea>
                                <div v-if="form.errors.content" class="text-red-500 text-sm mt-1">{{ form.errors.content }}</div>
                                <p class="text-xs text-gray-400 mt-1">{{ t('template_help') }}</p>
                            </div>

                            <!-- Default Checkbox -->
                            <div class="flex items-center">
                                <input v-model="form.is_default" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                                <label class="ml-2 block text-sm text-gray-400">
                                    {{ t('set_as_default') }}
                                </label>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end space-x-3">
                                <button type="button" @click="preview" class="px-4 py-2 text-sm font-medium text-blue-400 border border-blue-400 rounded-md hover:bg-blue-400/10 transition">
                                    {{ t('preview') || 'Preview' }}
                                </button>
                                <Link :href="route('document_templates.index')" class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-700 rounded-md hover:bg-gray-600 transition">
                                    {{ t('cancel') }}
                                </Link>
                                <button type="submit" :disabled="form.processing" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-xl transition shadow-lg shadow-blue-900/40">
                                    {{ t('create') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


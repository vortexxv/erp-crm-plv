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
    <Head :title="t('edit_template')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-white">
                {{ t('editing_template_name', { name: template.name }) }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-xl">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">{{ t('name') }}</label>
                                <input v-model="form.name" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-all text-white" required />
                                <div v-if="form.errors.name" class="text-red-400 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">{{ t('type') }}</label>
                                <select v-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-all text-white" required>
                                    <option value="invoice">{{ t('invoice') }}</option>
                                    <option value="quotation">{{ t('quotation') }}</option>
                                    <option value="sales_order">{{ t('sales_order') }}</option>
                                    <option value="delivery_note">{{ t('delivery_note') }}</option>
                                </select>
                                <div v-if="form.errors.type" class="text-red-400 text-sm mt-1">{{ form.errors.type }}</div>
                            </div>

                            <!-- Content (HTML Template) -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">
                                    {{ t('content') }} (HTML + Blade)
                                </label>
                                <div class="relative">
                                    <textarea v-model="form.content" rows="20" class="w-full bg-gray-950 border border-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-all text-gray-300 font-mono text-sm leading-relaxed shadow-inner" spellcheck="false"></textarea>
                                    <div class="absolute bottom-4 right-4 text-xs text-gray-600 pointer-events-none">HTML Editor</div>
                                </div>
                                <div v-if="form.errors.content" class="text-red-400 text-sm mt-1">{{ form.errors.content }}</div>
                            </div>

                            <!-- Default Checkbox -->
                            <div class="flex items-center bg-gray-800/50 p-4 rounded-xl border border-gray-700/50">
                                <input v-model="form.is_default" type="checkbox" id="is_default" class="w-5 h-5 rounded border-gray-600 text-blue-600 focus:ring-blue-500 bg-gray-700" />
                                <label for="is_default" class="ml-3 block text-sm font-medium text-gray-300 cursor-pointer">
                                    {{ t('set_as_default') }}
                                </label>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end items-center gap-4 pt-4 border-t border-gray-800">
                                <button type="button" @click="preview" class="px-6 py-2.5 text-sm font-medium text-blue-400 border border-blue-500/30 rounded-xl hover:bg-blue-900/20 hover:border-blue-500 transition-all">
                                    {{ t('preview') || 'Prévisualiser' }}
                                </button>
                                <Link :href="route('document_templates.index')" class="px-6 py-2.5 text-sm font-medium text-gray-400 bg-gray-800 rounded-xl hover:bg-gray-700 hover:text-white transition-all">
                                    {{ t('cancel') }}
                                </Link>
                                <button type="submit" :disabled="form.processing" class="px-8 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-500 shadow-lg shadow-blue-900/40 transform active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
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
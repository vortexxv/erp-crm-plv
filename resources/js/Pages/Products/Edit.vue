<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    product: Object,
});

const form = useForm({
    name: props.product.name,
    type: props.product.type,
    price: props.product.price,
    subcontractor_price: props.product.subcontractor_price,
    description: props.product.description,
});

const submit = () => {
    form.put(route('products.update', props.product.id));
};
</script>

<template>
    <Head :title="t('edit_product')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('edit_product') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6 max-w-xl">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-400">{{ t('name') }}</label>
                                <input id="name" v-model="form.name" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required />
                                <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-400">{{ t('type') }}</label>
                                <select id="type" v-model="form.type" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white">
                                    <option value="u">{{ t('unit_u') }}</option>
                                    <option value="m2">{{ t('square_meter_m2') }}</option>
                                </select>
                                <div v-if="form.errors.type" class="text-red-500 text-sm mt-1">{{ form.errors.type }}</div>
                            </div>

                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-400">{{ t('price') }} (Final Client)</label>
                                <input id="price" v-model="form.price" type="number" step="0.01" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required />
                                <div v-if="form.errors.price" class="text-red-500 text-sm mt-1">{{ form.errors.price }}</div>
                            </div>

                            <div>
                                <label for="subcontractor_price" class="block text-sm font-medium text-gray-400">Prix Sous-traitant</label>
                                <input id="subcontractor_price" v-model="form.subcontractor_price" type="number" step="0.01" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                <div v-if="form.errors.subcontractor_price" class="text-red-500 text-sm mt-1">{{ form.errors.subcontractor_price }}</div>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-400">{{ t('description') }}</label>
                                <textarea id="description" v-model="form.description" rows="3" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"></textarea>
                                <div v-if="form.errors.description" class="text-red-500 text-sm mt-1">{{ form.errors.description }}</div>
                            </div>

                            <div class="flex items-center gap-4">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40" :disabled="form.processing">{{ t('update_product') }}</button>
                                <Link :href="route('products.index')" class="text-gray-400 hover:underline">{{ t('cancel') }}</Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

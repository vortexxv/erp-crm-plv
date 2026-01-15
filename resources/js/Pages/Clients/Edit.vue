<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    client: Object,
});

const form = useForm({
    company_name: props.client.company_name,
    contact_name: props.client.contact_name,
    email: props.client.email,
    phone: props.client.phone,
    address: props.client.address,
    rc: props.client.rc,
    nif: props.client.nif,
    nis: props.client.nis,
    code_art: props.client.code_art,
});

const submit = () => {
    form.put(route('clients.update', props.client.id));
};
</script>

<template>
    <Head :title="t('edit_client')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">{{ t('edit_client') }}</h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div>
                                    <label for="company_name" class="block text-sm font-medium text-gray-400">{{ t('company_name') }} *</label>
                                    <input id="company_name" v-model="form.company_name" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" required />
                                    <div v-if="form.errors.company_name" class="text-red-500 text-sm mt-1">{{ form.errors.company_name }}</div>
                                </div>

                                <div>
                                    <label for="contact_name" class="block text-sm font-medium text-gray-400">{{ t('contact_name') }}</label>
                                    <input id="contact_name" v-model="form.contact_name" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                    <div v-if="form.errors.contact_name" class="text-red-500 text-sm mt-1">{{ form.errors.contact_name }}</div>
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-400">{{ t('email') }}</label>
                                    <input id="email" v-model="form.email" type="email" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                    <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-400">{{ t('phone') }}</label>
                                    <input id="phone" v-model="form.phone" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                    <div v-if="form.errors.phone" class="text-red-500 text-sm mt-1">{{ form.errors.phone }}</div>
                                </div>
                            </div>

                            <!-- Right Column (Fiscal Info) -->
                            <div class="space-y-6">
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-400">{{ t('address') }}</label>
                                    <textarea id="address" v-model="form.address" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"></textarea>
                                    <div v-if="form.errors.address" class="text-red-500 text-sm mt-1">{{ form.errors.address }}</div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="rc" class="block text-sm font-medium text-gray-400">{{ t('rc') }}</label>
                                        <input id="rc" v-model="form.rc" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                        <div v-if="form.errors.rc" class="text-red-500 text-sm mt-1">{{ form.errors.rc }}</div>
                                    </div>
                                    <div>
                                        <label for="nif" class="block text-sm font-medium text-gray-400">{{ t('nif') }}</label>
                                        <input id="nif" v-model="form.nif" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                        <div v-if="form.errors.nif" class="text-red-500 text-sm mt-1">{{ form.errors.nif }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="nis" class="block text-sm font-medium text-gray-400">{{ t('nis') }}</label>
                                        <input id="nis" v-model="form.nis" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                        <div v-if="form.errors.nis" class="text-red-500 text-sm mt-1">{{ form.errors.nis }}</div>
                                    </div>
                                    <div>
                                        <label for="code_art" class="block text-sm font-medium text-gray-400">{{ t('code_art') }}</label>
                                        <input id="code_art" v-model="form.code_art" type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white" />
                                        <div v-if="form.errors.code_art" class="text-red-500 text-sm mt-1">{{ form.errors.code_art }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-1 md:col-span-2 flex items-center gap-4 mt-6">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40" :disabled="form.processing">{{ t('update_client') }}</button>
                                <Link :href="route('clients.index')" class="text-gray-400 hover:underline">{{ t('cancel') }}</Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

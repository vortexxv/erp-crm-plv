<script setup>
import { useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref } from 'vue';

const { t } = useTranslation();

const props = defineProps({
    companySettings: Object,
});

const form = useForm({
    company_name: props.companySettings.company_name || '',
    nif: props.companySettings.company_nif || props.companySettings.nif || '',
    rc: props.companySettings.company_rc || props.companySettings.rc || '',
    code_art: props.companySettings.company_code_art || props.companySettings.code_art || '',
    rib: props.companySettings.company_rib || props.companySettings.rib || '',
    phone: props.companySettings.company_phone || props.companySettings.phone || '',
    address: props.companySettings.company_address || props.companySettings.address || '',
    email: props.companySettings.company_email || props.companySettings.email || '',
    logo: null, // For file upload
});

const fileInput = ref(null);

const updateCompanySettings = () => {
    form.post(route('admin.settings.updateCompany'), {
        preserveScroll: true,
        onSuccess: () => {
            // Handle success, maybe show a toast or clear logo input
            if (fileInput.value) {
                fileInput.value.value = ''; // Clear file input
            }
        },
    });
};

const handleLogoUpload = (event) => {
    form.logo = event.target.files[0];
};
</script>

<template>
    <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
            {{ t('system_settings') }}
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
            {{ t('system_settings_desc') }}
        </p>

        <form @submit.prevent="updateCompanySettings" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="company_name" :value="t('company_name')" />
                    <TextInput
                        id="company_name"
                        v-model="form.company_name"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.company_name" />
                </div>
                <div>
                    <InputLabel for="email" :value="t('email')" />
                    <TextInput
                        id="email"
                        v-model="form.email"
                        type="email"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="phone" :value="t('phone')" />
                    <TextInput
                        id="phone"
                        v-model="form.phone"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.phone" />
                </div>
                <div>
                    <InputLabel for="address" :value="t('address')" />
                    <TextInput
                        id="address"
                        v-model="form.address"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.address" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="nif" :value="t('nif') || 'NIF'" />
                    <TextInput
                        id="nif"
                        v-model="form.nif"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.nif" />
                </div>
                <div>
                    <InputLabel for="rc" :value="t('rc') || 'RC'" />
                    <TextInput
                        id="rc"
                        v-model="form.rc"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.rc" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="code_art" :value="t('code_art') || 'Code Article'" />
                    <TextInput
                        id="code_art"
                        v-model="form.code_art"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.code_art" />
                </div>
                <div>
                    <InputLabel for="rib" :value="t('rib') || 'RIB'" />
                    <TextInput
                        id="rib"
                        v-model="form.rib"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <InputError class="mt-2" :message="form.errors.rib" />
                </div>
            </div>

            <div>
                <InputLabel for="logo" :value="t('logo') || 'Logo'" />
                <input
                    id="logo"
                    type="file"
                    @change="handleLogoUpload"
                    class="mt-1 block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100"
                    ref="fileInput"
                />
                <InputError class="mt-2" :message="form.errors.logo" />
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :disabled="form.processing">
                    {{ t('save') }}
                </PrimaryButton>
            </div>
        </form>
    </section>
</template>

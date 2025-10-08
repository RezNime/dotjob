<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ profile: Object });

const form = useForm({
    headline: props.profile.headline, bio: props.profile.bio, location: props.profile.location, website_url: props.profile.website_url,
});

const submit = () => { form.patch(route('profile.updateDetails'), { preserveScroll: true }) };
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">Profile Details</h2>
            <p class="mt-1 text-sm text-gray-600">Update your profile's detail information.</p>
        </header>
        <form @submit.prevent="submit" class="mt-6 space-y-6">
            <div>
                <InputLabel for="headline" value="Headline" class="font-medium text-gray-700" />
                <TextInput id="headline" type="text" class="mt-1 block w-full" v-model="form.headline" autofocus />
                <InputError class="mt-2" :message="form.errors.headline" />
            </div>
            <div>
                <InputLabel for="bio" value="Bio" class="font-medium text-gray-700" />
                <textarea id="bio" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" v-model="form.bio" rows="3"></textarea>
                <InputError class="mt-2" :message="form.errors.bio" />
            </div>
            <div>
                <InputLabel for="location" value="Location" class="font-medium text-gray-700" />
                <TextInput id="location" type="text" class="mt-1 block w-full" v-model="form.location" />
                <InputError class="mt-2" :message="form.errors.location" />
            </div>
            <div>
                <InputLabel for="website_url" value="Website URL" class="font-medium text-gray-700" />
                <TextInput id="website_url" type="url" class="mt-1 block w-full" v-model="form.website_url" />
                <InputError class="mt-2" :message="form.errors.website_url" />
            </div>
            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
                <Transition enter-active-class="transition ease-out" enter-from-class="opacity-0" leave-to-class="opacity-0"><p v-if="form.recentlySuccessful" class="text-sm text-gray-600">Saved.</p></Transition>
            </div>
        </form>
    </section>
</template>
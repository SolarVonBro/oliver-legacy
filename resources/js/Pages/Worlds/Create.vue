<script setup>
import { computed, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import RichTextEditor from '@/Components/Editor/RichTextEditor.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    slug: '',
    summary: '',
    content: null,
    is_public: false,
    cover: null,
});

const slugTouched = ref(false);
const coverPreview = ref(null);

const slugify = (value) =>
    value
        .toString()
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');

const slugPreview = computed(() => form.slug || slugify(form.name));

const onNameInput = () => {
    if (!slugTouched.value) {
        form.slug = slugify(form.name);
    }
};

const onSlugInput = () => {
    slugTouched.value = true;
    form.slug = slugify(form.slug);
};

const onCoverSelected = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.cover = file;
    coverPreview.value = file ? URL.createObjectURL(file) : null;
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        content: data.content ? JSON.stringify(data.content) : null,
    })).post(route('worlds.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Создать мир" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Создать мир
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
                    <form class="space-y-6" @submit.prevent="submit">
                        <div>
                            <InputLabel for="name" value="Название мира" />
                            <TextInput
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                autofocus
                                @input="onNameInput"
                            />
                            <InputError class="mt-2" :message="form.errors.name" />
                        </div>

                        <div>
                            <InputLabel for="slug" value="Slug (адрес мира)" />
                            <TextInput
                                id="slug"
                                v-model="form.slug"
                                type="text"
                                class="mt-1 block w-full font-mono text-sm"
                                placeholder="генерируется автоматически из названия"
                                @input="onSlugInput"
                            />
                            <p class="mt-1 text-xs text-gray-500">
                                /worlds/{{ slugPreview || '…' }}
                            </p>
                            <InputError class="mt-2" :message="form.errors.slug" />
                        </div>

                        <div>
                            <InputLabel for="summary" value="Краткое описание" />
                            <textarea
                                id="summary"
                                v-model="form.summary"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Одно-два предложения о мире — будет показано в списках"
                            />
                            <InputError class="mt-2" :message="form.errors.summary" />
                        </div>

                        <div>
                            <InputLabel value="Обложка мира" />
                            <div class="mt-1 flex items-center gap-4">
                                <img
                                    v-if="coverPreview"
                                    :src="coverPreview"
                                    alt="Предпросмотр обложки"
                                    class="h-20 w-32 rounded-md object-cover ring-1 ring-gray-200"
                                />
                                <input
                                    type="file"
                                    accept="image/*"
                                    class="block text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:uppercase file:tracking-widest file:text-white hover:file:bg-gray-700"
                                    @change="onCoverSelected"
                                />
                            </div>
                            <InputError class="mt-2" :message="form.errors.cover" />
                        </div>

                        <div>
                            <InputLabel value="Статья о мире" />
                            <div class="mt-1">
                                <RichTextEditor
                                    v-model="form.content"
                                    placeholder="Опишите историю, географию и уклад вашего мира…"
                                />
                            </div>
                            <InputError class="mt-2" :message="form.errors.content" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input
                                id="is_public"
                                v-model="form.is_public"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            />
                            <InputLabel for="is_public" value="Публичный мир (виден всем без приглашения)" />
                        </div>

                        <div class="flex items-center gap-4">
                            <PrimaryButton :disabled="form.processing">
                                Создать мир
                            </PrimaryButton>
                            <p v-if="form.progress" class="text-sm text-gray-500">
                                Загрузка: {{ form.progress.percentage }}%
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import UploadItem from '@/components/uploads/UploadItem.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

const uploads = ref<{ id: number; title: string }[]>([]);

const handleDroppedFiles = (files: FileList | null) => {
    if (!files) return;

    Array.from(files).forEach((file) => {
        axios
            .post(route('videos.store'), {
                title: file.name,
            })
            .then((response) => {
                uploads.value.unshift({
                    id: response.data.id,
                    title: file.name,
                });
            });
    });
};

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Upload',
        href: '/upload',
    },
];
</script>

<template>
    <Head title="Upload" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto bg-gray-50 p-4">
            <div class="mx-auto w-full max-w-3xl rounded-lg bg-white shadow-sm">
                <form class="p-6 text-gray-900">
                    <label
                        for="file"
                        class="flex h-44 w-full cursor-pointer items-center justify-center border-2 border-dashed border-gray-200 bg-gray-100 font-medium text-gray-500"
                        >Drop or click to upload files</label
                    >
                    <input type="file" id="file" class="sr-only" multiple @change="handleDroppedFiles(($event.target as HTMLInputElement)?.files)" />
                </form>
            </div>

            <div class="space-y-3">
                <UploadItem v-for="upload in uploads" :key="upload.id" :upload="upload" />
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import UploadItem from '@/components/uploads/UploadItem.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { VideoUpload, type BreadcrumbItem } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { createUpload } from '@mux/upchunk';
import axios from 'axios';
import { onMounted, ref } from 'vue';

onMounted(() => {
    // @ts-expect-error old configuration, this work
    Echo.private(`users.${usePage().props.auth.user?.id}`)
    .listen('EncodeVideoStart', (e: any) => {
        const selected = getUploadById(e.video_id)
        if (selected) {
            selected.encoding = true;
        }
    })
    .listen('EncodeVideoProgress', (e: any) => {
        const selected = getUploadById(e.video_id)
        if (selected) {
            selected.encodingProgress = e.percentage;
        }
    })
    .listen('EncodeVideoComplete', (e: any) => {
        const selected = getUploadById(e.video_id)
        if (selected) {
            selected.encoding = false;
            selected.encodedUrl = e.video_url;
        }
    });
});

const uploads = ref<VideoUpload[]>([]);
const filesBeingDragged = ref(false);

const getUploadById = (id: number) => {
    return uploads.value.find((upload) => upload.id === id);
};

const startChunkedUpload = (file: File, id: number) => {
    const upload = createUpload({
        endpoint: route('videos.file.store', id),
        method: 'POST',
        file: file,
        chunkSize: 5 * 1024, // 5mb, default php is 8mb
        headers: { 'X-CSRF-TOKEN': usePage().props.csrf_token as string },
    });

    // Update progress of the upload
    upload.on('progress', (progress) => {
        const selected = getUploadById(id);
        if (selected) {
            selected.uploadProgress = progress.detail;
        }
    });

    upload.on('success', () => {
        const selected = getUploadById(id);
        if (selected) {
            selected.uploading = false;
        }
    });

    return upload;
};

const pauseUpload = (id: number) => {
    const selected = getUploadById(id);
    if (selected) {
        selected.file.pause();
    }
};

const resumeUpload = (id: number) => {
    const selected = getUploadById(id);
    if (selected) {
        selected.file.resume();
    }
};

const cancelUpload = (id: number) => {
    const selected = getUploadById(id);
    if (selected) {
        selected.file.abort();

        router.delete(route('videos.destroy', id), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                uploads.value = uploads.value.filter((upload) => upload.id !== id);
            },
        });
    }
};

const handleDroppedFiles = (files: FileList | null) => {
    filesBeingDragged.value = false;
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
                    file: startChunkedUpload(file, response.data.id),
                    uploading: true,
                    uploadProgress: 0,
                    encoding: false,
                    encodingProgress: 0,
                    encodedUrl: '',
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
            <div class="mx-auto w-full max-w-4xl rounded-lg bg-white shadow-sm">
                <form class="p-6 text-gray-900">
                    <label
                        for="file"
                        class="flex h-44 w-full cursor-pointer items-center justify-center border-2 border-dashed border-gray-200 bg-gray-100 font-medium text-gray-500 transition-colors"
                        @dragover.prevent="filesBeingDragged = true"
                        @dragleave.prevent="filesBeingDragged = false"
                        @drop.prevent="handleDroppedFiles(($event.dataTransfer as DataTransfer)?.files)"
                        :class="{ 'border-gray-300 bg-gray-200': filesBeingDragged }"
                        >Drop or click to upload files</label
                    >
                    <input type="file" id="file" class="sr-only" multiple @change="handleDroppedFiles(($event.target as HTMLInputElement)?.files)" />
                </form>
            </div>

            <div class="space-y-3">
                <!-- @vue-expect-error this works -->
                <UploadItem
                    v-for="upload in uploads"
                    :key="upload.id"
                    :upload="upload"
                    @cancel="cancelUpload"
                    @pause="pauseUpload"
                    @resume="resumeUpload"
                />
            </div>
        </div>
    </AppLayout>
</template>

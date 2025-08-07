<script setup lang="ts">
import { type VideoUpload } from '@/types';
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import InputError from '../InputError.vue';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Label } from '../ui/label';
import { Textarea } from '../ui/textarea';

const props = defineProps({
    upload: Object as () => VideoUpload,
});

const emit = defineEmits(['cancel', 'pause', 'resume']);

const form = useForm({
    title: props.upload?.title,
    description: '',
});
</script>

<template>
    <div class="mx-auto w-full max-w-4xl overflow-hidden bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <div class="flex space-x-6">
                <div class="w-full max-w-[350px] space-y-3">
                    <!-- uploading progress bar -->
                    <div class="space-y-1" v-if="upload?.uploading">
                        <div class="h-3 overflow-hidden rounded bg-gray-100 shadow-inner">
                            <div class="h-full bg-blue-500" :style="{ width: Math.floor(upload.uploadProgress) + '%' }" />
                        </div>
                        <div class="text-sm">Uploading</div>
                    </div>
                    <!-- encoding progress bar -->
                    <div class="space-y-1" v-if="upload?.encoding">
                        <div class="h-3 overflow-hidden rounded bg-gray-100 shadow-inner">
                            <div class="h-full bg-green-500" :style="{ width: Math.floor(upload.encodingProgress) + '%' }" />
                        </div>
                        <div class="text-sm">Encoding</div>
                    </div>
                    <!-- SHOW UPLOADED VIDEO -->
                    <div class="space-y-1" v-if="upload?.encodedUrl">
                        <video :src="upload.encodedUrl" controls class="w-full rounded-lg" />
                        <div class="text-sm">✅ Video has been uploaded</div>
                    </div>

                    <div class="flex items-center space-x-3" v-if="upload?.uploading">
                        <button class="text-sm font-medium text-blue-500 cursor-pointer" @click="emit('pause', upload?.id)" v-if="!upload.file.paused">Pause</button>
                        <button class="text-sm font-medium text-blue-500 cursor-pointer" @click="emit('resume', upload?.id)" v-else>Resume</button>

                        <button class="text-sm font-medium text-blue-500 cursor-pointer" @click="emit('cancel', upload?.id)">Cancel upload</button>
                    </div>
                </div>

                <form
                    @submit.prevent="form.patch(route('videos.update', upload?.id), { preserveScroll: true, preserveState: true })"
                    class="flex-grow space-y-6"
                >
                    <div class="grid gap-2">
                        <Label for="title">Title</Label>
                        <Input id="title" type="text" v-model="form.title" />
                        <InputError :message="form.errors.title" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="description">Description</Label>
                        <Textarea id="description" v-model="form.description" />
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="flex items-center space-x-3">
                        <Button type="submit" class="font-bold cursor-pointer" :tabindex="4" :disabled="form.processing">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            SAVE
                        </Button>
                        <p v-if="form.recentlySuccessful" class="text-sm">Video has been updated</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import InputError from '../InputError.vue';
import { Button } from '../ui/button';
import { Input } from '../ui/input';
import { Label } from '../ui/label';
import { Textarea } from '../ui/textarea';

const props = defineProps({
    upload: Object,
});

const form = useForm({
    title: props.upload?.title,
    description: '',
});
</script>

<template>
    <div class="mx-auto w-full max-w-3xl overflow-hidden bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <div class="flex space-x-6">
                <div class="">LEFT</div>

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
                        <Button type="submit" class="font-bold" :tabindex="4" :disabled="form.processing">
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

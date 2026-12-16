<script setup lang="ts">
import {Link, useForm} from '@inertiajs/vue3';
import DefaultLayout from '@/components/layouts/default.vue';
import type PostData from '@/types/post';
import { update } from '@/routes/posts';

defineOptions({
    layout: DefaultLayout,
});

const props = defineProps<{
    post: PostData;
}>();

const form = useForm({
    message: props.post.message,
});

function submitEditPost(): void {
    form.put(update.url(props.post.id));
}
</script>

<template>
    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl font-bold mt-8">Edit Post</h1>
        <div class="card mt-8 bg-base-100">
            <div class="card-body">
                <form @submit.prevent="submitEditPost" class="space-y-4">
                    <div class="form-control w-full">
                        <textarea v-model="form.message" name="message" placeholder="What's on your mind?" class="textarea textarea-bordered w-full" rows="4" maxlength="255" required></textarea>
                        <div v-if="form.errors.message" class="mt-1 text-sm text-error">
                            {{ form.errors.message }}
                        </div>
                    </div>
                    <div class="card-actions mt-4 flex items-center justify-between">
                        <Link href="/home" class="btn btn-sm btn-ghost">Cancel</Link>
                        <button type="submit" class="btn btn-primary btn-sm" :disabled="form.processing">
                            {{ form.processing ? 'Updating...' : 'Update Post' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>

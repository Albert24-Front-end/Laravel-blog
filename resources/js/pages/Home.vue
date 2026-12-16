<script setup lang="ts">
import { computed } from "vue";
import {Head, useForm, usePage} from '@inertiajs/vue3';
import DefaultLayout from '@/components/layouts/default.vue';
import PostCard from '@/components/UI/Post.vue';
import Post from '@/types/post';
import { store } from '@/routes/posts';
import {SharedProps} from "@/types";

defineOptions({
    layout: DefaultLayout,
});

const props = defineProps<{
    posts: Post[];
}>();

const page = usePage<SharedProps>();

const user = computed(() => page.props.auth?.user ?? null);

const form = useForm({
    message: '',
});

function submitPost(): void {
    form.post(store.url(), {
        onSuccess: () => form.reset('message'),
    });
}
</script>

<template>
    <Head title="Home" />

    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl font-bold mt-8">Latest Posts</h1>
        <div v-if="user" class="card mt-8 bg-base-100 shadow">
            <div class="card-body">
                <!--<h1 class="text-3xl font-bold">Welcome to Laraveler!</h1>
                <p class="mt-4 text-base-content/60">
                    This is your brand new Laravel application. Time to make it sing!
                </p>-->
                <form @submit.prevent="submitPost" class="space-y-4">
                    <div class="form-control w-full">
                        <textarea v-model="form.message" name="message" placeholder="What's on your mind?" class="textarea textarea-bordered w-full" rows="4" maxlength="255" required></textarea>
                        <div v-if="form.errors.message" class="mt-1 text-sm text-error">
                            {{ form.errors.message }}
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-end">
                        <button type="submit" class="btn btn-primary btn-sm" :disabled="form.processing">
                            {{ form.processing ? 'Posting...' : 'Post' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <PostCard v-for="post in props.posts" :key="post.id" :post="post" />

        <div v-if="props.posts.length === 0" class="mt-8 text-gray-500">
            No posts yet. Be the first to publish your thoughts!
        </div>
    </div>
</template>

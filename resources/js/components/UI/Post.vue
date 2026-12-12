<script setup lang="ts">
import PostData from '@/types/post';
import { router } from '@inertiajs/vue3';
import { destroy, edit } from '@/routes/posts';

const props = defineProps<{
    post: PostData;
}>();

function formatDate(date: string | null): string {
    if (!date) {
        return 'Not available';
    }

    const parsedDate = new Date(date);

    if (Number.isNaN(parsedDate.getTime())) {
        return 'Not available';
    }

    return new Intl.DateTimeFormat('en-GB', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(parsedDate);
}

function wasEdited(): boolean {
    if (!props.post.updated_at || !props.post.created_at) {
        return false;
    }

    return new Date(props.post.updated_at).getTime()
        > new Date(props.post.created_at).getTime();
}

function deletePost(): void {
    if (window.confirm('Are you sure you want to delete this post?')) {
        router.delete(destroy.url(props.post.id));
    }
}
</script>

<template>
    <div class="card mt-8 bg-base-100 shadow">
        <div class="card-body">
            <div class="flex items-start space-x-3">
                <div v-if="post.user" class="avatar">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/{{urlencode(post.user.email)}}" alt="{{post.user.name}}'s avatar" class="rounded-full" />
                    </div>
                </div>
                <div v-else class="avatar placeholder">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth" alt="Anonymouse User" class="rounded-full" />
                    </div>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex justify-between w-full">
                        <div>
                            <div class="font-semibold">{{ props.post.user?.name ?? 'Unknown user' }}</div>
                            <div class="mt-1">{{ props.post.message }}</div>

                            <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm text-gray-500">
                                <dt>User email</dt>
                                <dd>{{ props.post.user?.email ?? 'Not available' }}</dd>
                                <dt>Published</dt>
                                <dd>{{ formatDate(props.post.created_at) }}</dd>
                                <dt v-if="wasEdited()">Updated</dt>
                                <dd v-if="wasEdited()">{{ formatDate(props.post.updated_at) }}</dd>
                            </dl>
                        </div>
                        <div class="flex gap-1">
                            <a :href="edit.url(props.post.id)" class="btn btn-xs btn-ghost">Edit</a>
                            <button type="button" class="btn btn-xs btn-ghost text-error" @click="deletePost">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

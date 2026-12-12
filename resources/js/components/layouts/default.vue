<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';

const page = usePage();
const successMessage = computed(() => page.props.flash?.success);
const toastVisible = ref(false);
let toastTimeout: ReturnType<typeof setTimeout> | undefined;

function dismissToast(): void {
    toastVisible.value = false;

    if (toastTimeout) {
        clearTimeout(toastTimeout);
        toastTimeout = undefined;
    }
}

watch(
    () => page.props.flash,
    (flash) => {
        dismissToast();

        if (!flash?.success) {
            return;
        }

        toastVisible.value = true;
        toastTimeout = setTimeout(dismissToast, 4000);
    },
    { immediate: true },
);

onUnmounted(dismissToast);
</script>

<template>
    <div class="min-h-screen flex flex-col bg-base-200 font-sans">
        <div v-if="toastVisible && successMessage" class="toast toast-top toast-end z-[100]">
            <div class="alert alert-success shadow-lg" role="status" aria-live="polite">
                <span>{{ successMessage }}</span>
                <button type="button" class="btn btn-ghost btn-xs" aria-label="Close notification" @click="dismissToast">
                    ✕
                </button>
            </div>
        </div>

        <nav class="navbar bg-base-100">
            <div class="navbar-start">
                <Link href="/" class="btn btn-ghost text-xl">🐦 Laraveler</Link>
            </div>
            <div class="navbar-end gap-2">
                <a href="#" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="#" class="btn btn-primary btn-sm">Sign Up</a>
            </div>
        </nav>

        <main class="flex-1 container mx-auto px-4 py-8">
            <slot></slot>
        </main>

        <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
            <div>
                <p>© 2026 Laraveler - Built with Laravel and ❤️</p>
            </div>
        </footer>
    </div>
</template>

<style scoped>

</style>

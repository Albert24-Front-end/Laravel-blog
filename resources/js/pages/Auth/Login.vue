<script setup lang="ts">
import {Head, useForm} from "@inertiajs/vue3";

const form = useForm({
    email: '',
    password: '',
});

function submitLoginData(): void {
    form.post('/auth/login', {
        onSuccess: () => form.reset(),
        onError: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Login" />
    <div class="hero min-h-[calc(100vh-16rem)]">
        <div class="hero-content flex-col">
            <div class="card w-96 bg-base-100">
                <div class="card-body">
                    <h1 class="text-xl mt-1 font-bold text-center mb-6">Login to Laraveler</h1>

                    <form @submit.prevent="submitLoginData">
                        <label class="floating-label mb-6">
                            <span>Email</span>
                            <input v-model="form.email" type="email" name="email" placeholder="Email" autocomplete="email" class="input input-bordered w-full" :class="{ 'input-error': form.errors.email }" required/>
                        </label>
                        <div v-if="form.errors.email" class="mt-1 text-sm text-error">
                            {{ form.errors.email }}
                        </div>

                        <label class="floating-label mb-6">
                            <span>Password</span>
                            <input v-model="form.password" type="password" name="password" placeholder="Password" autocomplete="current-password" class="input input-bordered w-full" :class="{ 'input-error': form.errors.password }" required/>
                        </label>
                        <div v-if="form.errors.password" class="mt-1 text-sm text-error">
                            {{ form.errors.password }}
                        </div>

                        <div class="form-control mt-8">
                            <button type="submit" :disabled="form.processing" class="btn btn-primary btn-sm w-full">
                                {{ form.processing ? 'Signing In...' : 'Sign In' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>


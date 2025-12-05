<script setup>
import { Head } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';

defineOptions({ layout: FrontendLayout });
</script>

<template>
    <Head title="About Us" />
    <div class="py-16 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">About Our Company</h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Founded in 2025, we are dedicated to helping students learn Laravel and Vue fast.
                </p>
            </div>
        </div>
    </div>
</template>

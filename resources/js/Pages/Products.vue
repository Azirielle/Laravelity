<script setup>
import { Head } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';

defineOptions({ layout: FrontendLayout });

const products = [
    { id: 1, name: 'Basic Plan', price: '$29', features: ['10 Users', 'Basic Support'] },
    { id: 2, name: 'Pro Plan', price: '$99', features: ['Unlimited Users', 'Priority Support'] },
    { id: 3, name: 'Enterprise', price: '$199', features: ['Custom Solutions', '24/7 Support'] },
];
</script>

<template>
    <Head title="Products" />
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase">Offerings</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Our Products & Services
                </p>
            </div>

            <div class="mt-10">
                <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <div v-for="product in products" :key="product.id" class="p-6 border border-gray-200 rounded-lg shadow-sm hover:shadow-lg transition">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ product.name }}</h3>
                        <p class="mt-4 text-3xl font-extrabold text-indigo-600">{{ product.price }}</p>
                        <ul class="mt-4 space-y-2">
                            <li v-for="feature in product.features" :key="feature" class="flex items-center text-gray-500">
                                <span class="text-green-500 mr-2">✓</span> {{ feature }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
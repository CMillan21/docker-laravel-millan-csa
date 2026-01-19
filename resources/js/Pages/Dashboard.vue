<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';


import ProductosTable from '@/Components/ProductosTable.vue'

import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  productos: Array,
})


const idBusqueda = ref('')




</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Panel de administración
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        Bienvenido! Estos son los productos disponibles
                    </div>
                </div>
            </div>
        </div>

<!--mostrar los productos registrados-->
    <ProductosTable :productos="productos" />




    </AuthenticatedLayout>
</template>

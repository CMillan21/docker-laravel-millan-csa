<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps({
  producto: Object
})

const form = useForm({
  marca: props.producto.marca,
  modelo: props.producto.modelo,
  escala: props.producto.escala,
  color: props.producto.color,
  precio_venta: props.producto.precio_venta,
})

function submit() {
  form.put(`/productos/${props.producto.id}`)
}
</script>

<template>
  <Head title="Editar producto" />

  <AuthenticatedLayout>
    <h2 class="text-xl font-bold mb-4">
      Editar producto #{{ producto.id }}
    </h2>

    <form @submit.prevent="submit" class="space-y-4">
      <input v-model="form.marca" placeholder="Marca" />
      <input v-model="form.modelo" placeholder="Modelo" />
      <input v-model="form.escala" placeholder="Escala" />
      <input v-model="form.color" placeholder="Color" />
      <input v-model="form.precio_venta" type="number" placeholder="Precio" />

      <button type="submit">
        Guardar cambios
      </button>
    </form>
  </AuthenticatedLayout>
</template>

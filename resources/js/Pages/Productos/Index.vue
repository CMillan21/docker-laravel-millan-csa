
<script setup>
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  productos: Array,
  filtroId: String
})


const idBusqueda = ref('')


function buscar() {
  router.get('/productos', { id: idBusqueda.value })
}
</script>



<template>
  <div>
    <h1 class="text-xl font-bold mb-4">Motos a escala</h1>

    <div class="mb-4 flex gap-2">
      <input v-model="idBusqueda" type="text" placeholder="Buscar por ID"
        class="border p-2 rounded" />
      <button @click="buscar" class="bg-blue-600 text-white px-4 rounded">
        Buscar
      </button>
    </div>

    <table class="w-full border">
      <thead class="bg-gray-100">
        <tr>
          <th>ID</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Escala</th>
          <th>Color</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in productos" :key="p.id">
          <td>{{ p.id }}</td>
          <td>{{ p.marca }}</td>
          <td>{{ p.modelo }}</td>
          <td>{{ p.escala }}</td>
          <td>{{ p.color }}</td>
          <td>${{ p.precio_venta }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>


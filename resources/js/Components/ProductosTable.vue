<script setup>
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  productos: Array,
  filtroId: String
})


const idBusqueda = ref('')


function buscar() {
  router.get(
    route('dashboard'),
    { id: idBusqueda.value },
    { preserveState: true, replace: true }
  )
}

function mostrarTodos() {
  idBusqueda.value = ''

  router.get(
    route('dashboard'),
    {},
    { preserveState: true, replace: true }
  )
}

function editar(id) {
  router.get(`/productos/${id}/editar`)
}


</script>





<template>
  <div class="cont-tabla">
    <h1>Motos a escala</h1>

    <div class="mb-4 flex gap-2">
      <input v-model="idBusqueda" type="text" placeholder="Buscar por ID"
        class="border p-2 rounded" />
      
        <button @click="buscar" class="bg-blue-600 text-white px-4 rounded">
        Buscar
      </button>

      <button @click="mostrarTodos" class="bg-green-600 text-white px-4 rounded">
        Ver todos los productos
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
          <td>${{ p.precio_venta }}


          </td>

        <button
          class="bg-blue-600 text-white px-4 rounded"
          @click="editar(p.id)"
        >
          Editar
        </button>


        

        </tr>
      </tbody>
    </table>
  </div>
</template>

<style>
    .cont-tabla{
        margin: auto;
        width: 80%;
    }
    
    h1{
        font-size: 170%;
        font-weight: 500;
    }

    th{
        text-align: left;
        font-size: 140%;
        padding: 10px;
        padding-left: 8px;
        
    }

    td{
        font-size: 120%;
        padding-left: 8px;
    }
</style>
<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';


import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

import { useForm } from '@inertiajs/vue3'
const showingNavigationDropdown = ref(false);



const form = useForm({
  marca: '',
  modelo: '',
  escala: '',
  color: '',
  precio_venta: ''
})

const submit = () => {
  form.post(route('registro-producto.store'), {
    onSuccess: () => {
      alert('Producto registrado correctamente')
      form.reset()
    },
    onError: (errors) => {
      console.log(errors)
      alert('Error al guardar')
    }
  })
}



defineOptions({
    layout: AuthenticatedLayout
});
 
        
        
     
</script>

<template>



  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    
    <div class="bg-white p-8 rounded-lg shadow-lg w-full md:w-[34%]">
      
      <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Nuevo Producto</h2>

      <form @submit.prevent="submit" class="space-y-5">
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
          <input 
            v-model="form.marca" 
            placeholder="Maisto, Burago, CCA" 
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Modelo</label>
          <input 
            v-model="form.modelo" 
            placeholder="Honda CBR" 
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
          />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Escala</label>
            <input 
              v-model="form.escala" 
              placeholder="1:12" 
              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
            <input 
              v-model="form.color" 
              placeholder="Azul Metálico" 
              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
            />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Precio de Venta</label>
          <div class="relative">
            <span class="absolute left-3 top-2 text-gray-500">$</span>
            <input 
              v-model="form.precio_venta" 
              type="number" 
              step="0.01" 
              placeholder="0.00"
              class="w-full pl-7 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
            />
          </div>
        </div>

        <button 
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow transition duration-200 ease-in-out transform hover:scale-[1.02]"
        >
          Guardar Producto
        </button>

      </form>
    </div>
  </div>
</template>


<style scoped>
.input {
  width: 100%;
  border: 1px solid #ccc;
  padding: 8px;
  border-radius: 6px;
}
</style>

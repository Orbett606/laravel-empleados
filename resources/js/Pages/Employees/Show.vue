<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { usePage } from '@inertiajs/vue3'


// aquí se contiene la propiedad que se pasa desde el backend
// employee: el empleado a mostrar
// usando usePage para acceder a las props globales de Inertia
// en lugar de defineProps, ya que solo es una propiedad
// y así evitamos errores si no se pasa al componente desde el backend

const { props } = usePage()
const employee = props.employee
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-semibold">
        Detalle del empleado
      </h1>
    </template>

    <div class="bg-white shadow rounded-lg p-6 max-w-xl mx-auto">
      <h2 class="text-xl font-bold mb-4">{{ employee.nombre }}</h2>
      <p><strong>Correo:</strong> {{ employee.correo }}</p>
      <p><strong>Cargo:</strong> {{ employee.cargo ?? 'No especificado' }}</p>
      <p><strong>Salario:</strong> ${{ Number(employee.salario).toLocaleString() }}</p>

      <div v-if="employee.habilidades?.length" class="mt-4">
        <strong>Habilidades:</strong>
        <ul class="list-disc list-inside text-gray-700">
          <li v-for="(h, i) in employee.habilidades" :key="i">{{ h }}</li>
        </ul>
      </div>

      <div class="mt-6">
        <a href="/empleados" class="text-blue-600 hover:underline">← Volver al listado</a>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import EmployeeForm from './EmployeeForm.vue'

function save(payload){
  router.post('/empleados', payload)
}
</script>

<template>
  <div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Crear empleado</h1>
    <EmployeeForm :onSubmit="save" />
  </div>
</template>

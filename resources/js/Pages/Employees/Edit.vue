<script setup>
import { router } from '@inertiajs/vue3'
import EmployeeForm from './EmployeeForm.vue'

const props = defineProps({ employee: Object })

function update(payload){
  router.put(`/empleados/${props.employee.id}`, payload)
}
</script>

<template>
  <div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Editar empleado</h1>
    <EmployeeForm :initial="employee" :onSubmit="update" />
  </div>
</template>

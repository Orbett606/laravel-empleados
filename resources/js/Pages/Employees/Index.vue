
<script setup>
import { router, Link } from '@inertiajs/vue3'
import { ref, computed, watch } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

// aqui se contienen las propiedades que se pasan desde el backend
// employees: paginación de empleados con filtros y ordenamiento
// filters: filtros actuales (q, min, max, cargo, sort, dir)
// cargos: lista de cargos únicos para el filtro
// todos con valores por defecto para evitar errores si no se pasan al componente desde el backend hasta que se implementen los formularios de creación y edición



const props = defineProps({
  employees: { type: Object, default: () => ({ data: [], links: [] }) },
  filters:   { type: Object, default: () => ({}) },
  cargos:    { type: Array,  default: () => [] },
})

const q     = ref(props.filters.q ?? '')
const min   = ref(props.filters.min ?? '')
const max   = ref(props.filters.max ?? '')
const cargo = ref(props.filters.cargo ?? '')
const sort  = ref(props.filters.sort ?? 'nombre')
const dir   = ref(props.filters.dir ?? 'asc')

const rows = computed(() => Array.isArray(props.employees?.data) ? props.employees.data : [])

function apply() {
  router.get('/empleados',
    { q: q.value, min: min.value, max: max.value, cargo: cargo.value, sort: sort.value, dir: dir.value },
    { preserveState: true, replace: true, preserveScroll: true }
  )
}

function reset() {
  q.value=''; min.value=''; max.value=''; cargo.value=''; sort.value='nombre'; dir.value='asc'
  apply()
}

function toggleSort(field) {
  if (sort.value === field) {
    dir.value = (dir.value === 'asc' ? 'desc' : 'asc')
  } else {
    sort.value = field
    dir.value = 'asc'
  }
  apply()
}

function goTo(id) { router.get(`/empleados/${id}`) }
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Empleados</h1>
        <div class="text-sm text-gray-500">
          {{ props.employees.total ?? rows.length }} resultados
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto p-4 space-y-4">
      <!-- Filtros -->
       <!-- Formulario de filtros y ordenamiento -->
      <div class="bg-white shadow rounded-2xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
          <input class="border rounded px-3 py-2" v-model="q" placeholder="Buscar por nombre o correo…" @keyup.enter="apply" />

          <div class="flex items-center gap-2">
            <input class="border rounded px-3 py-2 w-full" v-model="min" type="number" inputmode="numeric" placeholder="Salario mín" />
            <span class="text-gray-400">—</span>
            <input class="border rounded px-3 py-2 w-full" v-model="max" type="number" inputmode="numeric" placeholder="Salario máx" />
          </div>

          <select class="border rounded px-3 py-2" v-model="cargo">
            <option value="">Todos los cargos</option>
            <option v-for="c in cargos" :key="c" :value="c">{{ c }}</option>
          </select>

          <div class="flex gap-2">
            <select class="border rounded px-3 py-2 w-full" v-model="sort">
              <option value="nombre">Ordenar por nombre</option>
              <option value="correo">Ordenar por correo</option>
              <option value="cargo">Ordenar por cargo</option>
              <option value="salario">Ordenar por salario</option>
            </select>
            <button class="border rounded px-3 py-2" @click="dir = (dir==='asc'?'desc':'asc'); apply()">
              {{ dir === 'asc' ? '↑' : '↓' }}
            </button>
          </div>

          <div class="flex gap-2 justify-end">
            <button class="bg-blue-600 text-white px-4 py-2 rounded" @click="apply">Buscar</button>
            <button class="bg-gray-100 px-4 py-2 rounded border" @click="reset">Limpiar</button>
          </div>
        </div>
      </div>

      <!-- Tabla -->
       <!-- Tabla de empleados -->
      <div class="bg-white shadow rounded-2xl overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50 text-left text-sm">
            <tr>
              <th class="p-3 cursor-pointer" @click="toggleSort('nombre')">Nombre</th>
              <th class="p-3 cursor-pointer" @click="toggleSort('correo')">Correo</th>
              <th class="p-3 cursor-pointer" @click="toggleSort('cargo')">Cargo</th>
              <th class="p-3 cursor-pointer" @click="toggleSort('salario')">Salario</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="e in rows" :key="e.id"
                class="border-t hover:bg-gray-50 cursor-pointer"
                @click="goTo(e.id)">
              <td class="p-3">{{ e.nombre }}</td>
              <td class="p-3">{{ e.correo }}</td>
              <td class="p-3">{{ e.cargo ?? '-' }}</td>
              <td class="p-3">${{ Number(e.salario).toLocaleString() }}</td>
            </tr>
            <tr v-if="rows.length === 0">
              <td colspan="4" class="p-6 text-center text-gray-500">Sin resultados con los filtros actuales.</td>
            </tr>
          </tbody>
        </table>

        
        <!-- Paginación -->
         <!-- Controles de paginación -->
        
        
        <div class="p-3 border-t flex items-center justify-between text-sm">
          <div>Mostrando {{ props.employees.from ?? 0 }}–{{ props.employees.to ?? 0 }} de {{ props.employees.total ?? 0 }}</div>
          <div class="flex gap-2">
            <Link v-for="l in (props.employees.links || [])"
                  :key="l.label"
                  :href="l.url || '#'"
                  class="px-3 py-1 rounded border"
                  :class="{
                    'bg-gray-200 pointer-events-none': !l.url,
                    'bg-blue-600 text-white border-blue-600': l.active
                  }"
                  v-html="l.label" />
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { reactive } from 'vue'

const props = defineProps({
  initial: { type: Object, default: () => ({}) },
  onSubmit: { type: Function, required: true },
})

const form = reactive({
  nombre: props.initial?.nombre ?? '',
  correo: props.initial?.correo ?? '',
  telefono: props.initial?.telefono ?? '',
  cargo: props.initial?.cargo ?? '',
  salario: props.initial?.salario ?? 0,
  direccion: props.initial?.direccion ?? { street:'', city:'', country:'' },
  habilidades: props.initial?.habilidades ?? [],
})

function submit(e) {
  e.preventDefault()
  props.onSubmit(form)
}
</script>

<template>
  <form @submit="submit" class="space-y-3">
    <input
      class="border p-2 w-full"
      v-model="form.nombre"
      placeholder="Nombre"
      required
    />

    <input
      class="border p-2 w-full"
      v-model="form.correo"
      placeholder="Correo"
      type="email"
      required
    />

    <input
      class="border p-2 w-full"
      v-model="form.telefono"
      placeholder="Teléfono"
    />

    <input
      class="border p-2 w-full"
      v-model="form.cargo"
      placeholder="Cargo"
    />

    <input
      class="border p-2 w-full"
      v-model.number="form.salario"
      placeholder="Salario"
      type="number"
      min="0"
      step="0.01"
    />

    <div class="grid grid-cols-3 gap-2">
      <input
        class="border p-2"
        v-model="form.direccion.street"
        placeholder="Calle"
      />
      <input
        class="border p-2"
        v-model="form.direccion.city"
        placeholder="Ciudad"
      />
      <input
        class="border p-2"
        v-model="form.direccion.country"
        placeholder="País"
      />
    </div>

    <input
      class="border p-2 w-full"
      :value="form.habilidades?.join(', ')"
      @input="form.habilidades = $event.target.value.split(',').map(s => s.trim()).filter(Boolean)"
      placeholder="Habilidades (coma separadas)"
    />

    <button
      class="bg-blue-600 text-white px-4 py-2 rounded"
      type="submit"
    >
      Guardar
    </button>
  </form>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'

// Logout por JS (POST /logout)
function logout() {
  router.post('/logout')
}
</script>

<template>
  <div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex flex-col">
      <div class="px-6 py-4 text-lg font-bold border-b border-gray-700">Panel</div>

      <nav class="flex-1 px-4 py-3 space-y-2">
        <!-- path  descartar fallas de route() -->
        <Link href="/empleados" class="block py-2 px-3 rounded hover:bg-gray-700">Empleados</Link>
        <Link href="/profile" class="block py-2 px-3 rounded hover:bg-gray-700">Perfil</Link>
      </nav>

      <form @submit.prevent="logout" class="p-4 border-t border-gray-700">
        <button class="w-full text-left text-red-400 hover:text-red-200">Cerrar sesión</button>
      </form>
    </aside>

    <!-- Contenido -->
    <main class="flex-1 bg-gray-100">
      <header class="bg-white shadow p-4">
        <slot name="header" />
      </header>
      <section class="p-6">
        <slot />
      </section>
    </main>
  </div>
</template>

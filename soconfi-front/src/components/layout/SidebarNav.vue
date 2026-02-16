<template>
  <aside class="flex h-screen w-64 shrink-0 flex-col border-r border-slate-200 bg-white">
    <div class="px-4 py-5">
      <div class="text-lg font-bold tracking-tight text-slate-900">Soconfi</div>
      <div class="mt-0.5 text-xs text-slate-500">Admin</div>
    </div>
    <nav class="flex-1 px-2 pb-4">
      <!-- Section: Gestion -->
      <div class="mt-4 px-2 pb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-400">
        Gestion
      </div>

      <button
        class="mb-1 flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-[13px] font-medium"
        :class="usersOpen ? 'text-slate-900' : 'text-slate-700 hover:bg-slate-50'"
        @click="usersOpen = !usersOpen"
      >
        <span class="flex items-center gap-2">
          <span class="text-sm">👤</span>
          <span>Admin</span>
        </span>
        <span class="text-slate-400">{{ usersOpen ? "▾" : "▸" }}</span>
      </button>

      <div v-if="usersOpen" class="ml-2 border-l border-slate-200 pl-2">
        <RouterLink
          to="/users"
          class="mb-1 flex items-center gap-2 rounded-lg px-3 py-1.5 text-[13px]"
          :class="isActive('/users') ? activeClass : idleClass"
        >
          <span class="text-sm">•</span>
          <span>Utilisateurs</span>
        </RouterLink>
      </div>
    </nav>

    <!-- Logout -->
    <div class="border-t border-slate-200 p-3">
      <button
        @click="logout"
        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-[13px] text-slate-600 hover:bg-slate-100 hover:text-slate-900"
      >
        <span class="text-sm">⎋</span>
        <span>Déconnexion</span>
      </button>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { useRoute, useRouter, RouterLink } from "vue-router";

const route = useRoute();
const router = useRouter();
const usersOpen = ref(true);

const activeClass = "bg-slate-900 text-white";
const idleClass = "text-slate-700 hover:bg-slate-50";

function isActive(path: string) {
  return route.path.startsWith(path);
}

function logout() {
  localStorage.removeItem("token");
  router.replace("/login");
}
</script>

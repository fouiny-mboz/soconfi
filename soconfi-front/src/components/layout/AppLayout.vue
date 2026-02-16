
<template>
  <div class="min-h-screen bg-slate-50">
    <div class="flex">
      <SidebarNav />

      <main class="min-h-screen flex-1">
        <div class="mx-auto max-w-6xl p-6">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import SidebarNav from "@/components/layout/SidebarNav.vue";
</script>

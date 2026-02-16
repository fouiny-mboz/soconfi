
<template>
  <teleport to="body">
    <div v-if="open" class="fixed inset-0 z-50">
      <!-- backdrop -->
      <div class="absolute inset-0 bg-black/40" @click="close" />

      <!-- dialog -->
      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
          <div class="flex items-start justify-between gap-3 border-b border-slate-100 p-4">
            <div>
              <h2 class="text-base font-semibold text-slate-900">{{ title }}</h2>
            </div>
            <button
              class="rounded-md p-2 text-slate-500 hover:bg-slate-50 hover:text-slate-700"
              @click="close"
              aria-label="Fermer"
            >
              ✕
            </button>
          </div>

          <div class="p-4">
            <slot />
          </div>

          <div class="flex items-center justify-end gap-2 border-t border-slate-100 p-4">
            <slot name="footer" />
          </div>
        </div>
      </div>
    </div>
  </teleport>
</template>

<script setup lang="ts">
    const props = defineProps<{
    open: boolean;
    title?: string;
    }>();

    const emit = defineEmits<{
    (e: "close"): void;
    }>();

    function close() {
    emit("close");
    }
</script>
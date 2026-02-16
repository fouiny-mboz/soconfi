<template>
  <BaseModal :open="open" title="Modifier l'utilisateur" @close="emit('close')">
    <div v-if="error" class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
      {{ error }}
    </div>

    <form class="space-y-4" @submit.prevent="submit">
      <div>
        <label class="block text-sm font-medium text-slate-700">Email</label>
        <input v-model.trim="form.email" type="email"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
          :disabled="loading"
        />
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-slate-700">Prénom</label>
          <input v-model.trim="form.firstName" type="text"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
            :disabled="loading"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700">Nom</label>
          <input v-model.trim="form.lastName" type="text"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
            :disabled="loading"
          />
        </div>
      </div>

      <button type="submit" class="hidden" :disabled="loading">submit</button>
    </form>

    <template #footer>
      <BaseButton variant="secondary" :disabled="loading" @click="emit('close')">Annuler</BaseButton>
      <BaseButton :disabled="loading" @click="submit">
        <span v-if="loading">Enregistrement…</span>
        <span v-else>Enregistrer</span>
      </BaseButton>
    </template>
  </BaseModal>
</template>

<script setup lang="ts">
    import { reactive, ref, watch } from "vue";
    import BaseModal from "@/components/ui/BaseModal.vue";
    import BaseButton from "@/components/ui/BaseButton.vue";

    const props = defineProps<{
    open: boolean;
    initial: { email: string; firstName: string | null; lastName: string | null } | null;
    }>();

    const emit = defineEmits<{
    (e: "close"): void;
    (e: "submit", payload: { email: string; firstName: string | null; lastName: string | null }): void;
    }>();

    const loading = ref(false);
    const error = ref<string | null>(null);

    const form = reactive({
    email: "",
    firstName: "",
    lastName: "",
    });

    watch(
    () => props.initial,
    (u) => {
        if (!u) return;
        form.email = u.email;
        form.firstName = u.firstName ?? "";
        form.lastName = u.lastName ?? "";
        error.value = null;
    },
    { immediate: true }
    );

    function submit() {
    emit("submit", {
        email: form.email,
        firstName: form.firstName === "" ? null : form.firstName,
        lastName: form.lastName === "" ? null : form.lastName,
    });
    }
</script>

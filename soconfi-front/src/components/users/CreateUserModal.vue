<template>
  <BaseModal :open="props.open" title="Nouveau utilisateur" @close="onClose">
    <div v-if="serverMessage" class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
      {{ serverMessage }}
    </div>

    <form class="space-y-4" @submit.prevent="submit">
      <div>
        <label class="block text-sm font-medium text-slate-700">Email</label>
        <input
          v-model.trim="userForm.email"
          type="email"
          autocomplete="email"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
          :disabled="loading"
        />
        <p v-if="fieldErrors.email" class="mt-1 text-sm text-rose-700">{{ fieldErrors.email }}</p>
        <p v-else-if="serverErrors.email?.length" class="mt-1 text-sm text-rose-700">{{ serverErrors.email[0] }}</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
        <input
          v-model="userForm.password"
          type="password"
          autocomplete="new-password"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
          :disabled="loading"
        />
        <p v-if="fieldErrors.password" class="mt-1 text-sm text-rose-700">{{ fieldErrors.password }}</p>
        <p v-else-if="serverErrors.password?.length" class="mt-1 text-sm text-rose-700">{{ serverErrors.password[0] }}</p>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-slate-700">Prénom</label>
          <input
            v-model.trim="userForm.firstName"
            type="text"
            autocomplete="given-name"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
            :disabled="loading"
          />
          <p v-if="fieldErrors.firstName" class="mt-1 text-sm text-rose-700">{{ fieldErrors.firstName }}</p>
          <p v-else-if="serverErrors.firstName?.length" class="mt-1 text-sm text-rose-700">{{ serverErrors.firstName[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Nom</label>
          <input
            v-model.trim="userForm.lastName"
            type="text"
            autocomplete="family-name"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
            :disabled="loading"
          />
          <p v-if="fieldErrors.lastName" class="mt-1 text-sm text-rose-700">{{ fieldErrors.lastName }}</p>
          <p v-else-if="serverErrors.lastName?.length" class="mt-1 text-sm text-rose-700">{{ serverErrors.lastName[0] }}</p>
        </div>
      </div>

      <button type="submit" class="hidden" :disabled="loading">submit</button>
    </form>

    <template #footer>
      <BaseButton variant="secondary" :disabled="loading" @click="onClose">Annuler</BaseButton>

      <BaseButton type="submit" :disabled="loading" @click="submit">
        <span v-if="loading">Création…</span>
        <span v-else>Créer</span>
      </BaseButton>
    </template>
  </BaseModal>
</template>

<script setup lang="ts">
import { reactive, ref } from "vue";
import { userApi } from "@/api/user.api";
import { CreateUserSchema, type CreateUserInput } from "@/schemas/user.schema";
import BaseModal from "@/components/ui/BaseModal.vue";
import BaseButton from "@/components/ui/BaseButton.vue";

const props = defineProps<{ open: boolean }>();

const emit = defineEmits<{
  (e: "close"): void;
  (e: "created"): void;
}>();

const userForm = reactive({
  email: "",
  password: "",
  firstName: "",
  lastName: "",
});

const loading = ref(false);

// erreurs Zod (front)
const fieldErrors = ref<Record<string, string>>({});

// erreurs backend (422)
const serverErrors = ref<Record<string, string[]>>({});
const serverMessage = ref<string | null>(null);

function resetErrors() {
  fieldErrors.value = {};
  serverErrors.value = {};
  serverMessage.value = null;
}

function resetForm() {
  userForm.email = "";
  userForm.password = "";
  userForm.firstName = "";
  userForm.lastName = "";
}

function onClose() {
  if (!loading.value) {
    resetErrors();
    emit("close");
  }
}

function setZodErrors(zodError: any) {
  fieldErrors.value = {};
  for (const issue of zodError.issues ?? []) {
    const key = String(issue.path?.[0] ?? "form");
    if (!fieldErrors.value[key]) fieldErrors.value[key] = issue.message;
  }
}

/** Erreurs backend */
function normalizeServerErrors(errors: Record<string, string[]>) {
  const mapped: Record<string, string[]> = { ...errors };

  if (mapped.first_name && !mapped.firstName) mapped.firstName = mapped.first_name;
  if (mapped.last_name && !mapped.lastName) mapped.lastName = mapped.last_name;

  return mapped;
}

async function submit() {
  if (loading.value) return;

  loading.value = true;
  resetErrors();

  try {
    const payload: CreateUserInput = {
      email: userForm.email,
      password: userForm.password,
      firstName: userForm.firstName || undefined,
      lastName: userForm.lastName || undefined,
    };

    const parsed = CreateUserSchema.safeParse(payload);
    if (!parsed.success) {
      setZodErrors(parsed.error);
      return;
    }

    await userApi.create(parsed.data);

    emit("created");
    emit("close");
    resetForm();
  } catch (e: any) {
    console.error("CREATE USER ERROR:", e);

    const data = e?.response?.data;

    if (data?.errors && typeof data.errors === "object") {
      serverErrors.value = normalizeServerErrors(data.errors);
      serverMessage.value = data.message ?? "Erreur de validation";
    } else {
      serverMessage.value = data?.message ?? e?.message ?? "Erreur serveur";
    }
  } finally {
    loading.value = false;
  }
}
</script>

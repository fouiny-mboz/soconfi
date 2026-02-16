<template>
  <div class="min-h-screen bg-slate-50">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4">
      <div class="grid w-full max-w-4xl grid-cols-1 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 md:grid-cols-2">
        <div class="hidden bg-gradient-to-br from-slate-900 to-slate-700 p-10 text-white md:block">
          <div class="flex h-full flex-col justify-between">
            <div>
              <div class="text-lg font-semibold">Soconfi Admin</div>
              <p class="mt-2 text-sm text-slate-200">
                Connectez-vous pour gérer vos utilisateurs.
              </p>
            </div>

            <div class="space-y-3 text-sm text-slate-200">
              <div class="flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                Gestion des utilisateurs
              </div>
              <div class="flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                Accès sécurisé via JWT
              </div>
              <div class="flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                Création / mise à jour
              </div>
            </div>
          </div>
        </div>

        <!-- connexion -->
        <div class="p-6 md:p-10">
          <div class="mb-6">
            <h1 class="text-xl font-semibold text-slate-900">Connexion</h1>
            <p class="mt-1 text-sm text-slate-500">
              Entrez vos identifiants administrateur.
            </p>
          </div>

          <div
            v-if="errorMessage"
            class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800"
          >
            {{ errorMessage }}
          </div>

          <form class="space-y-4" @submit.prevent="submit">
            <div>
              <label class="block text-sm font-medium text-slate-700">Email</label>
              <input
                v-model.trim="form.email"
                type="email"
                autocomplete="email"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-slate-400"
                :disabled="loading"
                placeholder="admin@soconfi.com"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
              <div class="relative">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="current-password"
                  class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 pr-12 outline-none focus:border-slate-400"
                  :disabled="loading"
                  placeholder="••••••••"
                />
                <button
                  type="button"
                  class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs text-slate-600 hover:bg-slate-100"
                  @click="showPassword = !showPassword"
                  :disabled="loading"
                >
                  {{ showPassword ? "Masquer" : "Voir" }}
                </button>
              </div>
            </div>

            <button
              type="submit"
              class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="loading || !form.email || !form.password"
            >
              <span v-if="loading">Connexion…</span>
              <span v-else>Se connecter</span>
            </button>

            <p class="text-center text-xs text-slate-500">
              En vous connectant, vous accédez à l’espace administrateur.
            </p>
          </form>

          <div class="mt-6 border-t border-slate-200 pt-4 text-xs text-slate-500">
            <span class="font-medium text-slate-700">Astuce :</span>
            si tu as un 401 “JWT Token not found”, c’est que tu n’es pas connecté.
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";
import { authApi } from "@/api/auth.api";

const router = useRouter();
const route = useRoute();

const loading = ref(false);
const errorMessage = ref<string | null>(null);
const showPassword = ref(false);

const form = reactive({
  email: "",
  password: "",
});

onMounted(() => {
  // si l'utilisateur déjà connecté, redirige direct
  const token = localStorage.getItem("token");
  if (token) router.replace("/users");
});

async function submit() {
  if (loading.value) return;

  errorMessage.value = null;
  loading.value = true;

  try {
    const token = await authApi.login({ email: form.email, password: form.password });
    localStorage.setItem("token", token);

    // Rredirect => ?redirect=/users
    const redirect = (route.query.redirect as string) || "/users";
    await router.replace(redirect);
  } catch (e: any) {
    errorMessage.value =
      e?.response?.data?.message ||
      e?.response?.data?.error ||
      "Identifiants incorrects ou serveur indisponible.";
  } finally {
    loading.value = false;
  }
}
</script>

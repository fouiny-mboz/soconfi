<template>
  <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

    <div v-if="loading" class="p-6 text-sm text-slate-600">Chargement…</div>

    <table v-else class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-slate-600">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Email</th>
          <th class="px-4 py-3">Nom</th>
          <th class="px-4 py-3">Rôles</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <tr v-for="u in users" :key="u.id" class="hover:bg-slate-50">
          <td class="px-4 py-3 text-slate-700">{{ u.id }}</td>
          <td class="px-4 py-3 font-medium text-slate-900">{{ u.email }}</td>
          <td class="px-4 py-3 text-slate-700">
            {{ (u.firstName ?? "") + " " + (u.lastName ?? "") }}
          </td>
          <td class="px-4 py-3 text-slate-700">
            <span v-if="u.roles?.length" class="rounded bg-slate-100 px-2 py-1 text-xs">
              {{ u.roles.join(", ") }}
            </span>
            <span v-else class="text-slate-400">—</span>
          </td>
          <td class="px-4 py-3">
            <div class="flex justify-end gap-2">
              <button class="rounded-md px-2 py-1 text-slate-700 hover:bg-slate-100" @click="emit('edit', u.id)">
                Modifier
              </button>
              <button class="rounded-md px-2 py-1 text-rose-700 hover:bg-rose-50" @click="emit('delete', u.id)">
                Supprimer
              </button>
            </div>
          </td>
        </tr>

        <tr v-if="users.length === 0">
          <td colspan="5" class="px-4 py-8 text-center text-slate-500">Aucun utilisateur</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
export type UserRow = {
  id: number;
  email: string;
  firstName?: string | null;
  lastName?: string | null;
  roles?: string[];
  createdAt?: string;
};

defineProps<{
  users: UserRow[];
  loading?: boolean;
}>();

const emit = defineEmits<{
  (e: "edit", id: number): void;
  (e: "delete", id: number): void;
}>();
</script>
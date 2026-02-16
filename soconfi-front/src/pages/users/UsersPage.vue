<template>
  <AppLayout>
    <PageTitle title="Liste des utilisateurs" subtitle="Créer et gérer les comptes utilisateurs.">
      <template #actions>
        <BaseButton @click="openCreate">Nouveau</BaseButton>
      </template>
    </PageTitle>

    <div v-if="error" class="mt-6 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
      {{ error }}
    </div>

    <div class="mt-6">
      <UsersTable :users="users" :loading="loading" @edit="onEdit" @delete="onDelete" />
    </div>

    <!-- CREATE -->
    <CreateUserModal :open="createOpen" @close="closeCreate" @created="handleCreated" />

    <!-- EDIT -->
    <EditUserModal
      :open="editOpen"
      :initial="editInitial"
      @close="closeEdit"
      @submit="handleEditSubmit"
    />

    <!-- DELETE -->
    <BaseModal :open="deleteOpen" title="Supprimer l'utilisateur" @close="closeDelete">
      <div v-if="deleteError" class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">
        {{ deleteError }}
      </div>

      <p class="text-sm text-slate-700">
        Veillez confirmer la suppression de cet utilisateur ?
      </p>

      <template #footer>
        <BaseButton variant="secondary" :disabled="deleteLoading" @click="closeDelete">Annuler</BaseButton>
        <BaseButton :disabled="deleteLoading" @click="confirmDelete">
          <span v-if="deleteLoading">Suppression…</span>
          <span v-else>Supprimer</span>
        </BaseButton>
      </template>
    </BaseModal>
  </AppLayout>
</template>

<script setup lang="ts">
  import { computed, onMounted, ref } from "vue";
  import AppLayout from "@/components/layout/AppLayout.vue";
  import PageTitle from "@/components/ui/PageTitle.vue";
  import BaseButton from "@/components/ui/BaseButton.vue";
  import BaseModal from "@/components/ui/BaseModal.vue";
  import UsersTable, { type UserRow } from "@/components/users/UsersTable.vue";
  import CreateUserModal from "@/components/users/CreateUserModal.vue";
  import EditUserModal from "@/components/users/EditUserModal.vue";
  import { userApi } from "@/api/user.api";
  import { userMapper } from "@/mappers/user.mapper";
  import { UpdateUserSchema } from "@/schemas/user.schema";

  const users = ref<UserRow[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);

  // CREATE
  const createOpen = ref(false);

  // EDIT
  const editOpen = ref(false);
  const editId = ref<number | null>(null);

  // DELETE
  const deleteOpen = ref(false);
  const deleteLoading = ref(false);
  const deleteError = ref<string | null>(null);
  const deleteId = ref<number | null>(null);

  onMounted(() => {
    refreshUsers();
  });

  function openCreate() {
    error.value = null;
    createOpen.value = true;
  }
  function closeCreate() {
    createOpen.value = false;
  }

  async function refreshUsers() {
    loading.value = true;
    error.value = null;

    try {
      const apiUsers = await userApi.list();
      users.value = userMapper.toRows(apiUsers);
    } catch (e: any) {
      error.value = e?.response?.data?.message ?? e?.message ?? "Erreur lors du chargement des utilisateurs.";
    } finally {
      loading.value = false;
    }
  }

  async function handleCreated() {
    closeCreate();
    await refreshUsers();
  }

  /** Edit */
  function onEdit(id: number) {
    error.value = null;
    editId.value = id;
    editOpen.value = true;
  }

  function closeEdit() {
    editOpen.value = false;
    editId.value = null;
  }

  /** données initiales passées à la modale*/
  const editInitial = computed(() => {
    if (!editId.value) return null;
    const u = users.value.find((x) => x.id === editId.value);
    if (!u) return null;

    return {
      email: u.email,
      firstName: u.firstName ?? "",
      lastName: u.lastName ?? "",
    };
  });

  /** Sauvegarde des données modifiées */
  async function handleEditSubmit(payload: { email: string; firstName?: string| null; lastName?: string|null }) {
    if (!editId.value) return;

    // (email + firstName + lastName obligatoires)
    const parsed = UpdateUserSchema.safeParse(payload);
    if (!parsed.success) {
      error.value = parsed.error.issues?.[0]?.message ?? "Données invalides.";
      return;
    }

    try {
      await userApi.update(editId.value, parsed.data);
      closeEdit();
      await refreshUsers();
    } catch (e: any) {
      error.value = e?.response?.data?.message ?? e?.message ?? "Erreur lors de la mise à jour.";
    }
  }

  /** Suppression */
  function onDelete(id: number) {
    deleteId.value = id;
    deleteError.value = null;
    deleteOpen.value = true;
  }

  /** Annulation */
  function closeDelete() {
    deleteOpen.value = false;
    deleteId.value = null;
    deleteError.value = null;
  }

  /** confirmer la supression de l'utilisateur */
  async function confirmDelete() {
    if (!deleteId.value) return;

    deleteLoading.value = true;
    deleteError.value = null;

    try {
      await userApi.remove(deleteId.value);
      closeDelete();
      await refreshUsers();
    } catch (e: any) {
      deleteError.value = e?.response?.data?.message ?? e?.message ?? "Erreur lors de la suppression.";
    } finally {
      deleteLoading.value = false;
    }
  }
</script>

<template>
  <form @submit.prevent="submit">
    <input v-model="form.name" placeholder="Nom" />
    <input v-model="form.email" placeholder="Email" />
    <button>Enregistrer</button>
  </form>
</template>

<script setup>
import { reactive } from 'vue'

const emit = defineEmits(['submit'])

const form = reactive({
  firstName: '',
  lastName: '',
  email: '',
})

function submit() {
  emit('submit', form)
}
</script>

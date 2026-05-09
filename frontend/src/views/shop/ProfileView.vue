<script setup>
import { reactive, ref } from 'vue'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const saved = ref(false)
const error = ref('')
const form = reactive({
  name: auth.user?.name || '',
  email: auth.user?.email || '',
  password: '',
  password_confirmation: '',
})

async function submit() {
  saved.value = false
  error.value = ''
  try {
    await auth.updateProfile(form)
    form.password = ''
    form.password_confirmation = ''
    saved.value = true
  } catch (exception) {
    error.value = exception.response?.data?.message || 'Profile update failed.'
  }
}
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Profile</h1>
      <p>Manage account details and password.</p>
    </div>
    <form class="panel form-grid" @submit.prevent="submit">
      <p v-if="saved" class="notice">Profile saved.</p>
      <p v-if="error" class="error">{{ error }}</p>
      <label>Name<input v-model="form.name" required /></label>
      <label>Email<input v-model="form.email" type="email" required /></label>
      <label>New password<input v-model="form.password" type="password" /></label>
      <label>Confirm new password<input v-model="form.password_confirmation" type="password" /></label>
      <button class="button" type="submit">Save profile</button>
    </form>
  </section>
</template>

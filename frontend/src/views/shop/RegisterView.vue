<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const error = ref('')
const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

async function submit() {
  error.value = ''
  try {
    await auth.register(form)
    router.push('/products')
  } catch (exception) {
    error.value = exception.response?.data?.message || 'Registration failed.'
  }
}
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Create account</h1>
      <p>Save your cart, checkout faster, and track coffee orders.</p>
    </div>
    <form class="panel form-grid" @submit.prevent="submit">
      <p v-if="error" class="error">{{ error }}</p>
      <label>Name<input v-model="form.name" required /></label>
      <label>Email<input v-model="form.email" type="email" required /></label>
      <label>Password<input v-model="form.password" type="password" required /></label>
      <label>Confirm password<input v-model="form.password_confirmation" type="password" required /></label>
      <button class="button" type="submit">Register</button>
    </form>
  </section>
</template>

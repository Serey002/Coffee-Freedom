<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useCartStore } from '../../stores/cart'

const auth = useAuthStore()
const cart = useCartStore()
const route = useRoute()
const router = useRouter()
const error = ref('')
const form = reactive({ email: 'customer@coffeefreedom.test', password: 'password' })

async function submit() {
  error.value = ''
  try {
    await auth.login(form)
    await cart.fetchCart().catch(() => {})
    router.push(route.query.redirect || '/')
  } catch (exception) {
    error.value = exception.response?.data?.message || 'Login failed.'
  }
}
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Login</h1>
      <p>Use your Coffee Freedom account to shop and manage orders.</p>
    </div>
    <form class="panel form-grid" @submit.prevent="submit">
      <p v-if="error" class="error">{{ error }}</p>
      <label>Email<input v-model="form.email" type="email" required /></label>
      <label>Password<input v-model="form.password" type="password" required /></label>
      <button class="button" type="submit">Login</button>
      <RouterLink to="/register">Create a new account</RouterLink>
    </form>
  </section>
</template>

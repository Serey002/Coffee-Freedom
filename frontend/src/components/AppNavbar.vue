<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useCartStore } from '../stores/cart'

const auth = useAuthStore()
const cart = useCartStore()
const router = useRouter()
const isAdmin = computed(() => auth.user?.role === 'admin')

async function logout() {
  await auth.logout()
  cart.clearLocal()
  router.push('/')
}
</script>

<template>
  <header class="site-header">
    <RouterLink to="/" class="brand">
      <span class="brand-mark">CF</span>
      <span>Coffee Freedom</span>
    </RouterLink>

    <nav class="nav-links">
      <RouterLink to="/products">Shop</RouterLink>
      <RouterLink v-if="auth.user" to="/orders">Orders</RouterLink>
      <RouterLink v-if="isAdmin" to="/admin">Admin</RouterLink>
      <RouterLink v-if="isAdmin" to="/admin/products">Products</RouterLink>
    </nav>

    <div class="nav-actions">
      <RouterLink v-if="auth.user" to="/cart" class="icon-link">Cart {{ cart.count }}</RouterLink>
      <RouterLink v-if="!auth.user" to="/login" class="button ghost">Login</RouterLink>
      <RouterLink v-if="!auth.user" to="/register" class="button">Register</RouterLink>
      <RouterLink v-if="auth.user" to="/profile" class="button ghost">{{ auth.user.name }}</RouterLink>
      <button v-if="auth.user" class="button" @click="logout">Logout</button>
    </div>
  </header>
</template>

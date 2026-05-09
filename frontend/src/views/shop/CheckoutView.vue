<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import http from '../../api/http'
import { useAuthStore } from '../../stores/auth'
import { useCartStore } from '../../stores/cart'

const auth = useAuthStore()
const cart = useCartStore()
const router = useRouter()
const error = ref('')
const form = reactive({
  customer_name: auth.user?.name || '',
  customer_email: auth.user?.email || '',
  customer_phone: '',
  shipping_address: '',
  notes: '',
})

async function submit() {
  error.value = ''
  try {
    const { data } = await http.post('/orders', form)
    cart.clearLocal()
    router.push(`/orders`)
  } catch (exception) {
    error.value = exception.response?.data?.message || 'Checkout failed.'
  }
}
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Checkout</h1>
      <p>Confirm your details and place the order.</p>
    </div>
    <form class="panel form-grid" @submit.prevent="submit">
      <p v-if="error" class="error">{{ error }}</p>
      <label>Name<input v-model="form.customer_name" required /></label>
      <label>Email<input v-model="form.customer_email" type="email" required /></label>
      <label>Phone<input v-model="form.customer_phone" /></label>
      <label>Shipping address<textarea v-model="form.shipping_address" rows="4" required /></label>
      <label>Notes<textarea v-model="form.notes" rows="3" /></label>
      <button class="button" type="submit">Place order</button>
    </form>
  </section>
</template>

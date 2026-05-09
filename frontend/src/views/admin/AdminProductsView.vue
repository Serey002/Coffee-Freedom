<script setup>
import { onMounted, reactive, ref } from 'vue'
import http from '../../api/http'
import { useCatalogStore } from '../../stores/catalog'

const catalog = useCatalogStore()
const products = ref([])
const error = ref('')
const form = reactive({
  category_id: '',
  name: '',
  description: '',
  price: 0,
  stock: 0,
})

async function load() {
  const { data } = await http.get('/admin/products')
  products.value = data.data
}

async function createProduct() {
  error.value = ''
  try {
    await http.post('/admin/products', form)
    Object.assign(form, { category_id: '', name: '', description: '', price: 0, stock: 0 })
    await load()
  } catch (exception) {
    error.value = exception.response?.data?.message || 'Product save failed.'
  }
}

async function removeProduct(product) {
  await http.delete(`/admin/products/${product.id}`)
  await load()
}

onMounted(async () => {
  await Promise.all([catalog.fetchCategories(), load()])
})
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Manage products</h1>
      <p>Create, update stock, and remove coffee products.</p>
    </div>
    <div class="split">
      <form class="panel form-grid" @submit.prevent="createProduct">
        <h2>New product</h2>
        <p v-if="error" class="error">{{ error }}</p>
        <label>Category
          <select v-model="form.category_id" required>
            <option value="">Select category</option>
            <option v-for="category in catalog.categories" :key="category.id" :value="category.id">{{ category.name }}</option>
          </select>
        </label>
        <label>Name<input v-model="form.name" required /></label>
        <label>Description<textarea v-model="form.description" rows="3" /></label>
        <label>Price<input v-model.number="form.price" type="number" min="0" step="0.01" required /></label>
        <label>Stock<input v-model.number="form.stock" type="number" min="0" required /></label>
        <button class="button" type="submit">Create product</button>
      </form>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Name</th><th>Price</th><th>Stock</th><th></th></tr></thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>{{ product.name }}</td>
              <td>${{ product.price.toFixed(2) }}</td>
              <td>{{ product.stock }}</td>
              <td><button class="button ghost" @click="removeProduct(product)">Delete</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>

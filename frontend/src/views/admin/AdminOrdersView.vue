<script setup>
import { onMounted, ref } from 'vue'
import http from '../../api/http'

const orders = ref([])
const statuses = ['pending', 'paid', 'preparing', 'shipped', 'completed', 'cancelled']

async function load() {
  const { data } = await http.get('/admin/orders')
  orders.value = data.data
}

async function updateStatus(order, status) {
  await http.patch(`/admin/orders/${order.id}`, { status })
  await load()
}

onMounted(load)
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Manage orders</h1>
      <p>Review orders and move them through fulfillment.</p>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          <tr v-for="order in orders" :key="order.id">
            <td>#{{ order.id }}</td>
            <td>{{ order.customer_name }}</td>
            <td>${{ order.total_price.toFixed(2) }}</td>
            <td>
              <select :value="order.status" @change="updateStatus(order, $event.target.value)">
                <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
              </select>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>

<template>
  <div class="p-4">
    <h2 class="text-xl font-bold mb-2">All Posts</h2>
    <ul v-if="posts.length">
      <li v-for="post in posts" :key="post.id" class="mb-4 p-2 border rounded">
        <h3 class="text-lg font-semibold">{{ post.title }}</h3>
        <p>{{ post.content }}</p>
      </li>
    </ul>
    <p v-else>No posts found.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const posts = ref([])

onMounted(async () => {
  const response = await axios.get('/api/posts')
  posts.value = response.data
})
</script>

<style scoped>
li { background-color: #f9f9f9; }
</style>

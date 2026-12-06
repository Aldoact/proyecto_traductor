
<script setup>
import AppHeader from './components/AppHeader.vue'
</script>

<template>
  <div class="app-layout">
    <AppHeader />

    <main class="app-content">
      <RouterView />
    </main>
  </div>
</template>

<style>
* {
  box-sizing: border-box;
}

html,
body,
#app {
  margin: 0;
  min-height: 100%;
  width: 100%;
}

.app-layout {
  min-height: 100vh;
  width: 100%;
}

.app-content {
  width: 100%;
  min-height: calc(100vh - 70px);
}
</style>

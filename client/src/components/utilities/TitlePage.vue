<template>
  <div class="container-title">
    <h2><slot></slot></h2>
  </div>
</template>

<style scoped>
h2 {
  padding-top: 0.5rem;
  font-weight: bolder;
  color: #ebe0ff;
  font-size: clamp(18px, 3vw, 22px);
}
.container-title {
  text-align: center;
}
</style>

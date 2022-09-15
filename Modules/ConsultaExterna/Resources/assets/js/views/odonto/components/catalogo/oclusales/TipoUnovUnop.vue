<template>
  <g>
    <polygon
      points="20,70 40,70 40,80 20,80"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="20,80 40,80 40,90 20,90"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
  </g>
</template>

<script>
export default {};
</script>

<style>
</style>

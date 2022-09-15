<template>
  <g>
    <polygon
      points="20,70 26,70 26,90 20,90"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="26,70 33,70 33,80 26,80"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="33,70 40,70 40,80 33,80"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="26,80 33,80 33,90 26,90"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="33,80 40,80 40,90 33,90"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_e')"
    />
  </g>
</template>

<script>
export default {};
</script>

<style>
</style>

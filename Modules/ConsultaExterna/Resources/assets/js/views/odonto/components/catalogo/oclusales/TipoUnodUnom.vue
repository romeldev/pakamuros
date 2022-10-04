<template>
  <g>
    <polygon
      points="20,90 30,90 30,110 20,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,90 40,90 40,110 30,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
  </g>
</template>

<script>
export default {
  props: {
    condiciones: {
      type: Map,
      default: () => new Map(),
    },
  },
};
</script>
<style>
</style>

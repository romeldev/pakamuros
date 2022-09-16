<template>
  <g>
    <polygon
      points="20,70 30,70 30,90 20,90"
      class="svg-diente"
      :class="[condiciones.oclusal_a]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,70 40,70 40,90 30,90"
      class="svg-diente"
      :class="[condiciones.oclusal_b]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
  </g>
</template>

<script>
export default {
  props: {
    condiciones: {
      type: Object,
      default: () => new Object(),
    },
  },
};
</script>
<style>
</style>

<template>
  <g>
    <polygon
      points="20,70 30,70 30,80 20,80"
      class="svg-diente"
      :class="[condiciones.oclusal_a]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,70 40,70 40,80 30,80"
      class="svg-diente"
      :class="[condiciones.oclusal_b]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="20,80 30,80 30,90 20,90"
      class="svg-diente"
      :class="[condiciones.oclusal_c]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="30,80 40,80 40,90 30,90"
      class="svg-diente"
      :class="[condiciones.oclusal_d]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_d')"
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

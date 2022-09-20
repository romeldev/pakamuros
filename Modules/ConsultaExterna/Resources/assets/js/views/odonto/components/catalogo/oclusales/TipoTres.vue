<template>
  <g>
    <polygon
      points="20,70 30,70 30,80 20,80"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_a).clave]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,70 40,70 40,80 30,80"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_b).clave]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="20,80 40,80 40,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_c).clave]"
      :condiciones="condiciones"
      @click="$emit('seccionClick', 'oclusal_c')"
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

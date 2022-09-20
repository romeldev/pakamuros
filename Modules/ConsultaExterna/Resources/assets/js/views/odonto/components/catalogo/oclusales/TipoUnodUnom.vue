<template>
  <g>
    <polygon
      points="20,70 30,70 30,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_a).clave]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,70 40,70 40,90 30,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_b).clave]"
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

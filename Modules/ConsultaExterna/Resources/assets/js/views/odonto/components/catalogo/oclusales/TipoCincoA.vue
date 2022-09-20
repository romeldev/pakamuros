<template>
  <g>
    <polygon
      points="20,70 30,70 30,80 20,80"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_a).clave]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,70 40,70 40,80 30,80"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_b).clave]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="20,80 26,80 26,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_c).clave]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="26,80 34,80 34,90 26,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_d).clave]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="34,80 40,80 40,90 34,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_e).clave]"
      @click="$emit('seccionClick', 'oclusal_e')"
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

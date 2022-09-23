<template>
  <g>
    <polygon
      points="20,70 30,70 30,80 20,80"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_a')"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
    ></polygon>
    <polygon
      points="30,70 40,70 40,80 30,80"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <!--inferior-->
    <polygon
      points="20,80 26,80 26,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="26,80 34,80 34,90 26,90"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="34,80 40,80 40,90 34,90"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_e')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_e')"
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

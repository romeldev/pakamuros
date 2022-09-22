<template>
  <g>
    <polygon
      points="20,70 27,70 27,80 20,80"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="27,70 34,70 34,80 27,80"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="34,70 40,70 40,90 34,90"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="20,80 27,80 27,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="27,80 34,80 34,90 27,90"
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

<template>
  <g>
    <polygon
      points="20,90 30,90 30,100 20,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="30,90 40,90 40,100 30,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="20,100 30,100 30,110 20,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="30,100 40,100 40,110 30,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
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

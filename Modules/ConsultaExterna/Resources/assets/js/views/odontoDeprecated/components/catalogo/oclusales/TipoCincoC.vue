<template>
  <g>
    <polygon
      points="20,90 27,90 27,100 20,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="27,90 34,90 34,100 27,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_e')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_e')"
    />
    <polygon
      points="34,90 40,90 40,110 34,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="20,100 27,100 27,110 20,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="27,100 34,100 34,110 27,110"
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

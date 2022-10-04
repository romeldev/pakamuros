<template>
  <g>
    <polygon
      points="20,90 26,90 26,110 20,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_a')"
    />
    <polygon
      points="26,90 33,90 33,100 26,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="33,90 40,90 40,100 33,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_e')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_e')"
    />
    <polygon
      points="26,100 33,100 33,110 26,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <polygon
      points="33,100 40,100 40,110 33,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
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

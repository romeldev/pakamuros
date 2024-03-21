<template>
  <g>
    <polygon
      points="20,90 30,90 30,100 20,100"
      class="svg-diente"
      @click="$emit('seccionClick', 'oclusal_a')"
      :class="[needle(condiciones.get('oclusal_a')).getClasses]"
    ></polygon>
    <polygon
      points="30,90 40,90 40,100 30,100"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_b')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <!--inferior-->
    <polygon
      points="20,100 26,100 26,110 20,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_c')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <polygon
      points="26,100 34,100 34,110 26,110"
      class="svg-diente"
      :class="[needle(condiciones.get('oclusal_d')).getClasses]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <polygon
      points="34,100 40,100 40,110 34,110"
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

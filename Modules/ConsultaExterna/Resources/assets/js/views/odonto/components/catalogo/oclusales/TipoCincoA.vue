<template>
  <g>
    <g @click="$emit('seccionClick', 'oclusal_a')">
      <polygon
        points="20,70 30,70 30,80 20,80"
        class="svg-diente"
        :class="[needle(condiciones.oclusal_a).clave]"
      ></polygon>
      <text x="21" y="77" class="svg_text_sm">OA</text>
    </g>
    <polygon
      points="30,70 40,70 40,80 30,80"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_b).clave]"
      @click="$emit('seccionClick', 'oclusal_b')"
    />
    <text x="31" y="77" class="svg_text_sm">OB</text>
    <polygon
      points="20,80 26,80 26,90 20,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_c).clave]"
      @click="$emit('seccionClick', 'oclusal_c')"
    />
    <text x="21" y="87" class="svg_text_xm">OC</text>
    <polygon
      points="26,80 34,80 34,90 26,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_d).clave]"
      @click="$emit('seccionClick', 'oclusal_d')"
    />
    <text x="28" y="87" class="svg_text_xm">OD</text>
    <polygon
      points="34,80 40,80 40,90 34,90"
      class="svg-diente"
      :class="[needle(condiciones.oclusal_e).clave]"
      @click="$emit('seccionClick', 'oclusal_e')"
    />
    <text x="35" y="87" class="svg_text_xm">OE</text>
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

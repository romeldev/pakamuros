<template>
  <v-chip
    :color="values.color"
    :label="label"
    :outlined="outlined"
    :small="small"
    :x-small="xsmall"
    :large="large"
    :x-large="xlarge"
  >
    <v-icon v-if="values.icon" left>
      {{ values.icon }}
    </v-icon>
    {{ isNull(values.descripcion) ? text : values.descripcion }}
  </v-chip>
</template>

<script>
export default {
  props: {
    values: { type: Object, required: true },
    text: { type: String },
    label: { type: Boolean, default: true },
    outlined: { type: Boolean, default: true },
    small: { type: Boolean, default: false },
    xsmall: { type: Boolean, default: false },
    large: { type: Boolean, default: false },
    xlarge: { type: Boolean, default: false },
  },
};
</script>

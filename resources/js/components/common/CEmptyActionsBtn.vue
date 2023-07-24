<template>
  <v-menu bottom offset-y>
    <template v-slot:activator="{ on, attrs }">
      <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary" x-small>
        Acciones
        <v-icon right dark> mdi-arrow-down-drop-circle-outline </v-icon></v-btn
      >
    </template>
    <v-list dense>
        <slot name="appends"></slot>
    </v-list>
  </v-menu>
</template>

<script>
export default {
  props: {
  },
};
</script>

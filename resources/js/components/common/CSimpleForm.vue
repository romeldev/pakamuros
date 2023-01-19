<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <v-card-title class="text-h5">{{ title }}</v-card-title>
      <v-card-text>
        <slot name="body"></slot>
      </v-card-text>
      <v-card-actions>
        <slot name="actions">
          <v-spacer></v-spacer>
          <v-btn color="error" text @click="$emit('click:close')">
            CERRAR
          </v-btn>
          <v-btn color="primary" @click="$emit('click:save')">
            GUARDAR
          </v-btn>
        </slot>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "30rem" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
    loading: { type: Boolean, default: false },
    showModal: { type: Boolean, default: false },
  },
};
</script>

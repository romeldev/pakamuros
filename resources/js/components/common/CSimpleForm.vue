<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <v-card-title>
        <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="$emit('click:close')">
            <v-icon >mdi-close</v-icon>
          </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3">
        <slot name="body"></slot>
      </v-card-text>
      <v-card-actions>
        <slot name="actions">
          <v-spacer></v-spacer>

          <v-btn color="primary" @click="$emit('click:save')">
            Crear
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
    icon: { type: String, default: "" },
    width: { type: String, default: "30rem" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
    loading: { type: Boolean, default: false },
    showModal: { type: Boolean, default: false },
  },
};
</script>

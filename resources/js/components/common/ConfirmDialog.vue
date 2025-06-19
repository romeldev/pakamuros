<template>
  <v-dialog v-model="visible" persistent max-width="400">
    <v-card>
      <v-card-title class="headline grey lighten-2">
        <v-icon class="mr-2">{{ options.icon }}</v-icon>
        {{ options.title }}
      </v-card-title>

      <v-card-text class="mt-3">
        {{ options.message }}
      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn text @click="cancel">Cancelar</v-btn>
        <v-btn color="red" text @click="confirm">Confirmar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  name: 'ConfirmDialog',
  data() {
    return {
      visible: false,
      options: {
        title: '',
        message: '',
        icon:'mdi-alert',
        callback: null,
        fallback: null,
      },
    };
  },
  methods: {
    show(options) {
      this.options = { ...this.options, ...options };
      this.visible = true;
    },
    confirm() {
      this.visible = false;
      if (typeof this.options.callback === 'function') {
        this.options.callback();
      }
    },
    cancel() {
      this.visible = false;
      if (typeof this.options.fallback === 'function') {
        this.options.fallback();
      }
    },
  },
};
</script>

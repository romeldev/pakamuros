<template>
  <v-row justify="center">
    <v-dialog v-model="modalState" persistent max-width="60vw">
      <v-card>
        <v-card-title class="py-1">
          {{ title }}
        </v-card-title>
        <v-card-text>
          <fieldset>
            <legend>Datos de cabecera

            </legend>
          </fieldset>
        </v-card-text>
        <v-card-actions class="justify-center">
          <v-btn color="primary" @click="save()"> ACEPTAR </v-btn>
          <v-btn color="error" @click="close()"> CANCELAR </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: {
    showModal: { type: Boolean, default: false },
    action: { type: String },
    ordenId: { type: Number / String },
    return: { type: Object / Array, default: [] },
  },
  data: () => ({}),
  watch: {
    modalState(val) {},
  },
  computed: {
    title() {
      switch (this.action) {
        case "edit":
          return "Modificar Órdenes Anatomía Patologica";
        case "search":
          return "Consultar Órdenes Anatomía Patologica";
        default:
          return "Agregar Órdenes Anatomía Patologica";
      }
    },
    modalState: {
      get() {
        return this.showModal;
      },
      set(val) {
        this.$emit("update:showModal", val);
      },
    },
  },
  mounted() {},
  methods: {
    save() {},
    close() {
      this.$emit("update:showModal", false);
    },
  },
};
</script>

<style>
</style>

<template>
  <v-row justify="center">
    <v-dialog v-model="dialogState" persistent max-width="100vw">
      <v-card>
        <v-card-title>
          <h6>Detalles del Movimiento</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-data-table
            :headers="headers"
            no-data-text="No se ha seleccionado ninguna fuente de oxigeno"
            full-width
            dense
            :items="movimiento.contenedores"
            :footer-props="{
              'items-per-page-options': [5],
            }"
            :items-per-page="5"
          >
          </v-data-table>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>
<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    movimiento: { type: Object / Array },
  },
  data: () => ({
      headers : []
  }),
  computed: {
    dialogState: {
      get() {
        return this.dialog;
      },
      set(val) {
        this.$emit("update:dialog", val);
      },
    },
  },
  mounted() {
    // Tabla
   this.headers = [
      { text: "Serie", value: "serie", sortable: false },
      { text: "Tipo", value: "tipo", sortable: false },
      { text: "Capacidad", value: "capacidad", sortable: false },
      {
        text: "Disponibilidad",
        value: "disponibilidad",
        sortable: false
      },
      { text: "Propietario", value: "nom_propietario", sortable: false},
      { text: "Ubicacion Actual", value: "ubicacion_actual", sortable: false},
    ];
  },
  methods: {
    close() {
      this.$emit("update:dialog", false);
    },
  },
};
</script>

<style>
</style>

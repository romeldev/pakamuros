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
            v-model="itemsSelected"
            :show-select="action === 'RECEPCIONAR'"
          >
            <template v-slot:item.recepcionado="{ item }">
              <v-chip color="error" x-small v-if="item.pivot.recepcionado == 0">
                <b>NO RECEPCIONADO</b>
              </v-chip>
              <v-chip color="success" x-small v-if="item.pivot.recepcionado == 1">
                <b>RECEPCIONADO</b>
              </v-chip>
            </template>
          </v-data-table>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="primary darken-1"
            v-if="action === 'RECEPCIONAR'"
            @click="recepcionar()"
            >GUARDAR</v-btn
          >
          <v-btn color="error darken-1" @click="close()">Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>
<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    action: { type: String, default: "WATCH" },
    movimiento: { type: Object / Array },
  },
  data: () => ({
    headers: [],
    itemsSelected: [],
    editedItem: {
      id: null,
      id_contenedores: [],
      id_empleado_registra: null,
    },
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
        sortable: false,
      },
      { text: "Propietario", value: "nom_propietario", sortable: false },
      { text: "Ubicacion Actual", value: "ubicacion_actual", sortable: false },
      { text: "Estado", value: "recepcionado", sortable: false },
    ];
  },
  methods: {
    close() {
      this.$emit("update:dialog", false);
    },
    recepcionar() {
      let id = this.$store.getters.GET_USER_ID;
      let ctn = [];
      this.itemsSelected.forEach((element) => {
        ctn.push(element.id);
      });
      this.editedItem.id_empleado_registra = id;
      this.editedItem.id_contenedores = ctn;
      this.editedItem.id = this.movimiento.id;
      let url_action = "/api/oxigeno/movimiento-contenedor/recepcionar";
      axios
        .post(url_action, this.editedItem)
        .then(({ data }) => {
          if (data.status == "200") {
            this.$emit("update:action", "SUCCESS");
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.dialogState = false;
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
          if (error.response.status == 422) {
            //console.log(errors);
            this.errors = error.response.data.errors;
          }
          // console.log(error.config);
        });
    },
  },
};
</script>

<style>
</style>

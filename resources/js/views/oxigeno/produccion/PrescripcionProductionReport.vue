<template>
  <v-dialog v-model="dialogState" max-width="350px">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="12" class="pt-2 pb-0 pr-1">
            <input type="checkbox" v-model="editedItem.withDetails" />
            <label for="vehicle3"> DETALLADO</label>
          </v-col>
          <v-col cols="12" class="pt-2 pb-0 pr-1">
            <v-select
              dense
              outlined
              hide-details
              auto-select-first
              label="Tipo de contenedor"
              v-model="editedItem.tipo_flujo"
              :items="tipos_contenedores"
              item-value="value"
              item-text="text"
            >
            </v-select>
          </v-col>
          <v-col cols="12" class="py-1 pr-1">
            <v-text-field
              type="date"
              :max="max_day"
              v-model="editedItem.fecha"
              :error-messages="errors.fecha"
              placeholder="día/mes/año"
              label="Fecha producción"
            >
            </v-text-field>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GENERAR REPORTE</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
  },
  components: {},
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      withDetails: true,
      fecha: null,
      tipo_flujo: 0
    },
    tipos_contenedores: [
      { value: 0, text: "TODOS" },
      { value: 1, text: "RED" },
      { value: 2, text: "CILINDRO" },
    ],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Reporte Producción Diaria"
        : "Formulario actualizar ubicación";
    },
    max_day() {
      /*let d = new Date();
      d.setDate(d.getDate() - 1);*/
      return Moment(new Date()).format("YYYY-MM-DD");
    },
    dialogState: {
      get() {
        if (this.dialog) {
          this.$emit("update:actions", "CREATE");
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.$emit("update:actions", "SUCCESS");
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {},
  mounted() {
    this.initState();
  },
  methods: {
    initState() {
      let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha = date.substr(0, 10);
    },
    save() {
      this.loading = true;
      let url = this.editedItem.withDetails
        ? "/oxigeno/prescripcion/reporte/fecha-detallado"
        : "/oxigeno/prescripcion/reporte/fecha";
      window.open(`${url}?tipo_flujo=${this.editedItem.tipo_flujo}&fecha=${this.editedItem.fecha}`, "_blank");
      this.dialogState = false;
    },
  },
};
</script>

<style scoped>
.input-x-small {
  height: 1.5rem !important;
  width: 10rem !important;
  font-size: 0.8rem !important;
}
.span-x-small {
  height: 1.5rem !important;
  width: 7rem !important;
  font-size: 0.8rem !important;
}
.width-input-x-small {
  width: 10rem !important;
  font-size: 0.8rem !important;
}
.height-input-x-small {
  height: 1.5rem !important;
  font-size: 0.8rem !important;
}
#btn-x-small {
  width: 1.5rem;
  height: 1.5rem;
}
</style>

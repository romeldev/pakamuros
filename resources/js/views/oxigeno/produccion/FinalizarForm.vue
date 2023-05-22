<template>
  <v-dialog v-model="dialogState" max-width="30vw">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="auto" class="py-1 pr-1">
            <v-text-field
              type="date"
              v-model="editedItem.fecha_cierre"
              :error-messages="errors.fecha_cierre"
              placeholder="día/mes/año"
              label="Fecha cierre"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
              style="width: 6rem !important"
              v-model="editedItem.hora_cierre"
              type="time"
              label="Hora cierre"
              :error-messages="errors.hora_cierre"
            ></v-text-field>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GUARDAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {},
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_prescripcion: null,
      id_empleado: null,
      fecha_cierre: null,
      hora_cierre: null,
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Finalizar atencion"
        : "Formulario actualizar ubicación";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          this.$emit("update:actions", "CREATE");
          this.editedItem.id_prescripcion = this.item.id;
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.$emit("update:actions", "SUCCESS");
          this.editedItem = {
            id_prescripcion: null,
            id_empleado: null,
            fecha_cierre: null,
            hora_cierre: null,
          };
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
      this.editedItem.fecha_cierre = date.substr(0, 10);
      this.editedItem.hora_cierre = date.substr(11, 17);
      this.editedItem.nombre = null;
    },
    save() {
      this.loading = true;
      this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
      axios
        .post("/api/oxigeno/prescripcion/cerrar", this.editedItem)
        .then(({ data }) => {
          if (data.status == "200") {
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
        })
        .finally(() => {
          this.loading = false;
        });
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

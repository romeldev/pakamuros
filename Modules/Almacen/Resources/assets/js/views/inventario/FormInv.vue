<template>
  <v-dialog v-model="dialogState" max-width="35rem">
    <v-card min-height="35vh">
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-8 col-lg-8">
                <v-select
                  outlined
                  dense
                  hide-details
                  label="ESTADO"
                  :items="entriesEstados"
                  v-model="inventario.estado_inventario_id"
                  :error-messages="errors.estado_inventario_id"
                >
                </v-select>
              </div>
              <div class="col-md-4 col-lg-4">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  disabled
                  label="FECHA REGISTRO"
                  v-model="inventario.fecha_creacion"
                  :error-messages="errors.fecha_creacion"
                >
                </v-text-field>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-8 col-lg-8">
                <v-select
                  v-model="inventario.almacen_id"
                  :error-messages="errors.almacen_id"
                  :items="entriesAlmacenes"
                  dense
                  outlined
                >
                  <template slot="label">
                    <div class="red--text"><sup>*</sup>ALMACEN</div>
                  </template>
                </v-select>
              </div>
              <div class="col-md-4 col-lg-4">
                <v-text-field
                  outlined
                  dense
                  class="text-red"
                  label="N° INVENTARIO"
                  v-model="inventario.numero_inventario"
                  :error-messages="errors.numero_inventario"
                >
                  <template slot="label">
                    <div class="red--text"><sup>*</sup>N° INVENTARIO</div>
                  </template>
                </v-text-field>
              </div>
            </div>
          </div>
        </div>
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
    url_root: "almacen/inventarios",
    loading: false,
    toggle_exclusive: undefined,
    entriesAlmacenes: new Array(),
    entriesEstados: new Array(),
    inventario: new Form({
      nombre: null,
      centro_costo_id: null,
      centro_costo: null,
      inventory_id: null,
      estado_inventario_id: 1,
      fecha_creacion: Moment(new Date()).format("DD-MM-YYYY HH:MM"),
      responsables: [],
      responsables_id: [],
    }),
    showForm: {
      centro_costo: false,
      itemSearch: false,
    },
    action: {
      centro_costo: "CREATE",
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "FORMULARIO NUEVO INVENTARIO"
        : "FORMULARIO ACTUALIZAR INVENTARIO";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.inventario = this.item;
          }
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.inventario = {
            id: null,
            nombre: null,
            centro_costo_id: null,
            centro_costo: null,
            responsables: [],
          };
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    "action.centro_costo": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          this.getCentrosCosto();
        }
      },
    },
  },
  mounted() {
    this.getAlmacenes();
  },
  methods: {
    initState() {
      //this.getGrupos();
    },
    async getAlmacenes() {
      await axios.get(`/${this.url_root}/form-inv`).then(({ data }) => {
        this.entriesAlmacenes = data.almacenes;
        this.entriesEstados = data.estados;
      });
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.inventario.empleado_id = id;
      let resp = [];
      this.inventario.responsables.forEach((element) => {
        resp.push(element.IdEmpleado);
      });
      this.inventario.responsables_id = resp;
      let url_action =
        this.actions === "UPDATE"
          ? `/${this.url_root}/update`
          : `/${this.url_root}/store`;
      axios
        .post(url_action, this.inventario)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.dialogState = false;
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
        })
        .catch((error) => {
          if (error.response.status == 422) {
            Toast.fire({
              icon: "error",
              title: "Los datos ingresados no son validos",
            });
            this.errors = error.response.data.errors;
          } else {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
          }
          // console.log(error.config);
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

<template>
  <v-dialog v-model="dialogState" max-width="60rem">
    <v-card min-height="35vh">
      <v-card-title>
           <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <v-row>
              <v-col cols="12">
                <v-btn-toggle multiple>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    class="text-red"
                    label="N° INVENTARIO"
                    v-model="inventario.numero_inventario"
                  >
                    <template slot="label">
                      <div class="red--text"><sup>*</sup>N° INVENTARIO</div>
                    </template>
                  </v-text-field>
                  <v-select
                    outlined
                    dense
                    hide-details
                    label="ESTADO"
                    :items="entriesEstados"
                    v-model="inventario.estado_inventario_id"
                  >
                  </v-select>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    disabled
                    label="FECHA REGISTRO"
                    v-model="inventario.fecha_creacion"
                  >
                  </v-text-field>
                </v-btn-toggle>
              </v-col>
              <v-col cols="12">
                <v-select
                  v-model="inventario.almacen_id"
                  :items="entriesAlmacenes"
                  hide-details
                  dense
                  outlined
                >
                  <template slot="label">
                    <div class="red--text"><sup>*</sup>ALMACEN</div>
                  </template>
                </v-select>
              </v-col>
            </v-row>
          </div>
          <div class="col-md-6 col-lg-6">
              <v-data-table
              dense
              :headers="RespHeaders"
              :items="inventario.responsables"
              :loading="loading"
              loading-text="Cargando..."
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.actions="{ item }">
                <v-btn icon @click="removeResponsable(item)"
                  ><v-icon color="error"
                    >mdi-minus-circle-outline</v-icon
                  ></v-btn
                >
              </template></v-data-table
            >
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
      fecha_creacion: Moment(new Date()).format("YYYY-MM-DD"),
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
    RespHeaders: [
      { text: "Detalles", value: "nombre", sortable: false },
      { text: "", value: "actions", sortable: false, width: "15px" },
    ],
    selectedResp: null,
    itemSelected: {
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
    },
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "FORMULARIO NUEVO INGRESO"
        : "Formulario Actualizar almacen";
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
      await axios.get(`/almacen/inventarios/form-inv`).then(({ data }) => {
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
          ? "/almacen/inventario/detalle/update"
          : "/almacen/inventario/detalle/store";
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
    addResponsable() {
      if (this.selectedResp != null) {
        let foundIndex = null;
        foundIndex = this.inventario.responsables.findIndex(
          (x) => x.IdEmpleado === this.selectedResp.IdEmpleado
        );
        if (foundIndex === -1) {
          this.inventario.responsables.push(this.selectedResp);
          this.selectedResp = null;
        } else {
          window.alert("Responsable ya registrado");
        }
      }
    },
    removeResponsable(item) {
      let foundIndex = null;
      foundIndex = this.inventario.responsables.findIndex(
        (x) => x.IdEmpleado === item.IdEmpleado
      );
      if (foundIndex != -1) {
        this.inventario.responsables.splice(foundIndex, 1);
      }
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

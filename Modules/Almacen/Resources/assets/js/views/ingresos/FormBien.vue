<template>
  <v-dialog v-model="dialogState" max-width="60rem">
    <v-card min-height="35vh">
      <v-card-title>
        <v-row>
          <v-col cols="6">
            <span class="headline">{{ formTitle }}</span>
          </v-col>
        </v-row>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="6">
            <v-row>
              <v-col cols="12">
                <v-btn-toggle v-model="toggle_exclusive" multiple>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="GRUPO"
                    v-model="bien.GRUPO_BIEN"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="CLASE"
                    v-model="bien.CLASE_BIEN"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="FAMILIA"
                    v-model="bien.FAMILIA_BIEN"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="BIEN"
                    v-model="bien.ITEM_BIEN"
                    v-on:keyup.enter="buscarItem()"
                    append-outer-icon="mdi-magnify"
                    @click:append-outer="showForm.itemSearch = true"
                  >
                  </v-text-field> </v-btn-toggle
              ></v-col>
              <v-col cols="12">
                <v-select
                  v-model="bien.inventory_id"
                  :items="entriesInventories"
                  label="Inventario"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </v-col>
            </v-row>
          </v-col>
          <v-col cols="6">
            <v-data-table
              dense
              :headers="RespHeaders"
              :items="bien.responsables"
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
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GUARDAR</v-btn>
      </v-card-actions>
    </v-card>
    <modal-item-search
      :showModal.sync="showForm.itemSearch"
      :return.sync="itemSelected"
    ></modal-item-search>
  </v-dialog>
</template>

<script>
import ModalItemSearch from "../../components/ModalItemSearch.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {
    ModalItemSearch,
    //FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({
    FormCentroCostoloading: false,
    loading: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    bien: new Form({
      nombre: null,
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      centro_costo_id: null,
      centro_costo: null,
      inventory_id: null,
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
    entriesGrupos: [],
    entriesClases: [],
    entriesFamilias: [],
    entriesItems: [],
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
            this.bien = this.item;
          }
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.bien = {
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
    this.initState();
  },
  methods: {
    initState() {
      //this.getGrupos();
    },
    openFormCentroCosto() {
      this.showForm.centro_costo = true;
      this.action.centro_costo = "CREATE";
    },
    buscarItem() {
      this.showForm.centro_costo = true;
      this.action.centro_costo = "CREATE";
    },
    async getInventarios() {
      await bien.submit(`/almacen/inventario/filter`).then(({ data }) => {
        this.entriesInventories = data.inventories;
      });
    },
    async getItems() {
      await axios
        .get(
          `/almacen/siga/items/buscar/${this.bien.GRUPO_BIEN}/${this.bien.CLASE_BIEN}/${this.bien.FAMILIA_BIEN}`
        )
        .then((response) => {
          this.entriesItems = response.data.items;
        });
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.bien.empleado_id = id;
      let resp = [];
      this.bien.responsables.forEach((element) => {
        resp.push(element.IdEmpleado);
      });
      this.bien.responsables_id = resp;
      let url_action =
        this.actions === "UPDATE"
          ? "/almacen/inventario/detalle/update"
          : "/almacen/inventario/detalle/store";
      axios
        .post(url_action, this.bien)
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
        foundIndex = this.bien.responsables.findIndex(
          (x) => x.IdEmpleado === this.selectedResp.IdEmpleado
        );
        if (foundIndex === -1) {
          this.bien.responsables.push(this.selectedResp);
          this.selectedResp = null;
        } else {
          window.alert("Responsable ya registrado");
        }
      }
    },
    removeResponsable(item) {
      let foundIndex = null;
      foundIndex = this.bien.responsables.findIndex(
        (x) => x.IdEmpleado === item.IdEmpleado
      );
      if (foundIndex != -1) {
        this.bien.responsables.splice(foundIndex, 1);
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

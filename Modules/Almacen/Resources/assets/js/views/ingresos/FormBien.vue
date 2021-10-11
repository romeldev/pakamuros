<template>
  <v-dialog v-model="dialogState" max-width="60rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <div class="row">
              <div class="col-12">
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
                    @click:append-outer="openItemSearch()"
                  >
                  </v-text-field>
                </v-btn-toggle>
              </div>
              <div class="col-12">
                <v-select
                  v-model="bien.inventory_id"
                  :items="entriesInventories"
                  label="Inventario"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </div>
              <div class="col-12 text-center">
                <v-btn color="purple" outlined @click="loadDetails()">
                  <v-icon left>mdi-magnify-scan</v-icon> CARGAR DETALLE</v-btn
                >
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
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
          </div>
        </div>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="closeForm()">CANCELAR</v-btn>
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
    url_root: "almacen/ingresos",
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
      inventory_id: null,
      responsables: [],
      responsables_id: [],
    }),
    showForm: {
      itemSearch: false,
    },
    action: {},
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    selectedResp: null,
    itemSelected: {
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      NOMBRE_ITEM: null,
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
    RespHeaders() {
      let header = [
        {
          text: `Detalles:${this.itemSelected.NOMBRE_ITEM}`,
          value: "nombre",
          sortable: false,
        },
        { text: "", value: "actions", sortable: false, width: "15px" },
      ];
      return header;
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
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    itemSelected(val) {
      this.bien.inner_assign(val);
    },
  },
  mounted() {
    this.initState();
  },
  methods: {
    initState() {
      this.getResources();
    },
    openItemSearch() {
      this.showForm.itemSearch = true;
    },
    async getResources() {
      await axios.get(`/${this.url_root}/form-bien`).then(({ data }) => {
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
    async loadDetails() {
      await axios
        .get(
          `/almacen/siga/items/buscar/${this.bien.GRUPO_BIEN}/${this.bien.CLASE_BIEN}/${this.bien.FAMILIA_BIEN}`
        )
        .then((response) => {
          this.entriesItems = response.data.items;
        });
    },
    save(value) {
      let id = this.$store.getters.GET_USER_ID;
      this.bien.empleado_id = id;
      let resp = [];
      this.bien.responsables.forEach((element) => {
        resp.push(element.IdEmpleado);
      });
      this.bien.responsables_id = resp;
      let url_action =
        this.actions === "UPDATE"
          ? `/${this.url_root}/update`
          : `/${this.url_root}/store`;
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
    closeForm() {
      this.bien.reset();
      this.dialogState = false;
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


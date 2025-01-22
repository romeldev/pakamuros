<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters iconTag="gif-cita" textTag="INGRESOS" 
        :form.sync="filters"
        :resource="apiResource"
        :dateFilters="false"
        create
         :excel='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.formIngInv.openForm({ action: 'CREATE' })"
      >
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.inventories"
              outlined
              dense
              hide-details
              clearable
              label="Inventario"
              v-model="filters.inventario_id"
            >
            </v-autocomplete>
          </div>
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text>
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        ref="seleccionfiltersref"
      >
        <template slot="inventario" slot-scope="{ item }">
          <div>{{ item.inventario.almacen.nombre }}</div>
        </template>
        <template slot="centro_costo" slot-scope="{ item }">
          <div>{{ item.inventario.almacen.centro_costo.nombre }}</div>
        </template>
        <template slot="actions" slot-scope="{ item }">
          <v-menu bottom offset-y>
            <template v-slot:activator="{ on, attrs }">
              <v-btn
                class="ma-0"
                v-bind="attrs"
                v-on="on"
                color="primary"
                x-small
              >
                Acciones
                <v-icon right dark>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list>
              <v-list-item @click="$refs.watchIngInv.openForm({ item: item })">
                <v-list-item-title class="success--text">
                  <v-icon color="success" left dark> mdi-eye-outline </v-icon>
                  Ver Detalles
                </v-list-item-title>
              </v-list-item>
              <v-list-item
                v-if="item.show_btns.edit"
                @click="
                  $refs.formIngInv.openForm({ item: item, action: 'UPDATE' })
                "
              >
                <v-list-item-title class="blue--text">
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Editar
                </v-list-item-title>
              </v-list-item>
              <v-list-item
                @click="eliminar(item)"
                color="red"
                v-if="item.show_btns.delete"
              >
                <v-list-item-title class="red--text">
                  <v-icon color="red" left dark>mdi-trash-can-outline</v-icon>
                  Eliminar
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <form-bien
      ref="formIngInv"
      @submit="$refs.seleccionfiltersref.getRecordsByFilter()"
    ></form-bien>
    <form-view ref="watchIngInv"></form-view>
  </v-card>
</template>

<script>
import CBasicFilters from "../../../../../../../resources/js/components/common/CBasicFilters.vue";
import CSimpleDataTable from "../../../../../../../resources/js/components/common/CSimpleDataTable.vue";
import FormBien from "./FormBien.vue";
import FormView from "./FormView.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    FormBien,
    FormView,
    CBasicFilters,
    CSimpleDataTable,
  },
  data: () => ({
    tab: 0,
    loading: false,
    apiResource: "almacen/inventario/ingresos",
    headers: [],
    filters: new Form({
      inventario_id: null,
    }),
    showForm: {
      bien: false,
    },
    search: {
      tipo: "",
      param: "",
      estadoBusSelec: "0",
      page: 1,
      totalPages: 0,
      pageSize: 9,
    },
    actionForm: {
      bien: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.bien": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.$refs.childIngresosSimpleDataTable.getRecords();
          this.actionForm.bien = "CREATE";
        }
      },
    },
  },
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
    this.headers = [
      { text: `N° Inv.`, value: "inventario_id", sortable: false },
      { text: `Almancen`, value: "inventario", sortable: false },
      { text: "Centro Costo", value: "centro_costo", sortable: false },
      { text: "Año Eje", value: "ano_eje", sortable: false },
      { text: "Pecosa", value: "pecosa", sortable: false },
      { text: "F. Registro", value: "fecha_creacion_text", sortable: false },
      { text: "Registro", value: "empleado_text", sortable: false },
      { text: "", value: "actions", sortable: false, width: "7rem" },
    ];
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {
    openBienForm(action, item = null) {
      this.showForm.bien = true;
      this.actionForm.bien = action;
      this.itemSelected = item;
    },
    eliminar(item) {
      this.loading = true;
      axios
        .delete(`/${this.apiResource}/${item.id}`)
        .then(({ data }) => {
          Toast.fire({
            icon: "success",
            title: data,
          });
          this.$refs.childIngresosSimpleDataTable.getRecords();
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
};
</script>

<style>
</style>

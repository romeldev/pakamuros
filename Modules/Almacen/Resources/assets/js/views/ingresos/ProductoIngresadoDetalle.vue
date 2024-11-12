<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters  iconTag="gif-cita" textTag="INGRESO DETALLADO A INVENTARIO DESDE ALMACÉN PRINCIPAL"
        :form.sync="filters"
        :resource="apiResource"
        :dateFilters="false"
          :excel='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
      >
        <template v-slot:title
          >INGRESO DETALLADO A INVENTARIO DESDE ALMACÉN PRINCIPAL</template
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
          <div class="col-md-4 col-lg-3">
            <v-text-field
              v-model="filters.nombre_item"
              label="Nombre Item"
              hide-details
              dense
              outlined
              clearable
            ></v-text-field>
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
        <template slot="inventario_id" slot-scope="{ item }">
          <div>{{ item.inventario.numero_inventario }}</div>
        </template>
        <template slot="almacen" slot-scope="{ item }">
          <div>{{ item.inventario.almacen.nombre }}</div>
        </template>
        <template slot="centro_costo" slot-scope="{ item }">
          <div>{{ item.inventario.almacen.centro_costo.nombre }}</div>
        </template>
        <template slot="bien" slot-scope="{ item }">
          <div>{{ item.bien.NOMBRE_ITEM }}</div>
        </template>
        <template slot="unidad_medida" slot-scope="{ item }">
          <div>{{ item.bien.unidad_medida.NOMBRE }}</div>
        </template>
        <template slot="precio" slot-scope="{ item }">
          <div>S/.{{ item.precio }}</div>
        </template>
        <template slot="total" slot-scope="{ item }">
          <div>S/.{{ item.total }}</div>
        </template>
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    apiResource: "almacen/inventario/productos/ingresos/detalles",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      bien: false,
    },
    filters: new Form({
      inventario_id: null,
      nombre_item: null,
    }),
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
      { text: `Almancen`, value: "almacen", sortable: false },
      { text: "Centro Costo", value: "centro_costo", sortable: false },
      { text: "Nombre Producto", value: "bien", sortable: false },
      { text: "Unidad med.", value: "unidad_medida", sortable: false },
      { text: "Cantidad", value: "cantidad", sortable: false },
      { text: "Precio", value: "precio", sortable: false },
      { text: "Total", value: "total", sortable: false, width: "7rem" },
      { text: "F.Creación", value: "FechaCreacionText", sortable: false},
    ];
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {},
};
</script>

<style>
</style>

<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters iconTag="gif-cita" textTag="SALDOS DISPONIBLES" 
        :form.sync="filters"
        :resource="apiResource"
        :dateFilters="false"
         :excel='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
      >
        <template v-slot:title> SALDOS DISPONIBLES </template>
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
              v-model="filters.codigo_bien"
              label="Codigo Item"
              hide-details
              dense
              outlined
              clearable
            ></v-text-field>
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
        <template slot="inventario" slot-scope="{ item }">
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
        <template slot="cantidad" slot-scope="{ item }">
          <strong :class="item.cantidad == 0 ? 'red--text' : ''">{{
            item.cantidad
          }}</strong>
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
import CBasicFilters from "../../../../../../../resources/js/components/common/CBasicFilters.vue";
import CSimpleDataTable from "../../../../../../../resources/js/components/common/CSimpleDataTable.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    CBasicFilters,
    CSimpleDataTable,
  },
  data: () => ({
    tab: 0,
    loading: false,
    apiResource: "almacen/saldos",
    headers: [],
    filters: new Form({
      inventario_id: null,
      codigo_bien: null,
      nombre_item: null,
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
  }),
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
    this.headers = [
      { text: `N° Inv.`, value: "inventario", sortable: false },
      { text: `Almancen`, value: "almacen", sortable: false },
      { text: "Centro Costo", value: "centro_costo", sortable: false },
      { text: "Codigo Producto", value: "codigo_bien", sortable: false },
      { text: "Nombre Producto", value: "bien", sortable: false },
      { text: "Unidad med.", value: "unidad_medida", sortable: false },
      { text: "Cantidad", value: "cantidad", sortable: false },
      { text: "Precio", value: "precio", sortable: false },
      { text: "Total", value: "total", sortable: false, width: "7rem" },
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

<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload="donwload"
        :pdf='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title>
          MOVIMIENTOS DE MEDICAMENTOS DETALLADO
        </template>
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-2 col-lg-2">
            <v-autocomplete
              dense
              hide-details
              outlined
              :items="meta.farmacias"
              clearable
              v-model="filters.farmaciaId"
              label="Farmacia"
            ></v-autocomplete>
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.atencionIds"
              label="Cuentas"
            ></v-text-field>
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.DocumentoNumero"
              label="N° Documento"
            ></v-text-field>
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              append-icon="mdi-magnify"
              @click:append="$refs.seleccionfarmref.openModal()"
              v-model="filters.codigo"
              label="Codigo Insumo"
            ></v-text-field>
          </div>
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        ref="seleccionfiltersref"
      >
        <template slot="estado" slot-scope="{ item }">
          <c-state :values="item.estado" small></c-state>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <CModalFarmInsumo
      ref="seleccionfarmref"
      @selected="selectedInsumo($event)"
    >
    </CModalFarmInsumo>
  </v-card>
</template>

<script>
import CModalFarmInsumo from "../../../components/common/CModalFarmInsumo.vue";
export default {
  components: { CModalFarmInsumo },
  name: "hcMovimientos",
  data: () => ({
    donwload: false,
    apiResource: "farmacia/movimientos",
    headers: [],
    filters: {
      period: "month",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      empleadosId: null,
      DocumentoNumero: null,
      farmaciaId: null,
      atencionIds: null,
      codigo: null,
    },
  }),
  computed: {
    empleadosSelected: {
      get() {
        return JSON.parse(this.filters.empleadosId);
      },
      set(val) {
        if (val.length > 0) {
          this.filters.empleadosId = JSON.stringify(val);
        } else {
          this.filters.empleadosId = null;
        }
      },
    },
  },
  mounted() {
    this.headers = [
      {
        text: "Fecha",
        align: "start",
        sortable: false,
        value: "fechaCreacion",
      },
      {
        text: "N° Mov",
        align: "start",
        sortable: false,
        value: "movNumero",
      },
      {
        text: "Concepto",
        align: "start",
        sortable: false,
        value: "tipoConcepto",
      },
      {
        text: "Tipo Mov",
        align: "start",
        sortable: false,
        value: "tipoMov",
      },
      {
        text: "TipoOperacion",
        align: "start",
        sortable: false,
        value: "tipoOperacion",
      },
      {
        text: "N° Doc",
        align: "start",
        sortable: false,
        value: "DocumentoNumero",
      },
      {
        text: "Origen",
        align: "start",
        sortable: false,
        value: "origen",
      },
      {
        text: "destino",
        align: "start",
        sortable: false,
        value: "destino",
      },
      {
        text: "Prescriptor",
        align: "start",
        sortable: false,
        value: "prescriptor",
      },
      {
        text: "Serv.Ing",
        align: "start",
        sortable: false,
        value: "servicioIngreso",
      },
      {
        text: "Paciente",
        align: "start",
        sortable: false,
        value: "pacienteName",
      },
      {
        text: "N°Cuenta",
        align: "start",
        sortable: false,
        value: "idAtencion",
      },
      {
        text: "Item",
        align: "start",
        sortable: false,
        value: "item",
      },
      {
        text: "Codigo",
        align: "start",
        sortable: false,
        value: "codigo",
      },
      {
        text: "NombreProducto",
        align: "start",
        sortable: false,
        value: "insumoName",
      },
      {
        text: "Cantidad",
        align: "start",
        sortable: false,
        value: "cantidad",
      },
      {
        text: "Precio",
        align: "start",
        sortable: false,
        value: "precio",
      },
      {
        text: "Total",
        align: "start",
        sortable: false,
        value: "total",
      },
      {
        text: "Estado",
        align: "start",
        sortable: false,
        value: "estado",
      },
    ];
  },
  methods: {
    selectedInsumo(event) {
      this.filters.codigo = event.Codigo;
    },
    generateDoc(id) {
      window.open(`/${this.apiResource}/print/${id}`, "_blank");
    },
  },
};
</script>

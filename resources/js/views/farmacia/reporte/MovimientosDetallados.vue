<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload="donwload"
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
        <template slot="fechaSolicitud" slot-scope="{ item }">
          <div>{{ item.fechaSolicitud }} {{ item.horaSolicitud }}</div>
        </template>
        <template slot="devuelto" slot-scope="{ item }">
          <v-chip small label>
            <v-icon
              v-if="item.vencido"
              color="error"
              title="SUPERO TIEMPO FUERA"
              >mdi-alert-decagram </v-icon
            >{{ item.devuelto }}
          </v-chip>
        </template>
        <template slot="postulante" slot-scope="{ item }">
          <div>{{ item.postulante.paciente.ApellidosNombres }}</div>
        </template>
        <template slot="estadoexamenfisico" slot-scope="{ item }">
          <c-state :values="item.estadoexamenfisico" small></c-state>
        </template>
        <template slot="precalificacion" slot-scope="{ item }">
          <c-state :values="item.precalificacion" small></c-state>
        </template>
        <template slot="actions" slot-scope="{ item }">
          <c-empty-actions-btn>
            <template slot="appends">
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 1,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'blue--text' : ''"
                >
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Examen Fisico</v-list-item-title
                >
              </v-list-item>
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 2,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'warning--text' : ''"
                >
                  <v-icon color="warning" left dark>
                    mdi-pencil-outline
                  </v-icon>
                  Cuestionario</v-list-item-title
                >
              </v-list-item>
              <v-list-item @click="generateDoc(item.id)">
                <v-list-item-title class="error--text">
                  <v-icon color="error" left dark> mdi-file-pdf </v-icon>
                  GENERAR DOCUMENTO</v-list-item-title
                >
              </v-list-item>
            </template>
          </c-empty-actions-btn>
        </template>
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "hcMovimientos",
  data: () => ({
    donwload: false,
    apiResource: "farmacia/movimientos",
    headers: [],
    filters: {
      period: "between_months",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      empleadosId: null,
      farmaciaId: null,
      atencionIds: null,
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
    ];
  },
  methods: {
    callAction(action) {
      //console.log(action);
    },
    generateDoc(id) {
      window.open(`/${this.apiResource}/print/${id}`, "_blank");
    },
  },
};
</script>

<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload.sync="donwload"
        :pdf="false"
        :excel="false"
        @clicked="$refs.dataRef.getRecordsByFilter()"
      >
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-2 col-lg-2">
            <v-text-field v-model="filters.serie" label="Serie" hide-details outlined dense />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field v-model="filters.numero" label="N° Documento" hide-details outlined dense />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field label="N° HC" hide-details outlined dense
                v-model="filters.hc"
                append-icon="mdi-account-search-outline"
                clearable
                clear-icon="mdi-close-circle"
                @click:append="buscarPaciente"
                @click:clear="limpiarVista"
                v-on:keyup.enter="buscarPaciente"/>
          </div>
          <div class="col-md-4 col-lg-4">
            <v-autocomplete v-model="filters.cajero_id" :items="meta['cajeros']" label="Cajero" hide-details outlined dense clearable />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-select v-model="filters.caja_id" :items="meta['cajas']" label="Caja" hide-details outlined dense clearable />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-select v-model="filters.turno_id" :items="meta['turnos']" label="Turno" hide-details outlined dense clearable />
          </div>
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        :apiResource="apiResource"
        :filters="filters"
        :donwload.sync="donwload"
        ref="dataRef"
      >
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
                ACCIONES
                <v-icon right>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list dense>
              <v-list-item @click="print(item)">
                <v-list-item-title class="error--text">
                  <v-icon left x-small color="error"> mdi-printer </v-icon>
                  GENERAR PDF
                </v-list-item-title>
              </v-list-item>
              <v-list-item @click="edit(item)">
                <v-list-item-title class="primary--text">
                  <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                  EDITAR
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <CModalPaciente ref="frmRef" @selected="loadData"></CModalPaciente>
  </v-card>
</template>

<script>
export default {
  data: () => ({
    donwload: false,
    apiResource: "caja/gestion",
    headers: [],
    filters: {
      period: "between_dates",
      tipo_periodo: "fecha_admision",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      time_start: null,
      date_end: Moment().format("YYYY-MM-DD"),
      time_end: null,
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      serie: null,
      numero: null,
      hc: null,
      caja_id: null,
      turno_id: null,
    },
  }),
  created(){
    this.headers = [
      { text: "N°", value: "id" },
      { text: "Fecha", value: "fecha" },
      { text: "Serie", value: "serie" },
      { text: "N° Documento", value: "numero" },
      { text: "Paciente", value: "paciente" },
      { text: "Cajero", value: "cajero" },
      { text: "Caja", value: "caja" },
      { text: "Turno", value: "turno" },
      { text: "Total", value: "total" },
      { text: "Acciones", value: "actions", sortable: false },
    ];
  },
  methods:{
    buscarPaciente(){
      this.$refs.frmRef.openModal()
    },
    limpiarVista(){
      this.filters.hc = null
    },
    loadData(data){
      this.filters.hc = data.NroHistoriaClinica;
    }
  }
}
</script>

<style>

</style>

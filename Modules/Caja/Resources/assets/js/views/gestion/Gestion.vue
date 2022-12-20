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
            <v-select
              v-model="filters.serie"
              :items="meta['series']"
              label="Serie"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              v-model="filters.numero"
              label="N° Documento"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              label="N° HC"
              hide-details
              outlined
              dense
              v-model="filters.hc"
              append-icon="mdi-account-search-outline"
              clearable
              clear-icon="mdi-close-circle"
              @click:append="buscarPaciente"
              @click:clear="limpiarVista"
              v-on:keyup.enter="buscarPaciente"
            />
          </div>
          <div class="col-md-4 col-lg-4">
            <v-autocomplete
              v-model="filters.cajero_id"
              :items="meta['cajeros']"
              label="Cajero"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-select
              v-model="filters.caja_id"
              :items="meta['cajas']"
              label="Caja"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-select
              v-model="filters.turno_id"
              :items="meta['turnos']"
              label="Turno"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
          <div class="col-md-2 col-lg-2">
            <v-select
              v-model="filters.estado_id"
              :items="meta['estados']"
              label="Estado"
              hide-details
              outlined
              dense
              clearable
            />
          </div>
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        @dblclick:row="openDoc"
        :apiResource="apiResource"
        :filters="filters"
        :donwload.sync="donwload"
        height="60vh"
        :headers="headers"
        ref="dataRef"
      >
        <template slot="estadoComprobante_text" slot-scope="{ item }">
          <v-chip :color="estadoColor(item)" x-small>{{
            item.estadoComprobante_text
          }}</v-chip>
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
                ACCIONES
                <v-icon right>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list dense>
              <v-list-item @click="openCreditNote(item)">
                <v-list-item-title class="error--text">
                  <v-icon left color="error">
                    mdi-file-document-outline
                  </v-icon>
                  NOTA CREDITO
                </v-list-item-title>
              </v-list-item>
              <v-list-item @click="edit(item)">
                <v-list-item-title class="primary--text">
                  <v-icon left color="primary"> mdi-pencil </v-icon>
                  EDITAR
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <CModalPaciente ref="frmRef" @selected="loadData"></CModalPaciente>
    <DocumentDialog ref="refDoc"></DocumentDialog>
    <CreditNoteForm ref="refCreditNoteForm"></CreditNoteForm>
  </v-card>
</template>

<script>
import DocumentDialog from "./components/DocumentDialog.vue";
import CreditNoteForm from "./components/CreditNoteForm.vue";
export default {
  components: {
    DocumentDialog,
    CreditNoteForm,
  },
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
      estado_id: null,
    },
  }),
  created() {
    this.headers = [
      { text: "N°Serie", value: "NroSerie" },
      { text: "N°Doc", value: "NroDocumento" },
      { text: "Total", value: "Total" },
      { text: "Raz.Soc.", value: "RazonSocial" },
      { text: "Turno", value: "cajaTurno_text" },
      { text: "Caja", value: "caja_text" },
      { text: "Cajero", value: "cajero_text" },
      { text: "Form.Pago", value: "formaPago_text" },
      { text: "Paciente", value: "paciente_text" },
      { text: "H.C.", value: "NroHistoriaClinica" },
      { text: "N°Cuenta", value: "IdCuentaAtencion" },
      { text: "F.Emision", value: "FechaCobranza" },
      { text: "Estado", value: "estadoComprobante_text" },
      { text: "Tipo", value: "tipoOrden_text" },
      { text: "Farmacia", value: "farmacia_text" },
      { text: "", value: "actions" },
    ];
  },
  methods: {
    openDoc(data) {
      //window.open(`/caja/document/${data.IdComprobantePago}`, '_blank');
      let url = `/caja/document/print/${data.IdComprobantePago}`;
      this.$refs.refDoc.open(url);
    },
    openCreditNote(doc){
        this.$refs.refCreditNoteForm.open(doc);
    },
    buscarPaciente() {
      this.$refs.frmRef.openModal();
    },
    limpiarVista() {
      this.filters.hc = null;
    },
    loadData(data) {
      this.filters.hc = data.NroHistoriaClinica;
    },
    estadoColor(item) {
      switch (item.IdEstadoComprobante) {
        case 4:
          return "success";
        case 6:
          return "warning";
        case 9:
          return "error";
        default:
          return "primary";
      }
    },
  },
};
</script>

<style>
.scroller {
  max-height: 500px;
  overflow-y: auto;
}
</style>

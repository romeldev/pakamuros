<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <v-card-title class="text-h5">SERVICIOS</v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="12" sm="8">
            <v-select
              v-model="params.tipoOpeId"
              :items="meta['tipos_operacion']"
              label="Tipo Operación"
              dense
              outlined
              hide-details
              :append-outer-icon="params.tipoOpeId == 2 ? 'mdi-magnify' : null"
              @click:append-outer="searchOrdenesPend"
            ></v-select>
          </v-col>
          <v-col cols="12" sm="4">
            <v-select
              v-model="params.ptoCargaId"
              :items="meta['puntos_carga']"
              label="Punto Carga"
              dense
              outlined
              hide-details
            ></v-select>
          </v-col>
        </v-row>
        <hr />
        <v-row>
          <v-col cols="12" md="4">
            <v-select
              v-model="params.tipoNroHcId"
              :items="meta['tipos_nro_hc']"
              label="Tipo Historia"
              dense
              outlined
              hide-details
              :disabled="params.tipoOpeId != 1"
            ></v-select>
          </v-col>
          <v-col cols="12" md="2">
            <v-text-field
              v-model="params.hc"
              label="N°H.C."
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="params.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.RUC"
              label="DNI"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="params.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.IdCuentaAtencion"
              label="N°Cuenta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="params.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="params.orden"
              label="N°Orden"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.NroSerie"
              label="N°Serie"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="form.NroDocumento"
              label="N°Documento"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="6">
            <v-select
              v-model="params.planId"
              :items="meta['tipos_plan']"
              label="Producto/Plan"
              dense
              outlined
              hide-details
              readonly
            ></v-select>
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field
              v-model="params.receta"
              label="N°Receta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchReceta(params.receta)"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12">
            <v-text-field
              v-model="form.RazonSocial"
              label="Razón Social ó Nombres y Apellidos"
              dense
              outlined
              hide-details
              clearable
              readonly
            ></v-text-field>
          </v-col>
          <v-col cols="4" md="4">
            <v-select
              v-model="form.IdTipoComprobante"
              :items="rawDocuments"
              label="Tipo Documento"
              dense
              outlined
              hide-details
            ></v-select>
          </v-col>
          <v-col cols="4" md="4">
            <v-text-field
              v-model="document.NroSerie"
              label="N°Serie"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="4" md="4">
            <v-text-field
              v-model="document.NroDocumento"
              label="N°Documento"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12">
            <v-textarea
              v-model="form.Observaciones"
              label="Observación"
              rows="1"
              dense
              outlined
              hide-details
              clearable
            ></v-textarea>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12">
            <CSlimDataTable
              :items="form.detalles"
              :respHeaders="detallesHeader"
            ></CSlimDataTable>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" text @click="close()"> Cerrar</v-btn>
      </v-card-actions> </v-card
    >+
    <ModalOrdenesPendientes
      ref="mdlOrdenPendRef"
      @click:row="loadOrdenPendiente"
    ></ModalOrdenesPendientes>
  </v-dialog>
</template>

<script>
import ModalOrdenesPendientes from "./OrdenPendiente/ModalOrdenesPendientes";
import { mapGetters, mapActions } from "vuex";
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "200mm" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  components: {
    ModalOrdenesPendientes,
  },
  data: () => ({
    showModal: false,
    form: new Form({
      id: "",
      NroSerie: null,
      NroDocumento: null,
      RazonSocial: null,
      RUC: null,
      SubTotal: 0,
      IGC: 0,
      Total: 0,
      FechaCobranza: null,
      TipoCambio: null,
      Observaciones: null,
      IdTipoComprobante: null,
      IdCuentaAtencion: null,
      IdEstadoComprobante: null,
      IdGestionCaja: null,
      IdTipoPago: null,
      IdTipoOrden: null,
      Dctos: 0,
      IdPaciente: null,
      IdCajero: null,
      idTurno: null,
      idCaja: null,
      idFormaPago: null,
      idFarmacia: null,
      Exoneraciones: 0,
      Adelantos: 0,
      idTipoFinanciamiento: null,
      detalles: [],
    }),
    params: new Form({
      tipoNroHcId: 1,
      tipoOpeId: 1,
      ptoCargaId: 1,
      planId: 4,
      hc: null,
      orden: null,
      receta: null,
    }),
    detallesHeader: [
      { text: "Código", value: "codigo" },
      { text: "Descripción", value: "descripcion" },
      { text: "Cantidad", value: "cantidad" },
      { text: "Precio", value: "precio" },
      { text: "Total", value: "total" },
    ],
  }),
  computed: {
    ...mapGetters({
      meta: "caja/config/GET_CRUD_COMPROBANTE",
      rawDocuments: "caja/opening/GET_DOCUMENTOS",
      idTipoComprobanteDefault: "caja/opening/GET_ID_TIPO_COMPROBANTE",
    }),
    document() {
      return this.form.IdTipoComprobante
        ? this.rawDocuments.find(
            (x) => x.IdTipoComprobante == this.form.IdTipoComprobante
          )
        : {};
    },
  },
  methods: {
    ...mapActions({
      fetchComprobanteCRUD: "caja/config/FETCH_COMPROBANTE_CRUD",
      fetchCommon: "caja/config/FETCH_TO_COMMON",
    }),
    open(data) {
      this.showModal = true;
      this.fetchComprobanteCRUD();
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
      this.$nextTick(() => {});
    },
    close() {
      this.showModal = false;
      this.form.reset();
      this.form.clear();
    },
    searchOrdenesPend() {
      this.$refs.mdlOrdenPendRef.open();
      console.log(this.params.orden);
    },
    searchReceta(receta) {
      try {
        let values = {
          service: "getRecetaPedientePago",
          params: { idReceta: receta },
        };
        this.fetchCommon(values).then(({ data }) => {
          data;
        });
      } catch (error) {
        this.$store.dispatch("SHOW_ERROR", error);
      }
    },
    loadReceta(data) {},
    loadOrdenPendiente(data, tipo) {
      console.log(data, tipo);
    },
  },
};
</script>

<style>
</style>

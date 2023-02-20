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
              :disabled="disables.ptoCarga"
              hide-details
            ></v-select>
          </v-col>
        </v-row>
        <hr />
        <v-row>
          <v-col cols="12" md="4">
            <v-select
              v-model="params.IdTipoNumeracion"
              :items="meta['tipos_nro_hc']"
              label="Tipo Historia"
              dense
              outlined
              hide-details
              :disabled="disables.tipoNum"
            ></v-select>
          </v-col>
          <v-col cols="12" md="2">
            <v-text-field
              v-model="params.NroHistoriaClinica"
              label="N°H.C."
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchPaciente"
              :disabled="disables.hc"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="params.NroDocumento"
              label="DNI"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchPaciente"
              :disabled="disables.nroDoc"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <search-nro-cuenta
              :error="form.errors.has('IdCuentaAtencion')"
              :errorMessages="form.errors.get('IdCuentaAtencion')"
              ref="nroCuentaRef"
              :disabled="disables.cuenta"
              @selected="handlerNroCuenta($event)"
            ></search-nro-cuenta>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="params.orden"
              :disabled="disables.orden"
              @keypress.enter="searchOrdenByIdOrdenPago"
              label="N°Orden"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="4">
            <v-text-field
              @keyup.enter="searchService"
              v-model="form.NroSerie"
              :disabled="disables.serie"
              label="N°Serie"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="4">
            <v-text-field
              @keyup.enter="searchService"
              v-model="form.NroDocumento"
              :disabled="disables.correlativo"
              label="N°Documento"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="6">
            <v-select
              v-model="params.tipFinanciamientoId"
              :items="meta['tipos_financiamientos']"
              :disabled="disables.tipFinanciamientoId"
              label="Producto/Plan"
              dense
              outlined
              hide-details
              readonly
            ></v-select>
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field
              @keyup.enter="searchReceta(params.receta)"
              v-model="params.receta"
              :disabled="disables.receta"
              label="N°Receta"
              dense
              outlined
              hide-details
              clearable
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
          <v-col cols="10">
            <v-autocomplete
              v-model="servicioSelected"
              :disabled="disables.items"
              :items="servicios"
              ref="servicioRef"
              label="Servicios"
              hide-details="auto"
              dense
              outlined
            ></v-autocomplete>
          </v-col>
          <v-col cols="2">
            <v-text-field
              append-outer-icon="mdi-plus-circle-outline"
              @click:append-outer="addService"
              @keydown.enter="addService"
              :disabled="disables.items"
              v-model="cantidadDefault"
              hide-details="auto"
              type="number"
              dense
              outlined
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12">
            <CSlimDataTable
              :items="form.detalles"
              :respHeaders="detallesHeader"
            >
              <template slot="Cantidad" slot-scope="{ item }">
                <v-text-field
                  @keyup="changeCantidad(item)"
                  @keydown.tab="newService()"
                  :disabled="disables.items"
                  v-model="item.Cantidad"
                  hide-details="auto"
                  dense
                ></v-text-field>
              </template>
              <template slot="actions" slot-scope="{ item, index }">
                <v-btn
                  :disabled="disables.items"
                  @click="removeService(item, index)"
                  color="error"
                  x-small
                  fab
                  ><v-icon small>mdi-delete</v-icon></v-btn
                >
              </template>
            </CSlimDataTable>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" text @click="close()"> Cerrar</v-btn>
      </v-card-actions>
    </v-card>
    <ModalOrdenesPendientes
      ref="mdlOrdenPendRef"
      @click:row="handleOrdenPendiente"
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
    cantidadDefault: 1,
    servicioSelected: null,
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
      IdTipoNumeracion: 1,
      NroHistoriaClinica: null,
      NroDocumento: null,
      tipoOpeId: 1,
      ptoCargaId: 1,
      tipFinanciamientoId: 1,
      orden: null,
      receta: null,
    }),
    detallesHeader: [
      { text: "Código", value: "Codigo", sortable: false },
      { text: "Descripción", value: "Nombre", sortable: false },
      { text: "Cantidad", value: "Cantidad", width: "5rem", sortable: false },
      { text: "Precio", value: "PrecioUnitario", sortable: false },
      { text: "Total", value: "Total", sortable: false },
      { text: "", value: "actions", width: "3rem", sortable: false },
    ],
  }),
  computed: {
    ...mapGetters({
      meta: "caja/config/GET_CRUD_COMPROBANTE",
      servicesRaw: "caja/config/GET_SERVICIOS",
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
    servicios() {
      //filter selected
      let filtered = this.servicesRaw.filter(
        (x) => !this.form.detalles.find((y) => y.IdProducto == x.IdProducto)
      );
      return filtered.map((x) => {
        return {
          value: x.IdProducto,
          text: x.Codigo + "-" + x.Nombre,
        };
      });
    },
    disables() {
      let base = {
        ptoCarga: true,
        tipoNum: true,
        hc: true,
        nroDoc: true,
        cuenta: true,
        orden: true,
        serie: true,
        correlativo: true,
        tipFinanciamientoId: true,
        items: false,
        receta: false,
      };
      switch (this.params.tipoOpeId) {
        case 1:
          base.ptoCarga = false;
          base.tipoNum = false;
          base.hc = false;
          base.nroDoc = false;
          base.cuenta = false;
          break;
        case 2:
          base.orden = false;
          base.items = true;
          break;
        case 3:
          base.serie = false;
          base.correlativo = false;
          base.items = true;
          break;
        case 4:
          base.tipoNum = false;
          base.hc = false;
          base.nroDoc = false;
          base.cuenta = false;
          base.items = true;
          break;
        case 5:
          base.tipFinanciamientoId = false;
          break;

        default:
          break;
      }
      return base;
    },
  },
  watch: {
    "params.tipoOpeId": {
      handler: function (newVal) {
        this.clearAll();
        this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
        this.params.tipoOpeId = newVal;
      },
    },
  },
  methods: {
    ...mapActions({
      fetchComprobanteCRUD: "caja/config/FETCH_COMPROBANTE_CRUD",
      fetchCajaCommon: "caja/config/FETCH_TO_COMMON",
      fetchServicios: "caja/config/FETCH_SERVICIOS",
      fetchRootCommon: "FETCH_TO_COMMON",
    }),
    open(data) {
      this.showModal = true;
      this.fetchComprobanteCRUD();
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
      this.fetchServicios();
      //this.$nextTick(() => {});
    },
    clearAll() {
      this.form.reset();
      this.form.clear();
      this.params.reset();
      this.params.clear();
      this.$refs.nroCuentaRef.limpiarInput();
    },
    close() {
      this.clearAll();
      this.showModal = false;
    },
    searchOrdenesPend() {
      this.$refs.mdlOrdenPendRef.open();
      console.log(this.params.orden);
    },
    handlerNroCuenta(event) {
      let paciente = event.paciente;
      this.params.fillInnerJoin(paciente);
      this.form.RUC = paciente.NroDocumento;
      this.form.RazonSocial = paciente.ApellidosNombres;
    },
    searchPaciente() {
      this.fetchCajaCommon({
        service: "getPaciente",
        params: {
          NroHistoriaClinica: this.params.NroHistoriaClinica,
          NroDocumento: this.params.NroDocumento,
        },
      }).then(({ data }) => {
        this.params.fillInnerJoin(data);
        this.form.RUC = data.NroDocumento;
        this.form.RazonSocial = data.ApellidosNombres;
      });
    },
    searchNroCuenta(event) {
      this.fetchRootCommon({
        service: "getAtencionesByNroCuenta",
        params: { nroCuenta: event.target.value },
      }).then(({ data }) => {
        let paciente = data.paciente;
        this.params.fillInnerJoin(paciente);
        this.form.RUC = paciente.NroDocumento;
        this.form.RazonSocial = paciente.ApellidosNombres;
      });
    },
    searchOrdenByIdOrdenPago(event) {
      let values = {
        service: "getOrdenPendientePagoByIdOrdenPago",
        params: { IdOrdenPago: event.target.value },
      };
      this.fetchCajaCommon(values).then(({ data }) => {
        this.searchSrvOrdenPagoDetalle(data.IdOrdenPago);
      });
    },
    searchReceta(receta) {
      let values = {
        service: "getRecetaPedientePago",
        params: { idReceta: receta },
      };
      this.fetchCajaCommon(values).then(({ data }) => {
        console.log(data);
      });
    },
    searchFarmPreventaDetalle(idPreventa) {
      let values = {
        service: "getFarmPreventaDetalle",
        params: { IdPreventa: idPreventa },
      };
      this.fetchCajaCommon(values).then(({ data }) => {
        this.form.detalles = data.detalles;
      });
    },
    searchSrvOrdenPagoDetalle(IdOrdenPago) {
      let values = {
        service: "getSrvOrdenPagoDetalle",
        params: { IdOrdenPago: IdOrdenPago },
      };
      this.fetchCajaCommon(values).then(({ data }) => {
        console.log(data);
        this.form.detalles = data.detalles;
      });
    },
    loadReceta(data) {},
    handleOrdenPendiente(data, tipo) {
      if ((tipo = "B")) {
        this.searchFarmPreventaDetalle(data.IdPreventa);
      } else {
      }
    },
    addService() {
      let service = this.servicesRaw.find(
        (x) => x.IdProducto == this.servicioSelected
      );
      let cantidad = this.cantidadDefault || 1;
      let addService = {
        IdProducto: service.IdProducto,
        Codigo: service.Codigo,
        Nombre: service.Nombre,
        Cantidad: cantidad,
        PrecioUnitario: service.PrecioUnitario,
        Total: service.PrecioUnitario * cantidad,
      };
      this.form.detalles.push(addService);
      this.cantidadDefault = 1;
      this.servicioSelected = null;
      this.$refs.servicioRef.focus();
    },
    removeService(item, index) {
      this.form.detalles.splice(index, 1);
    },
    changeCantidad(item) {
      item.Total = item.Cantidad * item.PrecioUnitario;
    },
  },
};
</script>

<style>
</style>

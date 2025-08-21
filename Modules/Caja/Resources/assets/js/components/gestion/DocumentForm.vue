<template>
  <v-dialog v-model="showModal" :fullscreen="!$vuetify.breakpoint.lgAndUp" :persistent="persistent" scrollable :style="{ width: '95vw' }">
    <v-card :loading="form.busy">
      <v-card-title>
        <v-icon left>mdi-cash-register</v-icon>
        SERVICIOS
        <div width="8rem" class="ml-2">
          <AtencionField
            ref="atencionFieldRef"
            clearable
            v-model="form.IdCuentaAtencion"
            @click:clear="clearAll()"
            @keydown:enter="searchCuenta()"
            @handleItem="handlerNroCuenta"
            :errorMessages="form.errors.get('IdCuentaAtencion')"
            :loading="form.busy"
            :disabled="disables.cuenta"
          >
          </AtencionField>
        </div>
        <div v-show="true" class="ml-2">
          <ConsultaFiliacionSis
            ref="ConsultaFiliacion"
            @click:accept="handleConsultaFiliacion"
            show-open-btn
          />
        </div>
        <v-spacer></v-spacer>
        <v-btn fab dark x-small color="error"
          @click="close"
        >
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3">
        <v-row dense>
          <v-col cols="12" md="5" lg="6">
            <v-row dense>
              <v-col cols="12" sm="8" md="12" lg="8">
                <v-select
                  v-model="params.tipoOpeId"
                  :items="meta['tipos_operacion']"
                  label="TIPO DE OPERACIÓN"
                  hide-details
                  outlined
                  dense
                  :append-outer-icon="
                    params.tipoOpeId == 2 ? 'mdi-magnify' : null
                  "
                  @click:append-outer="searchOrdenesPend"
                  @change="changeTipoOpe()"
                >
                </v-select>
              </v-col>
              <v-col cols="6" sm="4" md="6" lg="4">
                <v-select
                  v-model="params.ptoCargaId"
                  :items="meta['puntos_carga']"
                  label="PUNTO DE CARGA"
                  outlined
                  dense
                  :disabled="disables.ptoCarga"
                  hide-details
                >
                </v-select>
              </v-col>
              <v-col cols="9">
                <v-text-field
                  v-model="params.orden"
                  :disabled="disables.orden"
                  @keypress.enter="searchOrdenByIdOrdenPago"
                  label="N° Orden (Cita, Admisión, Farmacia)"
                  hide-details
                  clearable
                  outlined
                  dense
                >
                </v-text-field>
              </v-col>
              <v-col
                v-if="!isNull(form.idFarmacia) && haveCantidadError()"
                cols="3"
              >
                <v-btn color="warning" block>
                  <v-icon left>mdi-reload</v-icon>
                  NUEVOS LOTES
                </v-btn>
              </v-col>
              <v-col cols="12" md="6">
                <v-select
                  v-model="form.idTipoFinanciamiento"
                  :items="meta['tipos_financiamientos']"
                  :disabled="disables.tipFinanciamientoId"
                  label="PRODUCTO/PLAN"
                  hide-details
                  outlined
                  dense
                >
                </v-select>
              </v-col>
              <v-col cols="12" sm="6" md="6" lg="6">
                <v-text-field
                  @keyup.enter="searchReceta"
                  v-model="params.receta"
                  :disabled="disables.receta"
                  label="N° Receta/Orden (Rx, Eco, Laboratorio)"
                  hide-details
                  clearable
                  outlined
                  dense
                  append-outer-icon="mdi-magnify"
                  @click:append-outer="openMdlRecetasPend"
                >
                </v-text-field>
              </v-col>
            </v-row>
            <!-- PACIENTE-RECEPTOR -->
            <v-row dense>
              <v-col cols="6" sm="3" md="6" lg="3">
                <v-select
                  v-model="form.fact_doc_id"
                  :items="documentosPaciente"
                  label="Tipo Documento"
                  hide-details
                  outlined
                  dense
                >
                </v-select>
              </v-col>
              <v-col cols="6" sm="3" md="6" lg="3">
                <v-text-field
                  v-model="form.RUC"
                  label="N° Documento"
                  :error-messages="form.errors.get('RUC')"
                  hide-details="auto"
                  :loading="loadingPerson"
                  :type="docReglas.type"
                  :rules="docReglas.rules"
                  clearable
                  outlined
                  dense
                  @keydown.enter="searchPerson"
                  background-color="blue lighten-5"
                  @click:clear="clearPerson"
                >
                </v-text-field>
              </v-col>
              <v-col cols="12" sm="6" md="12" lg="6">
                <v-text-field
                  v-model="form.RazonSocial"
                  :error-messages="form.errors.get('RazonSocial')"
                  background-color="blue lighten-5"
                  :loading="loadingPerson" label="Apellidos y Nombres (Paciente)"
                  hide-details="auto" clearable outlined dense
                >
                  <!-- <template #label>
                    <span>Apellidos y Nombres</span>
                    <strong style="color: #e3342f !important"
                      >(PACIENTE)</strong
                    >
                      <strong>(PACIENTE)</strong>
                    </v-btn>
                  </template> -->
                </v-text-field>
              </v-col>
              <v-col cols="12" v-if="sisData?.filiacion?.idSiasis">
                <v-chip color="error" label outlined>
                  <v-icon left>mdi-alert-circle</v-icon>
                  SIS:
                  {{ sisData.filiacion.FullName }}
                  ({{ sisData.filiacion.CodigoAsegurado }}) ({{
                    sisData.filiacion.DescEESSUbigeo
                  }}) ({{ sisData.filiacion.Estado ? "ACTIVO" : "INACTIVO" }})
                </v-chip>
              </v-col>
            </v-row>
            <v-row dense>
              <v-col cols="12">
                <v-card>
                  <v-card-subtitle class="pt-2 pb-2 d-flex justify-center align-center"
                    dark style="background-color: #144c6f">
                    <v-btn class="font-weight-bold font-custom control-label white--text "
                      small text @click="receptorEsPaciente = !receptorEsPaciente">
                      <v-icon class="white--text">
                        {{ receptorEsPaciente ? "mdi-checkbox-marked-outline" : "mdi-checkbox-blank-outline" }}
                      </v-icon>
                      <strong> PACIENTE REALIZA PAGO </strong>
                    </v-btn>
                  </v-card-subtitle>
                  <v-divider class="ma-0"></v-divider>
                  <v-card-text>
                    <v-row dense>
                      <v-col cols="6" sm="3" md="6" lg="3">
                        <v-select
                          v-model="form.fact_doc_id_receptor"
                          :items="meta['tipos_documento']"
                          label="Tipo Documento"
                          hide-details="auto"
                          outlined
                          dense
                          :error-messages="
                            form.errors.get('fact_doc_id_receptor')
                          "
                        ></v-select>
                      </v-col>
                      <v-col cols="6" sm="3" md="6" lg="3">
                        <v-text-field
                          v-model="form.nro_doc_receptor"
                          label="N° Documento"
                          :error-messages="form.errors.get('nro_doc_receptor')"
                          hide-details="auto"
                          :loading="loadingPerson"
                          :type="docReglas.type"
                          :rules="docReglas.rules"
                          clearable
                          outlined
                          dense :min="10000000"
                          @keydown.enter="searchPerson($event, false)"
                          background-color="blue lighten-5"
                          @click:clear="clearEmisor"
                        ></v-text-field>
                      </v-col>
                      <v-col cols="12" sm="6" md="12" lg="6">
                        <v-text-field
                          v-model="form.razon_social_receptor"
                          label="Razón Social o Apellidos y Nombres"
                          dense
                          :error-messages="
                            form.errors.get('razon_social_receptor')
                          "
                          hide-details="auto"
                          clearable
                          outlined
                          background-color="blue lighten-5"
                          :loading="loadingPerson"
                        ></v-text-field>
                      </v-col>
                    </v-row>
                  </v-card-text>
                </v-card>
              </v-col>
              <v-col cols="12">
                <ErrorMsg :errors="form.errors.get('IdReceta')"></ErrorMsg>
              </v-col>
            </v-row>
            <!-- END PACIENTE-RECEPTOR -->
            <v-row dense>
              <v-col cols="12" sm="4" md="12" lg="4">
                <v-select
                  v-model="form.IdTipoComprobante"
                  :items="rawDocuments"
                  label="Tipo Comprobante"
                  outlined
                  dense
                  hide-details="auto"
                ></v-select>
              </v-col>
              <v-col cols="6" sm="4" md="6" lg="4">
                <v-text-field
                  v-model="comprobante.NroSerie"
                  label="N° Serie"
                  hide-details="auto"
                  readonly
                  disabled
                  outlined
                  dense
                  :error-messages="form.errors.get('NroSerie')"
                ></v-text-field>
              </v-col>
              <v-col cols="6" sm="4" md="6" lg="4">
                <v-text-field
                  v-model="comprobante.NroDocumento"
                  label="N° Comprobante"
                  hide-details="auto"
                  readonly
                  outlined
                  dense
                  :error-messages="form.errors.get('NroComprobante')"
                ></v-text-field>
              </v-col>
              <v-col cols="12">
                <v-textarea
                  v-model="form.Observaciones"
                  label="Observación"
                  rows="3"
                  hide-details="auto"
                  :error-messages="form.errors.get('Observaciones')"
                  clearable
                  outlined
                  dense
                  background-color="blue lighten-5"
                ></v-textarea>
              </v-col>
            </v-row>
          </v-col>

          <!-- DETALLES DE COMPROBANTE -->
          <v-col cols="12" md="7" lg="6">
            <v-row dense>
              <v-col cols="8" sm="9" md="9">
                <VSelectServicio
                  v-model="SrvSelected.text"
                  :disabled="disables.items"
                  ref="servicioRef"
                  :itemTextFn="
                    (item) => `[S/. ${item.PrecioUnitario}] - ${item.text}`
                  "
                  :addParams="srvParams"
                  outlined dense
                  @click:clear="clearServicio()"
                  @click:item="handleServicio($event)"
                  :search="isNull(SrvSelected.IdProducto)"
                >
                </VSelectServicio>
              </v-col>
              <v-col cols="4" sm="3" md="3">
                <v-text-field
                  v-model="cantidadDefault"
                  :disabled="disables.items"
                  hide-details="auto" outlined
                  type="number" dense label="Cantidad"
                >
                  <template v-slot:append-outer>
                    <v-btn
                      @click="addService" dark fab color="primary"
                      style="width: 24px; height: 24px; margin-top: 0px;"
                      :disabled="disables.items"
                    >
                      <v-icon small>mdi-plus</v-icon>
                    </v-btn>
                  </template>
                </v-text-field>
              </v-col>
              <v-col cols="12">
                <v-data-table
                  dense
                  hide-default-footer
                  disable-sort
                  :headers="detallesHeader"
                  :items="form.detalles"
                  :items-per-page="-1"
                >
                  <template v-slot:[`item.Nombre`]="{ item, index }">
                    <span>{{ item.Nombre }}</span>
                    <ErrorsMsg :errors="errors(index)" />
                  </template>
                  <template v-slot:[`item.Cantidad`]="{ item }">
                    <v-text-field
                      @keyup="changeCantidad(item)"
                      @keydown.tab="newService()"
                      :readonly="disables.items"
                      v-model="item.Cantidad"
                      hide-details="auto"
                      dense
                    >
                    </v-text-field>
                  </template>
                  <template v-slot:[`item.actions`]="{ item }">
                    <v-btn
                      :disabled="disables.rmItems"
                      @click="removeService(item, item.idx_xyz)"
                      color="error"
                      x-small
                      icon
                      ><v-icon small>mdi-delete</v-icon>
                    </v-btn>
                  </template>
                </v-data-table>

                <!-- <CSlimDataTable
                  :items="form.detalles"
                  :respHeaders="detallesHeader"
                  :perPage="10"
                >
                  <template #Nombre="{ item, index }">
                    <span>{{ item.Nombre }}</span>
                    <ErrorsMsg
                      :errors="
                        form.errors.get('detalles.' + index + '.Total') ||
                        form.errors.get('detalles.' + index + '.Codigo') ||
                        form.errors.get('detalles.' + index + '.PrecioUnitario')
                      "
                    />
                  </template>
                  <template slot="Cantidad" slot-scope="{ item }">
                    <v-text-field
                      @keyup="changeCantidad(item)"
                      @keydown.tab="newService()"
                      :readonly="disables.items"
                      v-model="item.Cantidad"
                      hide-details="auto"
                      dense outlined
                    >
                    </v-text-field>
                  </template>
                  <template slot="Total" slot-scope="{ item }">
                    <v-text-field
                      class="rm-inputline"
                      readonly
                      v-model="item.Total"
                      hide-details="auto"
                      dense
                    >
                    </v-text-field>
                  </template>
                  <template slot="Codigo" slot-scope="{ item }">
                    <v-text-field
                      class="rm-inputline"
                      readonly
                      v-model="item.Codigo"
                      hide-details="auto"
                      dense
                    >
                    </v-text-field>
                  </template>
                  <template slot="PrecioUnitario" slot-scope="{ item }">
                    <v-text-field
                      class="rm-inputline"
                      readonly
                      v-model="item.PrecioUnitario"
                      hide-details="auto"
                      dense
                    >
                    </v-text-field>
                  </template>
                  <template slot="actions" slot-scope="{ item }">
                    <v-btn
                      :disabled="disables.rmItems"
                      @click="removeService(item, item.idx_xyz)"
                      color="error"
                      x-small
                      icon
                      ><v-icon small>mdi-delete</v-icon>
                    </v-btn>
                  </template>
                </CSlimDataTable> -->
              </v-col>
            </v-row>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-row dense>
          <v-col cols="12">
            <v-row justify="end" dense>
              <v-col cols="12" sm="4" md="4">
                <v-autocomplete
                  :items="serv_social"
                  :error-messages="form.errors.get('IdUsuarioExonera')"
                  v-model="form.IdUsuarioExonera"
                  label="Servicio Social"
                  min="0"
                  :disabled="disables.ServSocial"
                  hide-details="auto"
                  outlined
                  dense
                  clearable
                >
                </v-autocomplete>
              </v-col>
              <v-spacer></v-spacer>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="subTotalCalc"
                  label="SubTotal"
                  min="0"
                  hide-details
                  outlined
                  readonly
                  dense
                  type="number"
                >
                </v-text-field>
              </v-col>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="igv"
                  type="number"
                  label="IGV"
                  min="0"
                  hide-details
                  outlined
                  readonly
                  dense
                >
                </v-text-field>
              </v-col>
            </v-row>
          </v-col>
          <v-col cols="12">
            <v-row dense>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="form.Exoneraciones"
                  label="Exonerados"
                  min="0"
                  dense
                  hide-details
                  outlined
                  background-color="blue lighten-5"
                  type="number"
                  @input="changeExoneracion"
                >
                </v-text-field>
              </v-col>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="form.PagoCuenta"
                  label="Pago a cuenta"
                  dense
                  hide-details
                  outlined
                  readonly
                  type="number"
                >
                </v-text-field>
              </v-col>
              <v-col cols="12" sm="4" md="2">
                <v-text-field
                  v-model="form.Total"
                  label="Total"
                  dense
                  hide-details
                  outlined
                  readonly
                  type="number"
                >
                </v-text-field>
              </v-col>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="vuelto"
                  label="Vuelto"
                  dense
                  hide-details
                  outlined
                  readonly
                  type="number"
                >
                </v-text-field>
              </v-col>
              <v-col cols="6" sm="4" md="2">
                <v-text-field
                  v-model="falta"
                  label="Falta"
                  dense
                  hide-details
                  outlined
                  readonly
                  background-color="red lighten-5"
                  type="number"
                >
                </v-text-field>
              </v-col>
              <v-col cols="12" sm="4" md="2">
                <v-text-field
                  v-model="form.Efectivo"
                  label="Efectivo"
                  min="0"
                  dense
                  hide-details
                  outlined
                  background-color="blue lighten-5"
                  type="number"
                >
                </v-text-field>
              </v-col>
            </v-row>
          </v-col>
          <v-col cols="12" class="text-right">
            <v-btn color="primary" @click="save()" :loading="form.busy">
              GUARDAR
            </v-btn>
          </v-col>
        </v-row>
      </v-card-actions>
    </v-card>
    <ModalOrdenesPendientes
      ref="mdlOrdenPendRef"
      @click:row="handleOrdenPendiente"
    />
    <RecetasPendientes
      ref="mdlRecetasPendRef"
      @click:row="handleRecetaPendiente"
    />
    <CuentaConsumos
      ref="mdlCuentaConsumosRef"
      :cuenta="form.IdCuentaAtencion"
      @handleItem="
        (atencion, item, type) => handleConsumo(atencion, item, type)
      "
    />
  </v-dialog>
</template>

<script>
import ModalOrdenesPendientes from "./Pendientes/ModalOrdenesPendientes";
import RecetasPendientes from "./Pendientes/RecetasPendientes";
import CuentaConsumos from "./Pendientes/CuentaConsumos";
import ErrorMsg from "@/components/common/fields/ErrorsMsg";
import { mapGetters, mapActions } from "vuex";
import { isNull } from "lodash";
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "400mm" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  components: {
    ModalOrdenesPendientes,
    RecetasPendientes,
    CuentaConsumos,
    ErrorMsg,
  },
  data: () => ({
    showModal: false,
    cantidadDefault: 1,
    SrvSelected: {
      text: null,
    },
    loadingPerson: false,
    receptorEsPaciente: false,
    form: new Form({
      id: "",
      NroSerie: null,
      NroComprobante: null,
      RazonSocial: null,
      Direccion: null,
      RUC: null,
      PagoCuenta: 0.0,
      SubTotal: 0.0,
      IGV: 0.0,
      Total: 0.0,
      Efectivo: 0.0,
      Dctos: 0.0,
      Exoneraciones: 0.0,
      Adelantos: 0.0,
      FechaCobranza: null,
      TipoCambio: null,
      Observaciones: null,
      IdTipoComprobante: 4,
      IdCuentaAtencion: null,
      IdEstadoComprobante: 4,
      IdGestionCaja: null,
      IdTipoPago: 1,
      IdTipoOrden: null,
      IdPaciente: null,
      IdCajero: null,
      idTurno: null,
      idCaja: null,
      idFormaPago: 1,
      idFarmacia: null,
      idTipoFinanciamiento: 1,
      fact_doc_id: "1",
      detalles: [],
      IdPreventa: null,
      IdOrdenPago: null,
      IdReceta: null,
      idsis: null,
      IdUsuarioExonera: null,
      TipoOperacionId: 1,
      //DATOS ADICIONALES
      fact_doc_id_receptor: "1",
      nro_doc_receptor: null,
      razon_social_receptor: null,
    }),
    params: new Form({
      IdTipoNumeracion: 1,
      NroHistoriaClinica: null,
      NroDocumento: null,
      tipoOpeId: 1,
      ptoCargaId: 0,
      orden: null,
      receta: null,
    }),
    sisData: new Form({
      status: false,
      filiacion: {
        Estado: false,
      },
    }),
  }),
  computed: {
    ...mapGetters({
      meta: "caja/config/GET_CRUD_COMPROBANTE",
      // servicesRaw: "caja/config/GET_SERVICIOS",
      rawDocuments: "caja/opening/GET_DOCUMENTOS",
      idTipoComprobanteDefault: "caja/opening/GET_ID_TIPO_COMPROBANTE",
      idGestionCaja: "caja/opening/GET_ID_GESTION_CAJA",
      idTurno: "caja/opening/GET_ID_TURNO",
      idCaja: "caja/opening/GET_ID_CAJA",
    }),
    srvParams() {
      return {
        ptsCarga: "2,21,22,20,23,99",
        IdTipoFinanciamiento: this.form.idTipoFinanciamiento,
      };
    },
    documentosPaciente() {
      if (!this.meta?.tipos_documento) return [];
      return this.meta["tipos_documento"].filter((x) => x.value != "6");
    },
    serv_social() {
      return this.meta["serv_social"] || [];
    },
    vuelto() {
      let val = this.form.Efectivo - this.form.Total;
      return val > 0 ? parseFloat(val).toFixed(2) : 0;
    },
    falta() {
      let val = this.form.Total - this.form.Efectivo;
      return val > 0 ? parseFloat(val).toFixed(2) : 0;
    },
    igv() {
      let igv = this.meta["igv"] || 0;
      let total = this.form.Total * igv;
      if (!this.isNull(this.form.IdPreventa)) {
        let igv_medicamento = this.meta["igv_medicamento"] || 0;
        total += this.form.Total * igv_medicamento;
      }
      return parseFloat(total).toFixed(2);
    },
    subTotalCalc() {
      let subtotal = this.form.Total - this.igv;
      return parseFloat(subtotal).toFixed(2);
    },
    docReglas() {
      if (this.form.fact_doc_id && this.meta["tipos_documento"]) {
        let doc_type = this.meta["tipos_documento"].find(
          (x) => x.value == this.form.fact_doc_id
        );
        doc_type.rules = [
          (v) => !!v || "El campo es requerido",
          (v) =>
            (doc_type.lengExacto
              ? (v || "").length == doc_type.length
              : (v || "").length <= doc_type.length) ||
            `${doc_type.length} caracteres`,
          (v) =>
            (v || "").length <= doc_type.length ||
            `Max ${doc_type.length} caracteres`,
        ];
        return doc_type;
      } else {
        return { rules: [] };
      }
    },
    comprobante() {
      return (
        this.rawDocuments.find(
          (x) => x.IdTipoComprobante == this.form.IdTipoComprobante
        ) || {}
      );
    },
    disables() {
      let base = {
        ptoCarga: true,
        tipoNum: true,
        hc: true,
        tipoDocId: true,
        nroDoc: true,
        cuenta: true,
        orden: true,
        serie: true,
        correlativo: true,
        tipFinanciamientoId: true,
        items: false,
        rmItems: false,
        receta: false,
        ServSocial: true,
      };
      switch (this.params.tipoOpeId) {
        case 1:
          base.ptoCarga = false;
          base.tipoNum = false;
          base.hc = false;
          base.tipoDocId = false;
          base.nroDoc = false;
          base.cuenta = false;
          base.ServSocial = this.form.Exoneraciones > 0 ? false : true;
          base.tipFinanciamientoId = false;
          break;
        case 2:
          base.orden = false;
          base.items = true;
          base.rmItems = this.form.IdReceta ? false : true;
          break;
        case 3:
          base.serie = false;
          base.correlativo = false;
          base.items = true;
          base.rmItems = true;
          break;
        case 4:
          base.tipoNum = false;
          base.hc = false;
          base.tipoDocId = false;
          base.nroDoc = false;
          base.cuenta = false;
          base.items = true;
          base.rmItems = true;
          break;
        case 5:
          base.tipFinanciamientoId = false;
          break;

        default:
          break;
      }
      return base;
    },
    detallesHeader() {
      let headers = [
        { text: "Código", value: "Codigo", width: "5rem" },
        { text: "Lote", value: "Lote", width: "5rem" },
        { text: "Descripción", value: "Nombre" },
        { text: "Cantidad", value: "Cantidad", width: "5rem" },
        { text: "Precio", value: "PrecioUnitario", width: "5rem" },
        { text: "Total", value: "Total", width: "6rem" },
      ];
      if (this.isNull(this.form.idFarmacia)) {
        headers = headers.filter((x) => x.value != "Lote");
      }

      if (!this.disables.rmItems) {
        headers.push({ text: "", value: "actions", width: "1rem" });
      }
      return headers;
    },
    docType() {
      return this.meta["tipos_documento"].find(
        (x) => x.value == this.form.fact_doc_id
      );
    },
  },
  watch: {
    "form.fact_doc_id": {
      deep: true,
      handler: function (val) {
        this.form.RUC = null;
      },
    },
    "form.Exonerado": {
      deep: true,
      handler: function () {
        this.calcTotal();
      },
    },
    "form.detalles": {
      deep: true,
      handler: function () {
        if (!this.form.IdTipoOrden) {
          this.calcTotal();
        }
      },
    },
    receptorEsPaciente(val) {
      if (val) {
        this.form.fact_doc_id_receptor = this.form.fact_doc_id;
        this.form.nro_doc_receptor = this.form.RUC;
        this.form.razon_social_receptor = this.form.RazonSocial;
      } else {
        this.clearEmisor();
      }
    },
  },
  methods: {
    ...mapActions({
      fetchComprobanteCRUD: "caja/config/FETCH_COMPROBANTE_CRUD",
      fetchCajaCommon: "caja/config/FETCH_TO_COMMON",
      fetchServicios: "caja/config/FETCH_SERVICIOS",
      fetchRootCommon: "FETCH_TO_COMMON",
      fetchApertura: "caja/opening/FETCH_APERTURA",
      incrementarCorrelativo: "caja/opening/INCREMENTAR_CORRELATIVO",
    }),
    open(data) {
      this.fetchApertura();
      this.showModal = true;
      this.fetchComprobanteCRUD();
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
      // this.fetchServicios();
      //this.$nextTick(() => {});
    },
    clearAll() {
      this.form.reset();
      this.form.clear();
      this.params.reset();
      this.params.clear();
      this.clearSIS();
      this.clearPerson();
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
      // this.$refs.nroCuentaRef.limpiarInput();
      this.receptorEsPaciente = false;
      this.SrvSelected = { text: null };
    },
    close() {
      this.clearAll();
      this.showModal = false;
    },
    clearEmisor() {
      this.form.fact_doc_id_receptor = "1";
      this.form.nro_doc_receptor = null;
      this.form.razon_social_receptor = null;
    },
    clearPerson() {
      // this.$refs.nroCuentaRef.limpiarInput();
      this.form.RazonSocial = null;
      this.form.Direccion = null;
      this.clearSIS();
    },
    clearSIS() {
      this.sisData.reset();
      this.sisData.clear();
      this.form.sis = null;
    },
    searchOrdenesPend() {
      this.$refs.mdlOrdenPendRef.open();
    },
    openMdlRecetasPend() {
      this.$refs.mdlRecetasPendRef.open();
    },
    searchDocEq(SIGHDocId) {
      let doc_type = this.meta["tipos_documento"].find((x) => x.value == "0");
      doc_type =
        this.meta["tipos_documento"].find((x) => x.sigh_id == SIGHDocId) ||
        doc_type;
      if (SIGHDocId && doc_type) {
        let temp = this.form.RUC;
        this.form.fact_doc_id = doc_type.value;
        this.$nextTick(() => {
          this.form.RUC = temp;
        });
      }
    },
    async searchPerson(event, paciente = true) {
      this.loadingPerson = true;
      let type = this.form.fact_doc_id;
      if (paciente) {
        this.clearPerson();
        this.consultaFiliacionSis();
      } else {
        this.form.razon_social_receptor = null;
        type = this.form.fact_doc_id_receptor;
      }
      try {
        this.form.busy = true;
        let values = { service: "getPerson" };
        values.params = { number: event.target.value, type: type };
        let { data } = await this.fetchCajaCommon(values);
        if (paciente) {
          this.form.RazonSocial = data.name;
          this.form.Direccion = data.address;
        } else {
          this.form.razon_social_receptor = data.name;
          this.form.Direccion = data.address;
        }
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
        this.loadingPerson = false;
      }
    },
    async searchOrdenByIdOrdenPago(event) {
      let values = { service: "getOrdenPendientePagoByIdOrdenPago" };
      values.params = { IdOrdenPago: event.target.value };
      try {
        this.form.busy = true;
        let { data } = await this.fetchCajaCommon(values);
        this.load_orden_data(data);
        if (data.hasOwnProperty("IdPreventa")) {
          this.searchFarmPreventaDetalle(data.IdPreventa);
        } else {
          this.searchSrvOrdenPagoDetalle(data.IdOrdenPago);
        }
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
      }
    },
    async searchReceta(event) {
      let values = { service: "getRecetaPedientePago" };
      values.params = { idReceta: event.target.value };
      try {
        this.form.busy = true;
        let { data } = await this.fetchCajaCommon(values);
        this.load_receta_data(data);
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
      }
    },
    async verificarSerieDocumento() {
      this.form.busy = true;
      let params = {
        serie: this.comprobante.NroSerie,
        numero: this.comprobante.NroDocumento,
        IdCaja: this.idCaja,
        IdTipoComprobante: this.comprobante.IdTipoComprobante,
      };
      let values = {
        service: "verificarComprobante",
        params: params,
      };
      let { data } = await this.fetchCajaCommon(values);
      if (data.hasOwnProperty("NroSerie")) {
        this.$store.dispatch("SHOW_CONFIRM", {
          title: `ELCOMPROBANTE ${data.NroSerie}-${data.NroDocumento}, YA FUE EMITIDO ANTERIORMENTE`,
          message: "Desea continuar con el siguiente número?",
          callback: () => {
            this.incrementarCorrelativo(params).then(() => {
              this.verificarSerieDocumento();
            });
          },
        });
        this.form.busy = false;
        return false;
      } else {
        this.form.busy = false;
        return true;
      }
    },
    async searchFarmPreventaDetalle(idPreventa) {
      let values = {
        service: "getFarmPreventaDetalle",
        params: { IdPreventa: idPreventa },
      };
      try {
        this.form.busy = true;
        let { data } = await this.fetchCajaCommon(values);
        this.form.SubTotal = data.Total;
        this.form.Total = data.Total;
        this.form.Efectivo = data.Total;
        this.form.Exoneraciones = data.ImporteExonerado;
        this.form.detalles = data.detalles.map((x) =>
          Object.assign(x, {
            IdTipoFinanciamiento: this.form.idTipoFinanciamiento,
          })
        );
        this.form.idFarmacia = data.IdAlmacen;
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
      }
    },
    async searchSrvOrdenPagoDetalle(IdOrdenPago) {
      let values = {
        service: "getSrvOrdenPagoDetalle",
        params: { IdOrdenPago: IdOrdenPago },
      };
      try {
        this.form.busy = true;
        let { data } = await this.fetchCajaCommon(values);
        this.form.SubTotal = data.Total;
        this.form.Total = data.Total;
        this.form.Efectivo = data.Total;
        this.form.Exoneraciones = data.ImporteExonerado;
        this.form.detalles = data.detalles.map((x) =>
          Object.assign(x, {
            IdTipoFinanciamiento: this.form.idTipoFinanciamiento,
          })
        );
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
      }
    },
    load_receta_data(data) {
      //clear
      this.form.IdOrdenPago = null;
      this.form.IdPreventa = null;
      //end clear
      this.form.IdReceta = data.idReceta;
      this.form.IdCuentaAtencion = data.IdCuentaAtencion;
      this.form.IdPaciente = data.IdPaciente;
      this.form.RUC = data.NroDocumento;
      this.form.RazonSocial = data.PacienteText;
      this.form.detalles = data.detalles;
      this.params.NroHistoriaClinica = data.NroHistoriaClinica;
      this.params.NroDocumento = data.NroDocumento;
      this.params.receta = data.idReceta;
      this.searchDocEq(data.IdDocIdentidad);
    },
    load_orden_data(data) {
      //clear
      this.form.IdReceta = null;
      //end clear
      this.form.Exoneraciones = data.ImporteExonerado;
      this.form.IdCuentaAtencion = data.IdCuentaAtencion;
      this.form.IdPaciente = data.IdPaciente;
      // this.form.RUC = data.NroDocumento;
      // this.form.RazonSocial = data.PacienteText;
      this.form.IdTipoOrden = data.IdTipoOrden;
      this.form.IdOrdenPago = data.IdOrdenPago;
      this.form.IdPreventa = data.IdPreventa;
      //PACIENTE EXT
      this.form.RUC = data.DocIdentidadExt ?? data.NroDocumento;
      this.form.RazonSocial = data.PacienteExt ?? data.PacienteText;

      this.params.NroHistoriaClinica = data.NroHistoriaClinica;
      this.params.NroDocumento = data.NroDocumento;
      this.params.orden = data.Nro_PreVta;
      if (this.isNull(data.IdFactDocIdent)) {
        this.searchDocEq(data.IdDocIdentidad);
      } else {
        this.form.fact_doc_id = data.IdFactDocIdent;
      }
    },
    handlerNroCuenta(atencion) {
      this.form.IdCuentaAtencion = atencion.IdCuentaAtencion;
      let paciente = atencion.Paciente;
      this.params.NroHistoriaClinica = paciente.NroHistoriaClinica;
      this.params.NroDocumento = paciente.NroDocumento;
      this.form.RUC = paciente.NroDocumento;
      this.form.RazonSocial = paciente.ApellidosNombres;
      this.form.IdPaciente = paciente.IdPaciente;
      this.searchDocEq(paciente.IdDocIdentidad);
      let ff = this.meta["tipos_financiamientos"].find(
        (x) => x.value == atencion.IdTipoFinanciamiento
      );
      if (ff) {
        this.form.idTipoFinanciamiento = atencion.IdTipoFinanciamiento;
      } else {
        this.$store.dispatch("SHOW_CONFIRM", {
          title: `La atención cuenta con financiamiento (${atencion.FuenteFinanciamiento})`,
          message:
            "Por regulaciones y políticas la venta sera auditada, Desea continuar?",
          callback: () => {
            this.form.idTipoFinanciamiento = 1;
          },
          fallback: () => {
            this.clearAll();
          },
        });
      }
    },
    handleOrdenPendiente(data, tipo) {
      this.load_orden_data(data);
      if (tipo == "F") {
        this.searchFarmPreventaDetalle(data.IdPreventa);
      } else {
        this.searchSrvOrdenPagoDetalle(data.IdOrdenPago);
      }
    },
    handleRecetaPendiente(data) {
      this.load_receta_data(data);
    },
    handleConsultaFiliacion(data) {
      this.sisData.fill(data);
      this.form.idsis = data?.filiacion?.idSiasis || null;
      if (!this.form.RUC) {
        this.form.RUC = data.filiacion?.DocumentoNumero;
        this.form.RazonSocial = data.filiacion?.FullName;
        this.searchDocEq(data?.DocumentoTipo);
      }
      if (data?.filiacion?.Estado) {
        this.$store.dispatch("SHOW_CONFIRM", {
          title: `${data.filiacion?.FullName} CUENTA CON SIS ACTIVO`,
          message:
            "Por regulaciones y políticas la venta sera auditada, Desea continuar?",
          callback: () => {},
          fallback: () => {
            this.clearAll();
          },
        });
      }
    },
    async handleConsumo(atencion, item, type) {
      //clear
      this.form.IdOrdenPago = null;
      this.form.IdPreventa = null;
      this.form.IdReceta = null;
      this.form.IdUsuarioExonera = null;
      this.form.Exoneraciones = 0;
      this.form.idFarmacia = null;
      this.params.tipoOpeId = 1;
      this.params.orden = null;
      this.params.receta = null;
      this.form.IdTipoOrden = null;
      this.form.detalles = [];
      //end clear
      this.handlerNroCuenta(atencion);
      this.form.SubTotal = item.Total;
      this.form.Total = item.Total;
      this.form.Efectivo = item.Total;
      this.form.Exoneraciones = item.ImporteExonerado;
      this.consultaFiliacionSis();
      if (type === "OrdenSrv") {
        this.form.IdOrdenPago = item.IdOrdenPago;
        this.params.orden = item.IdOrdenPago;
        this.params.tipoOpeId = 2;
        this.form.IdTipoOrden = 1;
      } else if (type === "RecetaSrv") {
        this.form.IdReceta = item.IdReceta;
        this.params.receta = item.IdReceta;
      } else if (type === "PreventaFarm") {
        this.params.tipoOpeId = 2;
        this.form.IdTipoOrden = 2;
        this.form.IdReceta = item.IdReceta;
        this.form.IdPreventa = item.IdPreventa;
        this.form.idFarmacia = item.IdAlmacen;
        this.params.orden = `F${item.IdPreventa}`;
      } else {
        this.$toast2("error", "SHOW_ERROR", "METODO NO SOPORTADO");
        this.clearAll();
        return;
      }
      this.form.detalles = item.Detalles.map((x) => {
        return {
          IdTipoFinanciamiento: this.form.idTipoFinanciamiento,
          IdProducto: x.IdProducto,
          Codigo: x.Codigo,
          Nombre: x.NombreItem,
          Cantidad: x.Cantidad,
          PrecioUnitario: x.Precio,
          Precio: x.Precio,
          Total: x.Total,
        };
      });
    },
    addService() {
      let service = this.SrvSelected;
      let cantidad = this.cantidadDefault || 1;
      let addService = {
        IdTipoFinanciamiento: this.form.idTipoFinanciamiento,
        IdProducto: service.IdProducto,
        Codigo: service.Codigo,
        Nombre: service.Nombre,
        Cantidad: cantidad,
        PrecioUnitario: service.PrecioUnitario,
        Total: service.PrecioUnitario * cantidad,
      };
      this.form.detalles.push(addService);
      this.cantidadDefault = 1;
      // this.servicioSelectedId = null;
      this.SrvSelected = { text: null };
      this.$refs.servicioRef.focus();
    },
    removeService(item, index) {
      this.form.detalles.splice(index, 1);
      //remove errors
      this.form.errors.clear(`detalles.${index}.Total`);
      this.form.errors.clear(`detalles.${index}.Codigo`);
      this.form.errors.clear(`detalles.${index}.PrecioUnitario`);
    },
    changeCantidad(item) {
      let total = item.Cantidad * item.PrecioUnitario;
      item.Total = parseFloat(total).toFixed(2);
    },
    calcTotal() {
      console.log("calculando total");
      let total = this.form.detalles.reduce(
        (a, b) => parseFloat(a) + parseFloat(b.Total),
        0
      );
      total -= this.form.PagoCuenta || 0;
      total -= this.form.Exoneraciones || 0;
      total = parseFloat(total).toFixed(2);
      this.form.Total = total;
      this.form.Efectivo = total;
    },
    async searchCuenta() {
      if (this.isNull(this.form.IdCuentaAtencion)) return;
      this.$refs.mdlCuentaConsumosRef.open();
      if (this.$refs.atencionFieldRef.searched) return;
      await this.$refs.atencionFieldRef.search();
    },
    async save() {
      if (this.form.detalles.length == 0) {
        return this.$store.dispatch(
          "SHOW_ERROR",
          "No hay ningun servicio/producto agregado"
        );
      }
      let disponible = await this.verificarSerieDocumento();
      if (!disponible) return;
      this.form.TipoOperacionId = this.params.tipoOpeId;
      this.form.NroSerie = this.comprobante.NroSerie;
      this.form.NroComprobante = this.comprobante.NroDocumento;
      this.form.IdGestionCaja = this.idGestionCaja;
      this.form.idTurno = this.idTurno;
      this.form.idCaja = this.idCaja;
      this.form.IGV = this.igv;
      // this.form.Total = this.total;
      this.form.SubTotal = this.subTotalCalc;
      this.form
        .post("/caja/document/store")
        .then(({ data }) => {
          if (data.hasOwnProperty("IdComprobantePago")) {
            this.$store.dispatch(
              "SHOW_SUCCESS",
              "COMPROBANTE EMITIDO CORRECTAMENTE"
            );
            this.$emit("click:emitir", data);
            this.close();
          }
        })
        .catch((error) => {
          this.$store.dispatch("SHOW_ERROR", error);
        });
    },
    async consultaFiliacionSis() {
      this.clearSIS();
      if (!this.docType || !this.docType.sigh_id) {
        return;
      }
      let sigh_id = this.docType.sigh_id;
      try {
        this.form.Filiacion = {};
        this.loadingFiliacion = true;

        this.$refs.ConsultaFiliacion.form.TipoBusqueda = "PorDocumento";
        this.$refs.ConsultaFiliacion.form.TipoDocumento = sigh_id;
        this.$refs.ConsultaFiliacion.form.NroDocumento = this.form.RUC;
        await this.$refs.ConsultaFiliacion.getData();
        this.$refs.ConsultaFiliacion.clickAccept();
      } catch (error) {
        this.$toast("error", "Error al consultar la filiacion.");
      } finally {
        this.loadingFiliacion = false;
      }
    },
    changeExoneracion(value) {
      if (!(value > 0)) {
        this.form.IdUsuarioExonera = null;
      }
      this.calcTotal();
    },
    changeTipoOpe(value) {
      let temp = this.params.tipoOpeId;
      this.clearAll();
      this.params.tipoOpeId = temp;
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
    },
    clearServicio() {
      this.SrvSelected = { text: null };
    },
    handleServicio(item) {
      this.SrvSelected = item;
      this.SrvSelected.text = `[S/.${item.PrecioUnitario}] - ${item.text}`;
    },
    errors(idx) {
      return (
        this.form.errors.get("detalles." + idx + ".Total") ||
        this.form.errors.get("detalles." + idx + ".Codigo") ||
        this.form.errors.get("detalles." + idx + ".Cantidad") ||
        this.form.errors.get("detalles." + idx + ".PrecioUnitario")
      );
    },
    haveCantidadError() {
      return this.form.detalles.some((item, index) => {
        return this.form.errors.has("detalles." + index + ".Cantidad");
      });
    },
  },
};
</script>

<style scoped>
.rm-inputline >>> ::before,
::after {
  content: none !important;
}

.rm-inputline >>> .v-input__slot::after {
  content: none !important;
}
</style>

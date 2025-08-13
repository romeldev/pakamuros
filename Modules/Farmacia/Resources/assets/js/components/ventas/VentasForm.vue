<template>
  <CDataForm
    dialogWidth="40rem"
    :title="title"
    :loading="form.busy"
    :saving="form.busy"
    :showReqMssg="false"
    :dialog="dialog"
    :action="action"
    @click:close="closeForm()"
    @click:submit="submit"
    fullscreen
  >
    <template #title.prepend>
      <span class="headline">
        <v-icon left> {{ icon }} </v-icon> {{ title }}
      </span>
      <div style="width: 20rem">
        <RecetaField
          ref="recetaFieldRef"
          clearable
          disabledSearched
          :onlyVigente="false"
          v-model="form.IdReceta"
          :background-color="form.IdAlmacen ? '#5DA4D6' : null"
          :readonly="readonly"
          :disabled="disabled.IdReceta"
          :loading="form.busy"
          :errorMessages="form.errors.get('IdReceta')"
          @handleItem="handleReceta"
          @keydown:enter="searchReceta('enter')"
          @click:clear="clearReceta()"
        >
        </RecetaField>
      </div>
    </template>
    <template v-slot:body>
      <v-row dense v-if="form.FechaCreacion">
        <v-col cols="2">
          <v-text-field
            label="Documento"
            hide-details="auto"
            dense
            outlined
            disabled
            v-model="form.DocumentoNumero"
            :loading="form.busy"
            :error-messages="form.errors.get('DocumentoNumero')"
          >
          </v-text-field>
        </v-col>
        <v-col cols="2">
          <v-select
            label="TIPO DOC"
            hide-details="auto"
            dense
            outlined
            readonly
            v-model="form.DocumentoIdTipo"
            :items="tiposDocumento"
            :loading="form.busy"
            :error-messages="form.errors.get('DocumentoIdTipo')"
          >
          </v-select>
        </v-col>
        <v-col cols="2">
          <v-text-field
            label="N° Pre Venta"
            hide-details="auto"
            dense
            outlined
            readonly
            v-model="form.IdPreVenta"
            :loading="form.busy"
            :error-messages="form.errors.get('IdPreVenta')"
          >
          </v-text-field>
        </v-col>
        <v-col cols="2">
          <v-text-field
            label="Fecha Registro"
            type="datetime-local"
            hide-details="auto"
            dense
            outlined
            readonly
            v-model="form.FechaCreacion"
            :loading="form.busy"
            :error-messages="form.errors.get('FechaCreacion')"
          >
          </v-text-field>
        </v-col>
        <v-col cols="2">
          <v-text-field
            label="Estado"
            hide-details="auto"
            dense
            outlined
            readonly
            v-model="form.Estado"
            :loading="form.busy"
            :error-messages="form.errors.get('Estado')"
          >
          </v-text-field>
        </v-col>
        <v-col cols="2">
          <v-autocomplete
            label="Motivo Anulación"
            hide-details="auto"
            dense
            outlined
            v-model="form.IdMotivoAnulacion"
            :items="motivosAnulacion"
            :loading="form.busy"
            :error-messages="form.errors.get('IdMotivoAnulacion')"
          >
          </v-autocomplete>
        </v-col>
      </v-row>
      <v-row dense>
        <v-col cols="12" md="9">
          <v-row dense>
            <v-col cols="4">
              <v-autocomplete
                label="Farmacia"
                hide-details="auto"
                dense
                outlined
                :background-color="form.IdAlmacen ? '#5DA4D6 ' : 'error '"
                v-model="form.IdAlmacen"
                :items="almacenes"
                :loading="form.busy"
                :error-messages="form.errors.get('IdAlmacen')"
                @change="updateFarmDefault($event)"
              >
              </v-autocomplete>
            </v-col>
            <v-col cols="4">
              <v-select
                label="Tipo Venta"
                hide-details="auto"
                dense
                outlined
                v-model="form.TipoVenta"
                :background-color="
                  form.TipoVenta === 'D' ? '#5DA4D6' : '#D67A5D '
                "
                :items="tiposVenta"
                :loading="form.busy"
                :error-messages="form.errors.get('TipoVenta')"
                @change="changeTipoVenta"
              >
              </v-select>
            </v-col>
            <v-col cols="4">
              <v-autocomplete
                label="Tipo Receta"
                hide-details="auto"
                dense
                outlined
                v-model="form.IdTipoReceta"
                :items="tiposRecetas"
                :loading="form.busy"
                :error-messages="form.errors.get('IdTipoReceta')"
              >
              </v-autocomplete>
            </v-col>
            <v-col cols="3">
              <AtencionField
                ref="atencionFieldRef"
                clearable
                disabledSearched
                v-model="form.IdCuenta"
                apiUrl="/farmacia/common"
                @handleItem="handleAtencion"
                :disabled="disabled.IdCuenta"
                :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                :loading="form.busy"
                :error="!isNull(atencionErrorMessages)"
                :errorMessages="atencionErrorMessages"
                @keydown:enter="searchCuenta()"
                @click:clear="clearCuenta()"
              >
              </AtencionField>
            </v-col>
            <v-col cols="9">
              <v-text-field
                hide-details="auto"
                dense
                outlined
                readonly
                v-model="form.AtencionText"
                :background-color="form.EstadoCuentaColor"
                :loading="form.busy"
                :error-messages="form.errors.get('AtencionText')"
              >
              </v-text-field>
            </v-col>
            <v-col cols="2">
              <PacienteField
                clearable
                returnObject
                ref="pacienteFieldRef"
                v-model="form.NroHistoriaClinica"
                :disabled="disabled.IdPaciente"
                :loading="form.busy"
                :errorMessages="form.errors.get('NroHistoriaClinica')"
                @keydown:enter="searchPaciente()"
                @change="searchPaciente()"
                @handleItem="handlePaciente"
                @click:clear="clearPaciente()"
              >
              </PacienteField>
            </v-col>
            <v-col cols="4">
              <v-text-field
                label="Paciente Interno"
                hide-details="auto"
                dense
                outlined
                readonly
                v-model="form.Paciente"
                :loading="form.busy"
                :error-messages="
                  form.errors.get('IdPaciente') ||
                  form.errors.get('IdServicioPaciente') ||
                  form.errors.get('Paciente')
                "
              >
              </v-text-field>
            </v-col>
            <v-col cols="3">
              <v-autocomplete
                label="Prescriptor"
                hide-details="auto"
                dense
                outlined
                v-model="form.IdPrescriptor"
                :items="prescriptores"
                :loading="form.busy"
                :error-messages="form.errors.get('IdPrescriptor')"
              >
              </v-autocomplete>
            </v-col>
            <v-col cols="3">
              <v-text-field
                label="Fecha Prescripción"
                type="datetime-local"
                hide-details="auto"
                dense
                outlined
                v-model="form.FechaHoraPrescribe"
                :loading="form.busy"
                :error-messages="form.errors.get('FechaHoraPrescribe')"
              >
              </v-text-field>
            </v-col>
            <template v-if="form.TipoVenta == 'P'">
              <v-col cols="2">
                <v-autocomplete
                  label="Tipo Doc."
                  hide-details="auto"
                  dense
                  outlined
                  :readonly="readonly"
                  v-model="form.IdFactDocIdent"
                  :items="factDocsIdent"
                  :loading="form.busy"
                  :error-messages="form.errors.get('IdFactDocIdent')"
                >
                </v-autocomplete>
              </v-col>
              <v-col cols="2">
                <v-text-field
                  label="Doc Identidad"
                  hide-details="auto"
                  dense
                  outlined
                  class="doc-input"
                  v-model="form.DocIdentidadExt"
                  :loading="form.busy"
                  :readonly="readonly"
                  :error-messages="form.errors.get('DocIdentidadExt')"
                  :type="docReglas.type"
                  :rules="docReglas.rules"
                  @keydown.enter="consultaFiliacionSis()"
                >
                  <template #append>
                    <v-btn
                      v-if="
                        !isNull(form.DocIdentidadExt) &&
                        isNull(form.PacienteExt) &&
                        form.DocIdentidadExt.length == 8
                      "
                      icon
                      color="primary"
                      @click="consultaFiliacionSis()"
                      :disabled="readonly"
                    >
                      <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                    <v-btn
                      v-if="!isNull(form.PacienteExt)"
                      icon
                      color="error"
                      @click="clearPacienteExt()"
                      :disabled="readonly"
                    >
                      <v-icon>mdi-close</v-icon>
                    </v-btn>
                  </template>
                </v-text-field>
              </v-col>
              <v-col cols="4">
                <v-text-field
                  label="Paciente Externo"
                  hide-details="auto"
                  dense
                  outlined
                  v-model="form.PacienteExt"
                  :loading="form.busy"
                  :readonly="readonly"
                  :error-messages="form.errors.get('PacienteExt')"
                >
                </v-text-field>
              </v-col>
            </template>
            <v-col cols="2">
              <v-autocomplete
                label="Tipo Financiamiento"
                hide-details="auto"
                dense
                outlined
                :disabled="disabled.IdTipoFinanciamiento"
                v-model="form.IdTipoFinanciamiento"
                :items="_tiposFinanciamiento"
                :loading="form.busy"
                :error-messages="form.errors.get('IdTipoFinanciamiento')"
              >
              </v-autocomplete>
            </v-col>
            <v-col cols="4">
              <v-text-field
                hide-details="auto"
                dense
                outlined
                readonly
                v-model="IAFAMsg"
                label="IAFA ACT."
                :loading="form.busy"
                :error-messages="form.errors.get('IAFA')"
                class="pt-0-fix"
              >
                <template #prepend>
                  <v-checkbox
                    v-model="form.IAFANoCubre"
                    hide-details
                    dense
                    label="IAFA No Cubre"
                    class="fix-check-lbl"
                    :disabled="disabled.IAFANoCubre"
                    :error-messages="form.errors.get('IAFANoCubre')"
                    @change="changeIAFA"
                  ></v-checkbox>
                </template>
              </v-text-field>
            </v-col>
            <v-col cols="4">
              <v-btn
                v-if="IdEvolucion"
                small
                @click="
                  $refs.PrescripcionHistory.$refs.Floating.showFloating = true
                "
                >Prescripción</v-btn
              >
              <v-btn
                v-if="IdEvolucion"
                small
                @click="$refs.RecetaHistory.$refs.Floating.showFloating = true"
                >Receta</v-btn
              >
            </v-col>

            <v-col cols="12" v-if="esRecetaEspecial">
              <DatosRecibe ref="DatosRecibe" :form="form" :tiposDocumento="factDocsIdent" :readonly="readonly" />
            </v-col>

            <v-col cols="12" class="text-left">
              <BuscadorServMed
                :TienePaquetes="true"
                :IdFarmacia="form.IdAlmacen"
                :IdPuntoCarga="5"
                :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                @click:row="handleBuscar"
                title="Farmacia"
                v-if="showFarmBtn"
                ref="BuscadorServMed"
                hideStockZero
              />
            </v-col>
          </v-row>
        </v-col>
        <v-col cols="12" md="3">
          <v-card outlined>
            <v-card-subtitle class="py-2">
              DATOS ADICIONALES
              <v-spacer></v-spacer>
            </v-card-subtitle>
            <hr class="my-0" />
            <v-card-text>
              <v-row dense>
                <v-col cols="12">
                  <v-text-field
                    label="Diagnostico"
                    hide-details="auto"
                    dense
                    outlined
                    v-model="form.Diagnostico"
                    :loading="form.busy"
                    :readonly="readonly || !isNull(form.IdDiagnostico)"
                    @keydown.enter="buscarDiagnostico"
                    :error-messages="form.errors.get('IdDiagnostico')"
                  >
                    <template #append>
                      <v-btn
                        v-if="isNull(form.IdDiagnostico)"
                        icon
                        color="primary"
                        @click="$refs.BuscarDiagnostico.openForm()"
                        :disabled="readonly"
                      >
                        <v-icon>mdi-magnify</v-icon>
                      </v-btn>
                      <v-btn
                        v-else
                        icon
                        color="error"
                        @click="clearDiagnostico()"
                        :disabled="readonly"
                      >
                        <v-icon>mdi-close</v-icon>
                      </v-btn>
                    </template>
                  </v-text-field>
                  <BuscarDiagnostico
                    ref="BuscarDiagnostico"
                    @click:select="handleBuscarDiagnostico"
                  />
                </v-col>
                <v-col cols="12">
                  <v-textarea
                    label="Observaciones"
                    hide-details="auto"
                    dense
                    outlined
                    rows="2"
                    :readonly="readonly"
                    v-model="form.Observaciones"
                    :loading="form.busy"
                    :error-messages="form.errors.get('Observaciones')"
                  >
                  </v-textarea>
                </v-col>
              </v-row>
            </v-card-text>
          </v-card>
          <v-col cols="12" sm="4" md="3" v-if="esRecetaEspecial && form.Recibe.Imagen">
              <v-card max-width="120" class="mx-auto">
                  <img :src="`data:image/jpeg;base64,${form.Recibe.Imagen}`" width="100%" v-if="form.Recibe.Imagen" />
                  <img src="/img/avatar3.png" width="100%" v-else />
              </v-card>
          </v-col>
        </v-col>
        <v-col cols="12" v-if="showFarmBtn">
          <v-row dense>
            <v-col cols="12" md="2">
              <v-text-field
                dense
                ref="cantRef"
                label="Cantidad"
                v-mask="'############'"
                hide-details="auto"
                outlined
                append-icon=""
                :background-color="detailsCantColor"
                v-model="form.CantRequerida"
                @keydown.enter="$refs.prodRef.focus()"
                :readonly="readonly"
              >
              </v-text-field>
            </v-col>
            <v-col cols="12" md="10">
              <VSelectMedLot
                ref="prodRef"
                v-model="form.Producto"
                :IdPuntoCarga="5"
                :IdFarmacia="form.IdAlmacen"
                :search="isNull(form.IdProducto)"
                :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                :cantidad="form.CantRequerida"
                :readonly="readonly || !showFarmBtn"
                @click:item="handleDetailLote($event)"
                @click:clear="clearSelectMedLot()"
                title="Farmacia"
              />
            </v-col>
          </v-row>
        </v-col>
        <v-col cols="12">
          <CSlimDataTable
            :items="form.Detalles"
            :respHeaders="respHeaders"
            :readonly="readonly || disabled.Detalles"
            :perPage="-1"
          >
            <template #nro="{ index }">
              {{ index + 1 }}
            </template>
            <template #Nombre="{ item, index }">
              <!-- <template v-if="isNull(form.MovNumero)">
                <VSelectMedLot
                  v-model="item.Nombre"
                  :ref="`prodRef${index}`"
                  :IdFarmacia="form.IdAlmacen"
                  top
                  :IdPuntoCarga="5"
                  :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                  :cantidad="item.Cantidad"
                  :readonly="readonly || !showFarmBtn"
                  @click:item="handleDetail($event, index)"
                  @click:clear="clearDetail(index)"
                  title="Farmacia"
                  hideStockZero
                  :search="isNull(item.IdProducto)"
                />
              </template>
              <span v-else>{{ item.Nombre }}</span> -->
              <span>{{ item.Nombre }}</span>
              <ErrorsMsg :errors="detailError(item.idx_xyz)" />
            </template>
            <!-- <template #FechaVencimiento="{ item }">
              <v-text-field
                dense
                hide-details="auto"
                class="rm-inputline"
                tabindex="-1"
                :background-color="detailsColor"
                v-model="item.FechaVencimiento"
                :readonly="readonly"
                type="date"
              >
              </v-text-field>
            </template> -->
            <template #Cantidad="{ item, index }">
              <v-text-field
                dense
                v-mask="'############'"
                :ref="`cantRef${index}`"
                hide-details="auto"
                class="rm-inputline"
                append-icon=""
                :background-color="detailsCantColor"
                v-model="item.Cantidad"
                @keydown.enter="
                  () => {
                    addCleanDetail();
                    changeCantidad(item);
                  }
                "
                @keyup="changeCantidad(item)"
                :readonly="readonly || disabled.Detalles"
              >
              </v-text-field>
            </template>
            <template #SaldoGen="{ item }">
              <v-menu top offset-y>
                <template v-slot:activator="{ on, attrs }">
                  <v-btn
                    :color="item.SaldoGen > 0 ? 'success' : 'error'"
                    v-bind="attrs"
                    v-on="on"
                    small
                    label
                  >
                    {{ item.SaldoGen }}
                  </v-btn>
                </template>

                <v-list dense>
                  <v-list-item v-for="(row, idx) in item._Saldos" :key="idx">
                    <v-list-item-title>{{ row.Text }}</v-list-item-title>
                  </v-list-item>
                </v-list>
              </v-menu>
            </template>
            <template #actions="{ item }">
              <v-btn
                icon
                @click="removeDetail(item.idx_xyz)"
                small
                :disabled="readonly"
                tabindex="-1"
              >
                <v-icon color="error">mdi-minus-circle-outline</v-icon>
              </v-btn>
            </template>
          </CSlimDataTable>
          <!-- <small v-if="showFarmBtn" class="error--text">(F10)AGREGAR</small> -->
          <ErrorsMsg :errors="form.errors.get(`Detalles`)" />
          <ModalPreventaInfo ref="info" />
          <StockWarning ref="stockWarning" />
        </v-col>
      </v-row>
      <v-row justify="end" dense>
        <v-col md="1" cols="12" class="text-right">
          <v-text-field
            v-model="form.Total"
            outlined
            dense
            hide-details="auto"
            label="total"
            background-color="#5DA4D6"
          >
          </v-text-field>
        </v-col>
      </v-row>
      <ConsultaReniec
        ref="ConsultaReniec"
        show-save-btn
        @success="handlePacienteExt"
      />
      <ConsultaFiliacionSis
        ref="ConsultaFiliacion"
        hide-button-accept
        @click:accept="handleConsultaFiliacion"
      />
      <PrescripcionHistoryFloating
        ref="PrescripcionHistory"
        :IdEvolucion="IdEvolucion"
        :Cuenta="form.IdCuenta"
      />
      <RecetaHistoryFloating
        ref="RecetaHistory"
        :IdEvolucion="IdEvolucion"
        :Cuenta="form.IdCuenta"
      />
    </template>
  </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
import BuscadorServMed from "./BuscadorMed.vue";
import BuscarDiagnostico from "../BuscarDiagnostico.vue";
import moment from "moment";
import ModalPreventaInfo from "./ModalPreventaInfo.vue";
import VSelectMedLot from "./VSelectMedLot.vue";
import StockWarning from "./StockWarning.vue";
import PrescripcionHistoryFloating from "@moduleEmer/components/Prescripcion/PrescripcionHistoryFloating.vue";
import RecetaHistoryFloating from "@moduleCommon/components/RecetaFarm/RecetaHistoryFloating.vue";
import DatosRecibe from "./DatosRecibe.vue";

export default {
  components: {
    BuscadorServMed,
    BuscarDiagnostico,
    ModalPreventaInfo,
    VSelectMedLot,
    StockWarning,
    PrescripcionHistoryFloating,
    RecetaHistoryFloating,
    DatosRecibe,
  },
  data: () => ({
    tab: "tab-1",
    title: "FORMULARIO VENTAS",
    dialog: false,
    action: "create",
    apiUrl: "/farmacia/venta",
    srv_id: null,
    form: new Form({
      Despachado: false,
      MovNumero: null,
      MovTipo: null,
      TipoVenta: "D",
      IdPreVenta: null,
      IdTipoFinanciamiento: null,
      IdFuenteFinanciamiento: null,
      FuenteFinanciamiento: null,
      IdPrescriptor: null,
      IdTipoReceta: 1,
      IdDiagnostico: null,
      Diagnostico: null,
      IdCuenta: null,
      AtencionText: null,
      FuaCodigoPrestacion: null,
      EstadoCuentaColor: null,
      IdServicioPaciente: null,
      IdPaciente: null,
      NroHistoriaClinica: null,
      Paciente: null,
      IdFactDocIdent: "1",
      DocIdentidadExt: null,
      PacienteExt: null,
      FechaHoraPrescribe: moment().format("YYYY-MM-DDTHH:mm"),
      IdPaquete: null,
      IdReceta: null,
      IAFANoCubre: false,
      /*FarmMovimiento*/
      DocumentoNumero: null,
      DocumentoIdTipo: null,
      FechaCreacion: null,
      IdAlmacen: null,
      Estado: null,
      EsPreventa: null,
      IdMotivoAnulacion: null,
      Observaciones: null,
      /*DETALLES*/
      CantRequerida: null,
      Producto: null,
      Detalles: [],
      Total: 0,

      esRecetaDosisUnitaria: false, //add

      IdTipoRecetaAtencion: null,

      //datos receta especial
      Recibe: {
        IdTipoDocumento: null,
        NroDocumento: null,
        ApellidosNombre: null,
        Direccion: null,
        Imagen:null
      }

    }),
    IdEvolucion: null, //add
  }),
  computed: {
    ...mapState({
      config: (state) => state.farmacia.maestras.meta.config || [],
      idFarmVentaDefault: (state) => state.farmacia.maestras.IdFarmVenta,
      almacenesCmp: (state) => state.farmacia.maestras.meta.almacenes || [],
      tiposRecetas: (state) => state.farmacia.maestras.meta.tiposRecetas || [],
      tiposVenta: (state) => state.farmacia.maestras.meta.tiposVenta || [],
      tiposDocumento: (state) =>
        state.farmacia.maestras.meta.tiposDocumento || [],
      factDocsIdent: (state) =>
        state.farmacia.maestras.meta.factDocsIdent || [],
      motivosAnulacion: (state) =>
        state.farmacia.maestras.meta.motivosAnulacion || [],
      // prescriptores: state => state.farmacia.maestras.meta.prescriptores || [],
      prescriptores: (state) => state.repo.maestras.medicos,
      tiposFinanciamiento: (state) =>
        state.repo.maestras.tiposFinanciamiento || [],
      fuentesFinanciamiento: (state) =>
        state.repo.maestras.fuentesFinanciamiento || [],
    }),
    almacenes() {
      return this.almacenesCmp.filter(
        (x) => x.TipoSuministro == 1 && x.esFarmacia
      );
    },
    readonly() {
      return this.action === "read";
    },
    isCreate() {
      return this.action === "create";
    },
    icon() {
      return this.action === "create" ? "mdi-file-plus" : "mdi-pencil";
    },
    esRecetaEspecial(){
      return this.form.IdTipoRecetaAtencion == 5
    },
    showFarmBtn() {
      return (
        !this.readonly &&
        this.isNotNull(this.form.IdAlmacen) &&
        this.isNotNull(this.form.IdTipoFinanciamiento) &&
        this.isNull(this.form.IdReceta)
      );
    },
    _tiposFinanciamiento() {
      if (!this.form.TipoVenta) return [];
      if (this.form.TipoVenta == "P")
        return this.tiposFinanciamiento.filter(
          (x) => x.tipoVenta === this.form.TipoVenta
        );
      if (this.form.TipoVenta == "D")
        return this.tiposFinanciamiento.filter((x) => x.esFuenteFinanciamiento);
      return this.tiposFinanciamiento.filter((x) =>
        [6, 9, 10].includes(x.IdTipoFinanciamiento)
      );
    },
    IAFAMsg() {
      if (!this.form.FuenteFinanciamiento) return "";
      // return 'IAFA ACT.: ' + this.form.FuenteFinanciamiento
      return this.form.FuenteFinanciamiento;
    },
    disabled() {
      return {
        IdTipoFinanciamiento: this.form.TipoVenta === "D",
        Observaciones: false,
        IdCuenta:
          this.form.TipoVenta === "N" ||
          !this.isCreate ||
          !this.isNull(this.form.IdPreVenta) ||
          this.isNotNull(this.form.IdReceta),
        IAFANoCubre: this.form.TipoVenta !== "D",
        IdReceta:
          (this.form.TipoVenta !== "D" && this.isNull(this.form.IdCuenta)) ||
          this.isNull(this.form.IdAlmacen) ||
          !this.isCreate,
        IdPaciente:
          !this.isCreate ||
          !(
            this.form.TipoVenta === "N" &&
            [6, 10].includes(this.form.IdTipoFinanciamiento)
          ),
        // Detalles: this.form.TipoVenta == 'P' ? !(this.form.TipoVenta == 'P' && this.action == 'edit') : (!this.isCreate || this.isNotNull(this.form.IdReceta)),
        Detalles:
          this.form.TipoVenta == "P"
            ? !(this.action == "edit" || this.isCreate)
            : !this.form.esRecetaDosisUnitaria &&
              (!this.isCreate || this.isNotNull(this.form.IdReceta)), // add esRecetaDosisUnitaria
      };
    },
    atencionErrorMessages() {
      let err1 = this.form.errors.get("IdCuenta");
      let err2 = this.form.errors.get("FuaCodigoPrestacion");
      return err1 || err2 || null;
    },
    detailsColor() {
      return this.action === "create" ? "blue lighten-5" : "grey";
    },
    detailsCantColor() {
      return this.readonly || this.disabled.Detalles
        ? "grey"
        : "blue lighten-5";
    },
    respHeaders() {
      let items = [
        { text: "Nro", value: "nro", sortable: false, width: "3rem" },
        { text: "Codigo", value: "Codigo", sortable: false, width: "5rem" },
        { text: "NombreProducto", value: "Nombre", sortable: true },
        {
          text: "R.S",
          value: "RegistroSanitario",
          sortable: false,
          width: "5rem",
        },
        { text: "Lote", value: "Lote", sortable: false, width: "5rem" },
        {
          text: "F.Venc",
          value: "FechaVencimiento",
          sortable: false,
          width: "5rem",
        },
        {
          text: "TipoSalida",
          value: "TipoSalida",
          sortable: false,
          width: "5rem",
        },
        { text: "Cant.", value: "Cantidad", sortable: false, width: "5rem" },
        {
          text: "SaldoFarm",
          value: "SaldoFarm",
          sortable: false,
          width: "5rem",
        },
        { text: "SaldoGen", value: "SaldoGen", sortable: false, width: "5rem" },
        {
          text: "PrecioVenta",
          value: "Precio",
          sortable: false,
          width: "5rem",
        },
        { text: "Total", value: "Total", sortable: false, width: "5rem" },
        { text: "", value: "actions", sortable: false, width: "3rem" },
      ];
      if (this.isCreate || !this.form.Despachado) {
        return items.filter((x) => !["TipoSalida"].includes(x.value));
      }
      return items;
    },
    docReglas() {
      if (!(this.form.IdFactDocIdent && this.factDocsIdent.length > 0))
        return { rules: [] };
      let docType = this.factDocsIdent.find(
        (x) => x.value == this.form.IdFactDocIdent
      );
      docType.rules = [
        (v) => !!v || "El campo es requerido",
        (v) =>
          (docType.lengExacto
            ? (v || "").length == docType.length
            : (v || "").length <= docType.length) ||
          `Deben ser ${docType.length} caracteres`,
        (v) =>
          (v || "").length <= docType.length ||
          `Max ${docType.length} caracteres`,
      ];
      return docType;
    },
  },
  created() {
    // window.addEventListener("keydown", this.handleKeyDown);
  },
  beforeDestroy() {
    // window.removeEventListener("keydown", this.handleKeyDown);
  },
  methods: {
    ...mapActions({
      fetchCommon: "archivo/config/FETCH_TO_COMMON",
    }),
    handleKeyDown(event) {
      //press F10
      if (event.keyCode === 121 && this.showFarmBtn) {
        this.addCleanDetail();
        event.preventDefault();
        // event.stopPropagation()
      }
    },
    buildCleanDetail() {
      let total = this.form.Detalles.length;
      return {
        nro: total + 1,
        IdProducto: null,
        Codigo: null,
        Nombre: null,
        Precio: 0,
        SaldoFarm: 0,
        StockGeneral: 0,
        Cantidad: null,
        Total: 0,
      };
    },
    async addCleanDetail() {
      if (!this.showFarmBtn) return;
      let item = this.buildCleanDetail();
      this.form.Detalles.push(item);
      this.focusDetail(total);
    },
    async focusDetail(index) {
      await this.$nextTick();
      this.$refs[`prodRef${index}`].focus();
      this.form.Detalles[index].Nombre = null;
    },
    clearForm() {
      this.form.reset();
      this.form.clear();
      this.form.errors.clear();
      this.form.IdAlmacen = this.idFarmVentaDefault;
    },
    updateFarmDefault(value) {
      this.clearForm();
      if (value) {
        this.$store.commit("farmacia/maestras/SET_ID_FARM_VENTA", value);
      }
      this.form.IdAlmacen = value;
    },
    async openForm(action = "create", data) {
      this.IdEvolucion = null; //add
      this.form.IdAlmacen = this.idFarmVentaDefault;
      this.action = action;
      this.dialog = true;
      if (data) {
        this.form.fillMatch(data);
        if (data.EsPreventa) {
          await this.findPreventa(data.IdPreVenta);
        } else {
          await this.findVenta(data.MovNumero);
        }
      }
      this.loadRecetaAndPrescripcion();
    },
    closeForm() {
      this.clearForm();
      this.dialog = false;
      this.tab = "tab-1";
      this.$refs.Prescripcion
        ? (this.$refs.Prescripcion.showFloating = false)
        : null;
    },
    async submit() {
      try {
        if (!this.validateForm()) return;
        if (
          this.action === "delete" &&
          !confirm("¿Está seguro de eliminar este registro?")
        )
          return;
        if (this.action === "create") {
          let res = await this.validateDetails();
          if (!res) return;
          this.form.Detalles = this.form.Detalles.filter(
            (x) => x.SaldoFarm >= x.Cantidad
          );
          let { data } = await this.form.post(this.apiUrl);
          if (this.form.TipoVenta == "P") {
            await this.$refs.info.open(data);
          }
          this.$emit("event:success", data, this.action);
        } else if (this.action === "delete") {
          let api = this.form.EsPreventa
            ? `/farmacia/preventa/${this.form.IdPreVenta}`
            : `${this.apiUrl}/${this.form.MovNumero}`;
          let { data } = await this.form.delete(api);
          this.$emit("event:success", data, this.action);
        } else if (this.action === "edit") {
          let api = this.form.EsPreventa ? "/farmacia/preventa" : this.apiUrl;
          let { data } = await this.form.put(`${api}/${this.form.IdPreVenta}`);
          if (this.form.TipoVenta == "P") {
            await this.$refs.info.open(data);
          }
          this.$emit("event:success", data, this.action);
        }
        this.$toast("success", "Operación realizada con éxito");
        this.closeForm();
      } catch (error) {
        this.$toast2("error", error);
      }
    },
    async findVenta(movNumero, type) {
      this.form.busy = true;
      let { data } = await this.form.get(`${this.apiUrl}/${movNumero}`);
      this.form.busy = false;
      this.form.fillMatch(data);
      this.IdEvolucion = data.IdEvolucion;
    },
    async findPreventa(idPreventa) {
      this.form.busy = true;
      let { data } = await this.form.get(`/farmacia/preventa/${idPreventa}`);
      this.form.busy = false;
      this.form.fillMatch(data);
      this.IdEvolucion = data.IdEvolucion;
      //load Saldos
      this.form.Detalles.map((element) => {
        let saldo =
          element._Saldos.find((x) => x.IdAlmacen == this.form.IdAlmacen)
            ?.Cantidad || 0;
        let SaldoGen = element._Saldos.reduce((a, b) => a + b.Cantidad, 0) || 0;
        element.SaldoFarm = saldo;
        element.SaldoGen = SaldoGen;
        return element;
      });
    },
    async buscarDiagnostico() {
      this.$refs.BuscarDiagnostico.form.Codigo = this.form.Diagnostico;
      await this.$refs.BuscarDiagnostico.getData();
    },
    handleBuscarDiagnostico(item) {
      this.form.IdDiagnostico = item.IdDiagnostico;
      this.form.Diagnostico = "(" + item.CodigoCIE10 + ")" + item.Descripcion;
      this.$toast2("success", item.Descripcion + " agregado correctamente");
    },
    clearDiagnostico() {
      this.form.IdDiagnostico = null;
      this.form.Diagnostico = null;
    },
    handleDetail(item, idx) {
      item.SaldoGen = item.StockGeneral;
      Object.assign(this.form.Detalles[idx], item);
      this.$refs[`cantRef${idx}`].focus();
    },
    handleDetailLote(item, idx) {
      let cantReq = this.form.CantRequerida;
      for (const idx in item._SaldosFarm) {
        let row = item._SaldosFarm[idx];
        let clean = this.buildCleanDetail();
        clean.IdProducto = item.IdProducto;
        clean.Codigo = item.Codigo;
        clean.Nombre = item.Nombre;
        clean.Precio = row.Precio;
        clean.SaldoFarm = row.Cantidad;
        clean.StockGeneral = item.StockGeneral;
        clean.SaldoGen = item.StockGeneral;
        clean._Saldos = item._Saldos;
        clean.FechaVencimiento = row.FechaVencimiento;
        clean.Lote = row.Lote;
        clean.RegistroSanitario = row.RegistroSanitario;
        if (row.Cantidad >= cantReq) {
          clean.Cantidad = cantReq;
          clean.Total = parseFloat(clean.Cantidad * row.Precio).toFixed(2);
          this.form.Detalles.push(clean);
          break;
        } else {
          cantReq = cantReq - row.Cantidad;
          clean.Cantidad = row.Cantidad;
          clean.Total = parseFloat(clean.Cantidad * row.Precio).toFixed(2);
          this.form.Detalles.push(clean);
        }
      }
      this.form.CantRequerida = null;
      this.form.Producto = null;
      this.form.IdProducto = null;
      this.calcTotal();
      this.$refs.cantRef.focus();
      //   Object.assign(this.form.Detalles[idx], item);
      //   this.$refs[`cantRef${idx}`].focus();
    },
    clearDetail(idx) {
      let temp = {
        nro: this.form.Detalles[idx].nro,
        IdProducto: null,
        Codigo: null,
        Nombre: null,
        Precio: 0,
        SaldoFarm: 0,
        StockGeneral: 0,
        Cantidad: 0,
        Total: 0,
        _Saldos: [],
        _SaldosFarm: [],
      };
      //replace
      Object.assign(this.form.Detalles[idx], temp);
    },
    handleBuscar({ item, isPack }) {
      if (isPack) {
        this.handleSelectPack(item);
      } else {
        if (this.form.Detalles.some((x) => x.IdProducto == item.IdProducto))
          return;
        this.form.Detalles.push({
          Cantidad: 0,
          Total: 0,
          ...item,
        });
        this.$toast2("success", item.Nombre + " agregado correctamente");
      }
    },
    handleSelectPack(item) {
      this.form.IdPaquete = item.IdFactPaquete;
      item.Detalles.forEach((x) => {
        if (this.form.Detalles.some((y) => y.IdProducto == x.IdProducto))
          return;
        let cantidad = parseInt(x.Cantidad);
        let precio = parseFloat(x.Producto.Precio).toFixed(3);
        let total = parseFloat(cantidad * precio).toFixed(3);
        this.form.Detalles.push({
          ...x.Producto,
          Cantidad: cantidad,
          Precio: precio,
          Total: total,
        });
      });
      this.$toast2("success", "Paquete agregado correctamente");
    },
    async handleAtencion(item) {
      if (item.IdEstadoCuenta !== 1) {
        this.$toast2(
          "warning",
          "La cuenta no se encuentra <strong>ABIERTA</strong>"
        );
        this.form.IdCuenta = null;
        return;
      }
      //VERIFICA SI GENERA RECIBO PAGO
      // this.form.TipoVenta = this.tiposFinanciamiento.find(x => x.IdTipoFinanciamiento == item.IdFormaPago)?.GeneraPago === 1 ? 'P' : 'D';
      if (item.GeneraReciboPago) {
        let { value } = await Swal.fire({
          title: "Esta Cuenta es de un paciente PAGANTE",
          text: "Esta seguro de despachar Medicamentos?",
          icon: "question",
          showDenyButton: true,
          confirmButtonText: "SI, DESPACHAR!",
          denyButtonText: "NO, CANCELAR!",
        });
        if (!value) {
          this.form.IdCuenta = null;
          return;
        }
      }
      this.form.TipoVenta = item.GeneraReciboPago ? "P" : "D";
      if (!this.tieneCodigoPrestacionSIS(item)) return this.clearForm();
      if (this.form.IdCuenta != item.IdCuentaAtencion) {
        this.form.IdCuenta = item.IdCuentaAtencion;
      }
      if (this.form.TipoVenta == "P") {
        this.clearPacienteExt();
        this.form.DocIdentidadExt = item.Paciente.NroDocumento;
        this.form.PacienteExt = item.Paciente.ApellidosNombres;
        this.form.IdFactDocIdent = item.Paciente.IdFactDocIdent;
      }
      this.form.IdTipoReceta = 1;
      this.form.FechaHoraPrescribe = this.$moment().format("YYYY-MM-DDTHH:mm");
      this.form.IdPrescriptor = item.IdMedicoIngreso;
      this.form.IdCuenta = item.IdCuentaAtencion;
      this.form.EstadoCuentaColor = item.EstadoCuentaColor;
      this.form.NroHistoriaClinica = item.Paciente.NroHistoriaClinica;
      this.form.IdPaciente = item.Paciente.IdPaciente;
      this.form.Paciente = item.Paciente.ApellidosNombres;
      this.form.IdFuenteFinanciamiento = item.IdFuenteFinanciamiento;
      this.form.IdTipoFinanciamiento =
        this.form.TipoVenta === "D" ? item.IdTipoFinanciamiento : 1;
      this.form.FuenteFinanciamiento = item.FuenteFinanciamiento;
      if (item.Diagnosticos.length > 0) {
        let diag = item.Diagnosticos[0];
        this.form.IdDiagnostico = diag?.IdDiagnostico;
        this.form.Diagnostico = "(" + diag.Codigo + ") " + diag?.Diagnostico;
      }
      this.form.IdServicioPaciente = item.DatosActuales.IdServicio;

      let atencionText = `F.ING:${this.$moment(
        item.FechaHoraIngreso,
        "YYYY-MM-DD HH:mm"
      ).format("DD-MM-YYYY")}`;
      atencionText += ` (${item.DatosActuales.TipoServicioAbreviatura}) (ESTADO:${item.EstadoCuenta})`;
      atencionText += ` (${item.DatosActuales.Servicio})`;
      this.form.AtencionText = atencionText;
    },
    handlePaciente(item) {
      this.form.IdPaciente = item.IdPaciente;
      this.form.NroHistoriaClinica = item.NroHistoriaClinica;
      this.form.Paciente = item.ApellidosNombres;
      this.form.PacienteExt = item.ApellidosNombres;
      this.form.DocIdentidadExt = item.NroDocumento;
      this.form.IdFactDocIdent = item.IdFactDocIdent;
    },
    tieneCodigoPrestacionSIS(atencion) {
      let IdSiaSis = atencion.IdSiaSis;
      if (
        !(
          (atencion.IdCuentaAtencion > 0) & (this.config["302"] === "S") &&
          atencion.IdFuenteFinanciamiento === 3
        )
      )
        return true;
      let CodigoPrestacion =
        atencion.CodigoPrestacion || atencion.CodigoPrestacionServicio;
      let UsaFUA = atencion.UsaFUA;
      let TieneDatosAdicionales = atencion.TieneDatosAdicionales;
      let IdTipoServicio = atencion.IdTipoServicio;
      let UsaGalenHos = atencion.UsaGalenHos;
      let state = false;
      if (IdSiaSis === 0) state = true;
      if (this.isNotNull(CodigoPrestacion) && CodigoPrestacion.length > 0)
        state = true;
      if (
        [1, 2, 3].includes(IdTipoServicio) &
        (this.isNull(UsaFUA) || UsaFUA === false)
      )
        state = true;
      if (!TieneDatosAdicionales) state = true;
      if (!state) {
        let msg = new String();
        if ((IdTipoServicio === 3) & !UsaGalenHos)
          msg =
            "El médico de admisión debe asignale el 'Código de Prestación' opción SIGH: Admisión de Emergencia";
        if ((IdTipoServicio === 2) & !UsaGalenHos)
          msg =
            "El médico de admisión debe asignale el 'Código de Prestación' opción SIGH: Admisión de Hospitalización";
        if ((IdTipoServicio === 1) & !UsaGalenHos)
          msg =
            "El médico de admisión debe asignale el 'Código de Prestación' opción SIGH: Registro de Atenciones";
        if (msg.length > 0) {
          msg =
            "La cuenta no tiene 'Código de Prestación SIS' (Formato FUA del SIS) " +
            msg;
          this.$toast2("warning", msg);
        } else {
          state = true;
        }
      }
      return state;
    },
    async handleReceta(item) {
      this.IdEvolucion = item.IdEvolucion; //add
      this.clearReceta();
      if (item.IdEstado !== 1) {
        this.$toast2("warning", `La receta tiene estado ${item.Estado}`);
        this.form.IdReceta = null;
        return;
      }
      if (!item.Vigente) {
        this.$toast2("warning", `La receta no se encuentra vigente`);
        this.form.IdReceta = null;
        return;
      }
      if (this.form.IdReceta != item.IdReceta) {
        this.form.IdReceta = item.IdReceta;
      }
      this.form.IdCuenta = item.IdCuenta;
      // ATENCION
      await this.$nextTick();
      await this.$refs.atencionFieldRef.search();
      await this.$nextTick();
      this.form.IdPaciente = item.Atencion?.IdPaciente;
      this.form.IdServicioPaciente = item.IdServicio;
      this.form.FechaHoraPrescribe = this.$moment(
        item.Fecha,
        "YYYY-MM-DD HH:mm"
      ).format("YYYY-MM-DDTHH:mm");
      this.form.IdTipoReceta = 1;
      this.form.IdPrescriptor = item.IdMedico;
      this.form.esRecetaDosisUnitaria = item.esRecetaDosisUnitaria; // add
      this.form.IdTipoRecetaAtencion = item.IdTipoRecetaAtencion;
      this.form.Detalles = [];
      item.Detalles.forEach((x) => {
        let saldo =
          x.SaldosFarm.find((x) => x.idAlmacen == this.form.IdAlmacen)
            ?.cantidad || 0;
        let SaldoGen = x.SaldosFarm.reduce((a, b) => a + b.cantidad, 0) || 0;
        let precio = x.Precio;
        // saldo = Number(saldo).toFixed(2);
        // let precio = Number(x.Precio).toFixed(2);
        this.form.Detalles.push({
          IdProducto: x.IdItem,
          Codigo: x.Codigo,
          Nombre: x.Nombre,
          Cantidad: x.Cantidad,
          Precio: precio,
          Total: x.Total,
          SaldoFarm: saldo,
          SaldoGen: SaldoGen,
          Saldos: x.SaldosFarm,
          ...x.Producto,
        });
      });
      this.calcTotal();
    },
    changeCantidad(item) {
      item.Total = (item.Cantidad * item.Precio).toFixed(2);
      this.calcTotal();
    },
    calcTotal() {
      let total = 0;
      this.form.Detalles.forEach((x) => {
        total += parseFloat(x.Total);
      });
      this.form.Total = total.toFixed(2);
    },
    changeTab() {
      this.tab = this.tab === "tab-1" ? "tab-2" : "tab-1";
    },
    changeIAFA(value) {
      if (value) {
        this.form.IAFA = 0;
      } else {
        this.form.IAFA = null;
      }
    },
    changeTipoVenta(value) {
      this.form.IdPreVenta = null;
      this.form.IdTipoFinanciamiento = null;
      this.form.IdFuenteFinanciamiento = null;
      this.clearPacienteExt();
      switch (value) {
        case "P":
          this.form.IdTipoFinanciamiento = 1;
          break;
        case "D":
          this.clearCuenta();
          break;

        default:
          this.clearCuenta();
          this.form.IdCuenta = null;
          break;
      }
    },
    clearReceta() {
      // this.clearForm();
      // this.form.IdReceta = null;
      this.form.IdCuenta = null;
      this.form.IdPaciente = null;
      this.form.IdServicioPaciente = null;
      this.form.FechaHoraPrescribe = null;
      this.form.IdTipoReceta = null;
      this.form.IdPrescriptor = null;
      this.form.Detalles = [];
      this.clearCuenta();
    },
    clearCuenta() {
      // this.clearForm();
      // this.form.IdCuenta = null;
      this.form.IdPrescriptor = null;
      this.form.EstadoCuentaColor = null;
      this.form.NroHistoriaClinica = null;
      this.form.IdPaciente = null;
      this.form.Paciente = null;
      this.form.IdFuenteFinanciamiento = null;
      this.form.IdTipoFinanciamiento = null;
      this.form.FuenteFinanciamiento = null;
      this.form.IdDiagnostico = null;
      this.form.IdServicioPaciente = null;
      this.form.AtencionText = null;
      this.clearPacienteExt();
      this.form.Detalles = [];
    },
    clearPaciente() {
      this.form.NroHistoriaClinica = null;
      this.form.IdPaciente = null;
      this.form.Paciente = null;
    },
    clearPacienteExt() {
      this.form.PacienteExt = null;
      this.form.DocIdentidadExt = null;
      this.form.IdFactDocIdent = "1";
    },
    async searchCuenta() {
      if (
        this.isNull(this.form.IdCuenta) ||
        this.$refs.atencionFieldRef.searched
      )
        return;
      this.clearCuenta();
      await this.$refs.atencionFieldRef.search();
    },
    async searchPaciente() {
      if (
        this.isNull(this.form.NroHistoriaClinica) ||
        this.$refs.pacienteFieldRef.searched
      )
        return;
      this.clearPaciente();
      await this.$refs.pacienteFieldRef.search();
    },
    async searchReceta(event) {
      if (this.isNull(this.form.IdReceta) || this.$refs.recetaFieldRef.searched)
        return;
      this.clearReceta();
      await this.$refs.recetaFieldRef.search();
      this.loadRecetaAndPrescripcion();
    },
    async findPacienteExt() {
      if (
        this.isNull(this.form.DocIdentidadExt) &&
        this.form.DocIdentidadExt.length != 8
      )
        return;
      try {
        this.form.busy = true;
        this.$refs.ConsultaReniec.open();
        this.$refs.ConsultaReniec.form.NroDocumento = this.form.DocIdentidadExt;
        await this.$refs.ConsultaReniec.getData();
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.form.busy = false;
      }
    },
    async consultaFiliacionSis() {
      if (
        this.isNull(this.form.DocIdentidadExt) &&
        this.form.DocIdentidadExt.length != 8
      )
        return;
      try {
        this.form.busy = true;
        this.$refs.ConsultaFiliacion.form.TipoBusqueda = "PorDocumento";
        this.$refs.ConsultaFiliacion.form.NroDocumento =
          this.form.DocIdentidadExt;
        await this.$refs.ConsultaFiliacion.getData();
        this.$refs.ConsultaFiliacion.clickAccept();
      } catch (error) {
        this.$toast("error", "Error al consultar la filiacion.");
        this.findPacienteExt();
      } finally {
        this.form.busy = false;
      }
    },
    handleConsultaFiliacion(data) {
      if (data?.filiacion?.Estado) {
        this.$store.dispatch("SHOW_CONFIRM", {
          title: `${data.filiacion?.FullName} CUENTA CON SIS ACTIVO`,
          message:
            "Por regulaciones y políticas la venta sera auditada, Desea continuar?",
          callback: () => {
            this.findPacienteExt();
          },
          fallback: () => {},
        });
      } else {
        this.findPacienteExt();
      }
    },
    handlePacienteExt(data) {
      this.form.PacienteExt = `${data.ApellidoPaterno} ${data.ApellidoMaterno} ${data.Nombres}`;
    },
    removeDetail(index) {
      let rm = this.form.Detalles.splice(index, 1);
      this.form.errors.clear(`Detalles.${rm[0].idx_xyz}.Cantidad`);
      this.$emit("removed", rm[0]);
      this.calcTotal();
    },
    validateForm() {
      this.form.errors.clear();
      this.form.Detalles.forEach((element, idx) => {
        // if (this.isNull(element.Cantidad) || element.Cantidad == 0) {
        //     this.form.errors.set(`Detalles.${idx}.Cantidad`, "Debe ingresar una cantidad valida");
        // }
        if (this.isNull(element.IdProducto)) {
          this.form.errors.set(
            `Detalles.${idx}.Cantidad`,
            "Debe selecionar un producto"
          );
        }
      });
      return !this.form.errors.any();
    },
    async validateDetails() {
      let valid = true;
      let temps = [];
      this.form.Detalles.forEach((element, idx) => {
        if (element.Cantidad > element.SaldoFarm) {
          valid = false;
          temps.push(element);
        }
      });
      if (valid) return true;
      let res = await this.$refs.stockWarning.open(temps, this.form.IdAlmacen);
      return res;
    },
    detailError(idx) {
      return (
        this.form.errors.get(`Detalles.${idx}.Cantidad`) ||
        this.form.errors.get(`Detalles.${idx}.IdProducto`) ||
        this.form.errors.get(`Detalles.${idx}.Cantidad`) ||
        this.form.errors.get(`Detalles.${idx}.Precio`) ||
        this.form.errors.get(`Detalles.${idx}.Total`)
      );
    },

    loadRecetaAndPrescripcion() {
      if (this.IdEvolucion && this.form.IdCuenta) {
        this.$refs.RecetaHistory.getData();
        this.$refs.PrescripcionHistory.getData();
      }
    },

    clearSelectMedLot() {
      this.form.Producto = null;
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

.pt-0-fix >>> .v-input__prepend-outer {
  margin-top: 0px !important;
}

.fix-check-lbl {
  margin-top: 0px !important;
  padding-top: 0px !important;
}

.fix-check-lbl >>> label {
  margin-bottom: 20px !important;
  margin-top: 0px !important;
}

.doc-input >>> input[type="number"]::-webkit-inner-spin-button,
.doc-input >>> input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Estilo para Firefox */
.doc-input {
  -moz-appearance: textfield;
}
</style>

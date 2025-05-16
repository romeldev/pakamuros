<template>
    <CDataForm dialogWidth="110rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>

        <template v-slot:body>
            <v-row dense>
                <template v-if="form.MovNumero">
                    <v-col cols="3">
                        <v-text-field label="N° Nota Ingreso" hide-details="auto" dense outlined readonly
                            v-model="form.MovNumero" :loading="form.busy"
                            :error-messages="form.errors.get('MovNumero')">
                        </v-text-field>
                    </v-col>
                    <v-col cols="3">
                        <v-text-field label="Fecha Registro" hide-details="auto" dense outlined readonly
                            v-model="form.FechaCreacion" :loading="form.busy"
                            :error-messages="form.errors.get('FechaCreacion')">
                        </v-text-field>
                    </v-col>
                    <v-col cols="3">
                        <v-text-field label="Estado" hide-details="auto" dense outlined readonly v-model="form.Estado"
                            :loading="form.busy" :error-messages="form.errors.get('Estado')">
                        </v-text-field>
                    </v-col>
                    <v-col cols="3">
                        <v-autocomplete label="Motivo Anulación" hide-details="auto" dense outlined
                            v-model="form.IdMotivoAnulacion" :items="meta['motivosAnulacion'] || []"
                            :loading="form.busy" :error-messages="form.errors.get('IdMotivoAnulacion')">
                        </v-autocomplete>
                    </v-col>
                </template>
                <v-col cols="4">
                    <v-autocomplete label="Farmacia Origen" hide-details="auto" dense outlined
                        :disabled="disable.IdAlmacenOrigen || isNull(form.IdTipoConcepto)"
                        v-model="form.IdAlmacenOrigen" :items="meta['almacenesFiltrados']" :readonly="readonly"
                        :loading="form.busy" :error-messages="form.errors.get('IdAlmacenOrigen')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <v-autocomplete label="Concepto" hide-details="auto" dense outlined v-model="form.IdTipoConcepto"
                        :items="conceptos" :readonly="readonly" :loading="form.busy"
                        :disabled="isNull(form.IdAlmacenDestino)" :error-messages="form.errors.get('IdTipoConcepto')"
                        @change="changeConcepto()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <v-autocomplete label="Farmacia Destino" hide-details="auto" dense outlined
                        :background-color="form.IdAlmacenDestino ? 'blue lighten-5' : 'error lighten-4'"
                        v-model="form.IdAlmacenDestino" :items="meta['almacenes']" :loading="form.busy"
                        :readonly="readonly" :error-messages="form.errors.get('IdAlmacenDestino')"
                        @change="changeAlmacen($event)">
                    </v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <v-row dense>
                        <v-col cols="12">
                            <v-autocomplete label="TIPO DOCUMENTO" hide-details="auto" dense outlined
                                :disabled="disable.DocumentoIdTipo" v-model="form.DocumentoIdTipo"
                                :items="meta['documentos']" :readonly="readonly" :loading="form.busy"
                                :error-messages="form.errors.get('DocumentoIdTipo')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete label="Tipo Documento Origen" hide-details="auto" dense outlined
                                :disabled="disable.DocumentoOrigenId" v-model="form.DocumentoOrigenId"
                                :items="meta['documentos']" :readonly="readonly" :loading="form.busy"
                                :error-messages="form.errors.get('DocumentoOrigenId')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete label="Tipo compra" hide-details="auto" dense outlined
                                :disabled="disable.IdTipoCompra" :readonly="readonly" v-model="form.IdTipoCompra"
                                :items="tiposCompra" :loading="form.busy"
                                :error-messages="form.errors.get('IdTipoCompra')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Ruc Proveedor" hide-details="auto" dense outlined v-model="form.RUC"
                                :disabled="disable.RUC" :readonly="readonly" :loading="form.busy" v-mask="'###########'"
                                @keydown.enter="fetchProveedor()" :error-messages="form.errors.get('RUC')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="9">
                            <v-text-field label="Proveedor" hide-details="auto" dense outlined v-model="form.Proveedor"
                                :disabled="disable.Proveedor" readonly :loading="form.busy"
                                :error-messages="form.errors.get('Proveedor')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea label="Observaciones" hide-details="auto" dense outlined rows="3"
                                :disabled="disable.Observaciones" :readonly="readonly" v-model="form.Observaciones"
                                :loading="form.busy" :error-messages="form.errors.get('Observaciones')">
                            </v-textarea>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="8">
                    <v-row dense>
                        <v-col cols="6">
                            <v-text-field label="N° Documento" hide-details="auto" dense outlined
                                :disabled="disable.DocumentoNumero" v-model="form.DocumentoNumero" :readonly="readonly"
                                :loading="form.busy" :error-messages="form.errors.get('DocumentoNumero')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Fecha Recepción" hide-details="auto" dense outlined
                                :disabled="disable.FechaRecepcion" :readonly="readonly" v-model="form.FechaRecepcion"
                                :loading="form.busy" type="date" :error-messages="form.errors.get('FechaRecepcion')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <!-- <v-text-field label="N° Documento Origen" hide-details="auto" dense outlined
                                :disabled="disable.DocumentoOrigenNumero" :readonly="readonly"
                                v-model="form.DocumentoOrigenNumero" :loading="form.busy"
                                :error-messages="form.errors.get('DocumentoOrigenNumero')">
                            </v-text-field> -->
                            <v-text-field label="N° Documento Origen" hide-details="auto" dense outlined
                                :disabled="disable.DocumentoOrigenNumero" :readonly="readonly"
                                @keydown.enter="findNroDocOrigen" v-model="form.DocumentoOrigenNumero"
                                :loading="form.busy" :error-messages="form.errors.get('DocumentoOrigenNumero')">
                                <template #append>
                                    <v-btn v-if="form.DocumentoOrigenId == 14" icon color="primary"
                                        @click="findNroDocOrigen" :disabled="readonly">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>
                                </template>
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Fecha Documento Origen" hide-details="auto" dense outlined
                                :disabled="disable.FechaDocOrigen" :readonly="readonly" v-model="form.FechaDocOrigen"
                                :loading="form.busy" type="date" :error-messages="form.errors.get('FechaDocOrigen')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-autocomplete label="TIPO PROCESO" hide-details="auto" dense outlined
                                :disabled="disable.IdTipoProceso" :readonly="readonly" v-model="form.IdTipoProceso"
                                :items="procesos" :loading="form.busy"
                                :error-messages="form.errors.get('IdTipoProceso')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="N°PROCESO" hide-details="auto" dense outlined
                                v-model="form.NumeroProceso" :disabled="disable.NumeroProceso" :readonly="readonly"
                                :loading="form.busy" :error-messages="form.errors.get('NumeroProceso')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <fieldset>
                                <legend>
                                    <v-btn class="font-custom control-label" :disabled="disable.Foraneo" small text
                                        @click="changeForaneo()" :readonly="readonly">
                                        <v-icon>
                                            {{ form.Foraneo ? 'mdi-checkbox-marked-outline' :
                                                'mdi-checkbox-blank-outline' }}
                                        </v-icon>
                                        Paciente Foráneo
                                    </v-btn>
                                </legend>
                                <v-row dense>

                                    <template v-if="form.Foraneo">
                                        <v-col cols="2">
                                            <v-text-field label="Serie" hide-details="auto" dense outlined
                                                v-model="form.Serie" :readonly="readonly" :loading="form.busy"
                                                v-mask="'XXXX'" :error-messages="form.errors.get('Serie')"
                                                :clearable="!readonly" @click:clear="clearComprobante()"
                                                @keydown.enter="searchComprobante()">
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="3">
                                            <v-text-field label="Correlativo" hide-details="auto" dense outlined
                                                v-model="form.Correlativo" :readonly="readonly" :loading="form.busy"
                                                v-mask="'########'" :error-messages="form.errors.get('Correlativo')"
                                                :clearable="!readonly" @click:clear="clearComprobante()"
                                                @keydown.enter="searchComprobante()">
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="7">
                                            <v-text-field label="Razón Social" hide-details="auto" dense outlined
                                                v-model="form.RazonSocial" :readonly="readonly" :loading="form.busy"
                                                disabled :error-messages="form.errors.get('RazonSocial')">
                                            </v-text-field>
                                        </v-col>
                                    </template>

                                    <template v-else>
                                        <v-col cols="3">
                                            <AtencionField ref="atencionFieldRef" :clearable="!readonly"
                                                disabledSearched v-model="form.IdCuenta" apiUrl="/farmacia/common"
                                                @handleItem="handleAtencion" :readonly="readonly"
                                                :disabled="disable.IdCuenta" :loading="form.busy"
                                                :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                                                :errorMessages="form.errors.get('IdCuenta')"
                                                @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                                            </AtencionField>
                                        </v-col>
                                        <v-col cols="9">
                                            <v-textarea hide-details="auto" dense readonly class="rm-inputline"
                                                v-model="form.CuentaInfo" rows="1" :loading="form.busy"
                                                background-color="yellow lighten-5"
                                                :error-messages="form.errors.get('CuentaInfo')">
                                            </v-textarea>
                                        </v-col>
                                        <v-col cols="3">
                                            <v-text-field label="N° Archivo" hide-details="auto" dense outlined readonly
                                                v-model="form.HC" :loading="form.busy" :disabled="disable.HC"
                                                :error-messages="form.errors.get('HC')">
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="9">
                                            <v-text-field hide-details="auto" dense v-model="form.Paciente" readonly
                                                class="rm-inputline" :loading="form.busy"
                                                background-color="yellow lighten-5"
                                                :error-messages="form.errors.get('Paciente')">
                                            </v-text-field>
                                        </v-col>
                                    </template>
                                </v-row>
                            </fieldset>
                        </v-col>
                    </v-row>
                </v-col>
                <!-- <v-col cols="2" class="text-left" v-if="showFarmBtn">
                    <v-btn color="info" dark rounded small @click="$refs.BuscarMedicamento.open()">
                        <v-icon left>mdi-magnify</v-icon>
                        FARMACIA
                    </v-btn>
                    <BuscarMedicamento ref="BuscarMedicamento" @click:select="handleBuscarMedicamento"
                        :closeAfterSelect="false" :tipoPrecioNiNs="form.TipoPrecioNiNs" />
                </v-col> -->
                <v-col class="text-left" v-if="showFarmBtn">
                    <VSelectMed v-model="searchMed.Search" ref="`VSelectMed" @click:item="handleMed($event)"
                        @click:clear="clearMed()" title="Farmacia" :IdFarmacia="form.IdAlmacenDestino"
                        :tipoPrecioNiNs="form.TipoPrecioNiNs" :search="isNull(searchMed.IdProducto)" />
                </v-col>
                <v-col cols="12">
                    <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                        :readonly="readonly || disable.DetallesCant" :perPage="-1">

                        <template #DocumentoNumero="{ item }">
                            <span style="font-size: 0.7rem;">{{ item.DocumentoNumero }}</span>
                        </template>

                        <template #FechaDocumento="{ item }">
                            <span style="font-size: 0.7rem;">{{ item.FechaDocumento }}</span>
                        </template>

                        <template #AlmacenOrigen="{ item }">
                            <span style="font-size: 0.7rem;">{{ item.AlmacenOrigen }}</span>
                            <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.IdAlmacenOrigen`)" />
                        </template>

                        <template #nro="{ index }">
                            {{ index + 1 }}
                        </template>

                        <template #Nombre="{ item, index }">
                            <span>
                                <strong class="primary--text">({{ item.Item ?? index + 1 }})
                                </strong> {{ item.Nombre }}
                            </span><br>
                            <ErrorsMsg :errors="detailError(item.idx_xyz)" />
                        </template>

                        <template #TipoSalidaBienInsumo="{ item }">
                            <v-select dense hide-details="auto" class="rm-inputline" :background-color="detailsColor"
                                :items="meta['tiposSalida'] || []" v-model="item.IdTipoSalidaBienInsumo"
                                :readonly="disableDetails || readonly">
                            </v-select>
                        </template>

                        <template #RegistroSanitario="{ item }">
                            <v-text-field dense hide-details="auto" :background-color="detailsColor"
                                v-model="item.RegistroSanitario" @keyup.enter="searchRegistro(item)"
                                :readonly="disableDetails || readonly">
                                <template #append v-if="item.FindRegSanitario">
                                    <v-btn icon @click="item.FindRegSanitario ? $refs.json.open(item.Payload) : null"
                                        color="primary">
                                        <v-icon color="primary">mdi-information-variant-circle-outline</v-icon>
                                    </v-btn>
                                </template>
                            </v-text-field>
                        </template>

                        <template #Lote="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.Lote"
                                :readonly="disableDetails || readonly">
                            </v-text-field>
                        </template>

                        <template #FechaVencimiento="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.FechaVencimiento"
                                :readonly="disableDetails || readonly" type="date">
                            </v-text-field>
                        </template>

                        <template #Cantidad="{ item }">
                            <v-text-field dense v-mask="'############'" hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.Cantidad" @keyup="changeItemDetail(item)"
                                :readonly="disable.DetallesCant || readonly">
                            </v-text-field>
                        </template>
                        <template #Precio="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline" type="number"
                                v-model="item.Precio" @keyup="changeItemDetail(item)"
                                :readonly="disable.DetallesCant || readonly">
                            </v-text-field>
                        </template>

                        <template #actions="{ item }">
                            <v-btn icon @click="removeDetail(item.idx_xyz)" x-small :disable="readonly">
                                <v-icon color="error">mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </CSlimDataTable>
                </v-col>
                <OrdenCompraDetails ref="ordenCompraDetails" />
                <JsonMsgDialog ref="json" title="DETALLE DE REGISTRO SANITARIO" />
            </v-row>
        </template>
        <template #prepend.actions>
            <v-card-actions class="py-0">
                <v-spacer></v-spacer>
                <strong>TOTAL: {{ form.Total }}</strong>
            </v-card-actions>
        </template>
    </CDataForm>
</template>

<script>
import VSelectMed from "./VSelectMed.vue";
import { mapActions, mapState } from "vuex";
import BuscarMedicamento from './BuscarMedicamento.vue'
import OrdenCompraDetails from './OrdenCompraDetails.vue'
export default {
    components: {
        BuscarMedicamento, OrdenCompraDetails, VSelectMed
    },
    data: () => ({
        title: "FORMULARIO NOTA DE INGRESO ALMACEN",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/almacen/nota/ingreso",
        IdTipoDocumentoNINGUNO: 22,
        meta: [],
        metaLoaded: false,
        searchMed: {
            Search: null,
            IdProducto: null,
        },
        form: new Form({
            MovNumero: null,
            MovTipo: null,
            FechaCreacion: null,
            Estado: null,
            IdAlmacenOrigen: null,
            IdAlmacenDestino: null,
            //
            IdTipoConcepto: null,
            DocumentoIdTipo: null,
            DocumentoOrigenId: null,
            IdTipoCompra: null,
            Observaciones: null,
            //
            DocumentoNumero: null,
            DocumentoOrigenNumero: null,
            IdTipoProceso: null,
            FechaRecepcion: Moment().format('YYYY-MM-DD'),
            FechaDocOrigen: null,
            NumeroProceso: null,
            //RUC
            IdComprobantePago: null,
            IdProveedor: null,
            RUC: null,
            Proveedor: null,
            Foraneo: false,
            Serie: null,
            Correlativo: null,
            RazonSocial: null,
            IdCuenta: null,
            CuentaInfo: null,
            HC: null,
            Paciente: null,
            Detalles: [],
            IdMotivoAnulacion: null,
            // PRODUCTOS
            TipoPrecioNiNs: null,
            EsUnaDonacionOestrategico: null,
            Total: 0,
        }),
        disable: new Form({
            IdAlmacenOrigen: false,
            IdAlmacenDestino: false,
            IdTipoConcepto: false,
            DocumentoIdTipo: true,
            DocumentoOrigenId: true,
            DocumentoNumero: true,
            FechaRecepcion: true,
            DocumentoOrigenNumero: true,
            FechaDocOrigen: true,
            Observaciones: false,
            IdTipoProceso: true,
            IdTipoCompra: true,
            NumeroProceso: true,
            RUC: true,
            Foraneo: true,
            HC: true,
            IdCuenta: true,
            Detalles: false,
            DetallesCant: false,
            DetallesHeaderAdd: false,
        })
    }),
    computed: {
        ...mapState({
            idFarmNIFDefault: state => state.farmacia.maestras.IdFarmNI,
        }),
        respHeaders() {
            let headers = [
                { text: "N° Doc.", value: "DocumentoNumero", sortable: false, "width": "5rem" },
                { text: "Fecha Doc.", value: "FechaDocumento", sortable: false, "width": "5rem" },
                { text: "Farmacia", value: "AlmacenOrigen", sortable: false, "width": "10rem" },
                { text: "Código", value: "Codigo", sortable: false, "width": "5rem" },
                { text: "Nombre Producto", value: "Nombre", sortable: true },
                { text: "Tipo Salida", value: "TipoSalidaBienInsumo", sortable: false, "width": "10rem" },
                { text: "Registro Sanitario", value: "RegistroSanitario", sortable: false, "width": "10rem" },
                { text: "Fecha Vencimiento", value: "FechaVencimiento", sortable: false, "width": "7rem" },
                { text: "Lote", value: "Lote", sortable: false, "width": "10rem" },
                { text: "Saldo", value: "SaldoFarm", sortable: false, "width": "5rem" },
                { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "Total", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "24px" }
            ];
            if (this.action !== 'create') {
                return headers.filter(x => !['FechaDocumento', 'AlmacenOrigen', 'actions'].includes(x.value));
            }
            if (this.disable.DetallesHeaderAdd) {
                return headers.filter(x => !['DocumentoNumero', 'FechaDocumento', 'AlmacenOrigen'].includes(x.value));
            }
            return headers;
        },
        conceptos() {
            if (!this.form.IdAlmacenDestino
                || !this.meta['conceptos']
                || !this.meta['almacenes']) return [];
            let almacen = this.meta['almacenes'].find(x => x.value === this.form.IdAlmacenDestino);
            return this.meta['conceptos'].filter(x => x.TipoMov === 'E'
                && x.TipoAlmacen === almacen.TipoAlmacen
                && x.TipoSuministro === almacen.TipoSuministro
            ).map(x => ({ ...x, disabled: false }));
        },
        concepto() {
            if (!this.form.IdTipoConcepto) return null;
            return this.conceptos.find(x => x.value === this.form.IdTipoConcepto);
        },
        tiposCompra() {
            if (!this.concepto) return [];
            if (this.concepto.NiEsCompra) return this.meta['tiposCompra'].filter(x => x.value != 1);
            return this.meta['tiposCompra'] || [];
        },
        procesos() {
            if (!this.concepto) return [];
            if (this.concepto.NiEsCompra) return this.meta['procesos'].filter(x => x.value != 1);
            return this.meta['procesos'] || [];
        },
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        isCentroSalud() {
            return this.meta['config']?.[282] === 'S';
        },
        disableDetails() {
            return this.disable.Detalles || this.readonly;
        },
        detailsColor() {
            return this.disableDetails ? null : 'blue lighten-5';
        },
        showFarmBtn() {
            return this.isCreate && this.form.IdAlmacenDestino && this.form.IdTipoConcepto && !(!this.isNull(this.form.CuentaInfo) || !this.isNull(this.form.IdComprobantePago))
        }
    },
    created() {
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacenDestino = this.idFarmNIFDefault;
        },
        clearCuenta() {
            this.form.IdCuenta = null;
            this.form.CuentaInfo = null;
            this.form.HC = null;
            this.form.Paciente = null;
            this.form.Detalles = [];
            this.$refs.atencionFieldRef.clear();
            this.disable.HC = false;
        },
        clearComprobante() {
            this.form.IdComprobantePago = null;
            this.form.Serie = null;
            this.form.Correlativo = null;
            this.form.RazonSocial = null;
            this.clearCuenta();
            this.form.Detalles = [];
        },
        async openForm(action = 'create', data) {
            this.form.IdAlmacenDestino = this.idFarmNIFDefault;
            this.action = action;
            this.dialog = true;
            await this.getResources();
            if (data) {
                this.form.fillMatch(data);
                await this.find(data.MovNumero);
            }
        },
        async elijeSiEsEstrategicoDevuelveId(IdTipoSalidaBienInsumo, Nombre) {
            //sghVentaEstrategico
            if (IdTipoSalidaBienInsumo == 3) {
                let { value } = await Swal.fire({
                    text: `El insumo ${Nombre} es de tipo de salida: 'IntervSanitarias/Ventas', lo registrará como VENTAS?`,
                    icon: 'question',
                    showDenyButton: true,
                    confirmButtonText: "Si, solo VENTA!",
                    denyButtonText: "No, solo ESTRATEGICO!",
                });
                if (value) return 1;
                return 2;
            } else {
                return IdTipoSalidaBienInsumo;
            }
        },
        async handleBuscarMedicamento({ item }) {
            this.disable.DetallesHeaderAdd = true;
            let IdTipoSalidaBienInsumo = await this.elijeSiEsEstrategicoDevuelveId(item.IdTipoSalidaBienInsumo, item.Descripcion);
            // if (this.form.Detalles.find(x => x.Codigo === item.Codigo)) return;
            this.form.Detalles.push({
                IdTipoSalidaBienInsumo: IdTipoSalidaBienInsumo,
                Nombre: item.Descripcion,
                Codigo: item.Codigo,
                IdProducto: item.IdProducto,
                Precio: item.Precio,
                Cantidad: 0,
                Total: 0,
            });
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        async submit() {
            try {
                if (!this.validateForm()) return;
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                if (this.action === 'create') {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data);
                } else if (this.action === 'delete') {
                    let { data } = await this.form.delete(this.apiUrl + '/' + this.form.MovNumero);
                    this.$emit("event:success", data);
                }
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
            }
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('CRUDAlmacenNotaIngreso');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async fetchProveedor() {
            this.form.Proveedor = null;
            this.form.IdProveedor = null;
            if (!this.form.RUC) return;
            try {
                this.form.busy = true;
                let params = { service: 'BuscarProveedor' }
                params.params = { ruc: this.form.RUC };
                let { data } = await this.fetchCommon(params);
                console.log(data);
                this.form.Proveedor = data.RazonSocial;
                this.form.IdProveedor = data.IdProveedor;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async findMovVentaDetallesPorCuenta() {
            try {
                this.form.busy = true;
                let params = { service: 'findMovVentaDetallesPorCuenta' }
                params.params = { IdCuenta: this.form.IdCuenta };
                let { data } = await this.fetchCommon(params);
                this.handleVentasWithDetails(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async searchComprobante() {
            try {
                this.form.busy = true;
                let params = { service: 'findMovVentaPorComprobante' }
                params.params = { Serie: this.form.Serie };
                params.params.Correlativo = this.form.Correlativo;
                let { data } = await this.fetchCommon(params);
                if (data.length > 0) {
                    this.form.RazonSocial = data[0].RazonSocial;
                    this.form.IdComprobantePago = data[0].IdComprobantePago;
                    this.form.IdCuenta = data[0].IdCuenta;
                    this.handleVentasWithDetails(data);
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async getAlmacenesFiltrados(filter) {
            try {
                this.form.busy = true;
                this.meta['almacenesFiltrados'] = [];
                this.form.IdAlmacenOrigen = null;
                let params = { service: 'almacenesFiltrar' }
                params.params = { filter: filter };
                let { data } = await this.fetchCommon(params);
                this.meta['almacenesFiltrados'] = data;
                if (data.length === 1) {
                    this.form.IdAlmacenOrigen = data[0].value;
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async find(numero) {
            try {
                this.form.busy = true;
                let { data } = await this.form.get(`${this.apiUrl}/${numero}`);
                this.form.IdTipoConcepto = data.IdTipoConcepto;
                this.form.IdAlmacenDestino = data.IdAlmacenDestino;
                // await this.changeConcepto();
                await this.getAlmacenesByConcept();
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.atencionFieldRef.searched) return;
            await this.$refs.atencionFieldRef.search()
        },
        async handleAtencion(item) {
            if (item.IdEstadoCuenta != 1) {
                this.$toast2('warning', 'La cuenta no se encuentra ABIERTA');
                this.form.IdCuenta = null;
                return;
            }
            this.form.IdCuenta = item.IdCuenta;
            this.form.CuentaInfo = item.CuentaInfo;
            this.form.HC = item.Paciente.NroHistoriaClinica;
            this.form.Paciente = item.Paciente.ApellidosNombres;
            this.disable.HC = true;
            if (this.form.IdTipoConcepto == 21) {
                //DEVOLUCION PACIENTE
                await this.findMovVentaDetallesPorCuenta();
            }
        },
        handleVentasWithDetails(ventas) {
            this.disable.Detalles = true;
            this.disable.DetallesHeaderAdd = false;
            this.form.Detalles = [];
            for (let venta of ventas) {
                for (let item of venta.Detalles) {
                    // if (this.form.Detalles.find(x => x.Codigo === item.Codigo)) continue;
                    let Cantidad = item.Cantidad - item.CantidadDevuelta;
                    if (Cantidad <= 0) continue;
                    let Total = Cantidad * item.Precio;
                    Total = parseFloat(Total).toFixed(4);
                    let CantidadMax = Cantidad;
                    let DocumentoNumero = venta.DocumentoNumero;
                    let FechaDocumento = venta.FechaDocumento;
                    let AlmacenOrigen = venta.AlmacenOrigen;
                    let IdAlmacenOrigen = venta.IdAlmacenOrigen;
                    this.form.Detalles.push({
                        ...item,
                        Cantidad,
                        Total,
                        CantidadMax,
                        DocumentoNumero,
                        FechaDocumento,
                        AlmacenOrigen,
                        IdAlmacenOrigen,
                    });
                }
            }
        },
        changeAlmacen(value) {
            this.clearForm();
            if (value) {
                this.$store.commit("farmacia/maestras/SET_ID_FARM_NI", value);
            }
            this.form.IdAlmacenDestino = value;
        },
        changeForaneo() {
            this.form.Foraneo = !this.form.Foraneo;
            // this.form.RUC = null;
            // this.form.Proveedor = null;
        },
        clearByConcepto() {
            this.form.DocumentoIdTipo = null;
            this.form.DocumentoOrigenId = null;
            this.form.IdTipoCompra = null;
            this.form.Observaciones = null;
            this.form.DocumentoNumero = null;
            this.form.FechaRecepcion = Moment().format('YYYY-MM-DD');
            this.form.DocumentoOrigenNumero = null;
            this.form.FechaDocOrigen = null;
            this.form.IdTipoProceso = null;
            this.form.NumeroProceso = null;
            this.form.IdProveedor = null;
            this.form.RUC = null;
            this.form.Proveedor = null;
            this.form.Foraneo = false;
            this.form.IdCuenta = null;
            this.form.CuentaInfo = null;
            this.form.HC = null;
            this.form.Paciente = null;
            this.form.Detalles = [];
        },
        async changeConcepto() {
            this.clearByConcepto();
            if (!this.form.IdTipoConcepto) return;
            if (!this.concepto) return;
            let item = this.concepto;
            this.disable.Detalles = false;
            this.form.DocumentoIdTipo = item.DocumentoId;
            this.form.DocumentoOrigenId = item.NiDocumentoOrigenId;

            /**NINGUN DOCUMENTO */
            let docNinguno = item.DocumentoId == this.IdTipoDocumentoNINGUNO;
            let docONinguno = item.NiDocumentoOrigenId == this.IdTipoDocumentoNINGUNO;
            this.disable.DocumentoNumero = docNinguno;
            this.disable.FechaRecepcion = docNinguno;
            this.disable.DocumentoOrigenNumero = docONinguno;
            this.disable.FechaDocOrigen = docONinguno;

            /**ES COMPRA */
            let NiEsCompra = this.concepto?.NiEsCompra;
            if (NiEsCompra) {
                let notConcept01 = item.ConceptoCodigo != '01';
                this.disable.IdTipoProceso = notConcept01;
                this.disable.IdTipoCompra = notConcept01;
                this.disable.NumeroProceso = notConcept01;
                this.disable.RUC = false;
            } else {
                this.disable.IdTipoProceso = true;
                this.disable.IdTipoCompra = true;
                this.disable.NumeroProceso = true;
                this.disable.RUC = true;
                this.form.IdTipoCompra = 1;
                this.form.IdTipoProceso = 1;
            }

            /**ES DEVOLUCION PACIENTE*/
            this.form.Foraneo = false;
            this.disable.Foraneo = true;
            let NiEsDevolucionPaciente = item.NiEsDevolucionPaciente;
            this.disable.Foraneo = !NiEsDevolucionPaciente;
            this.disable.HC = !NiEsDevolucionPaciente;
            this.disable.IdCuenta = !NiEsDevolucionPaciente;
            if (NiEsDevolucionPaciente) {
                this.disable.DocumentoOrigenNumero = true;
                this.disable.FechaDocOrigen = true;
                this.disable.FechaRecepcion = false;
            }
            await this.getAlmacenesByConcept();
            /**PRODUCTOS*/
            this.form.TipoPrecioNiNs = item.TipoPrecioParaNiNs;
            if (item.value == 3) {
                //Donaciones
                this.form.EsUnaDonacionOestrategico = 4;
                this.disable.RUC = false;
            } else if (item.value == 8) {
                //Estrategicos
                this.form.EsUnaDonacionOestrategico = 2;
            } else {
                this.form.EsUnaDonacionOestrategico = 0;
            }
        },

        async getAlmacenesByConcept() {
            if (!this.concepto) return;
            if (this.isCentroSalud) {
                await this.getAlmacenesFiltrados(this.concepto.NiFiltroAlmacenOrigenCS);
            } else {
                await this.getAlmacenesFiltrados(this.concepto.NiFiltroAlmacenOrigen);
            }
        },

        changeItemDetail(item) {
            if (item.hasOwnProperty('CantidadMax') && item.Cantidad > item.CantidadMax) {
                item.Cantidad = item.CantidadMax;
            }
            let total = item.Cantidad * item.Precio;
            item.Total = parseFloat(total).toFixed(4);
            this.calcTotal();
        },

        calcTotal() {
            let total = 0;
            this.form.Detalles.forEach(x => {
                total += parseFloat(x.Total);
            });
            this.form.Total = total.toFixed(4);
        },

        removeDetail(index) {
            let rm = this.form.Detalles.splice(index, 1);
        },

        validateForm() {
            this.form.errors.clear();
            let pass = true;
            //validate only one farmacia
            this.form.Detalles.forEach(x => {
                if (!this.isNull(x.IdAlmacenOrigen) && x.IdAlmacenOrigen != this.form.IdAlmacenDestino) {
                    this.form.errors.set(`Detalles.${x.idx_xyz}.IdAlmacenOrigen`, 'Debe ser igual que la farmacia destino');
                    pass = false;
                }
            });
            if (this.action == 'delete' && this.isNull(this.form.IdMotivoAnulacion)) {
                this.form.errors.set('IdMotivoAnulacion', 'El motivo de anulación es requerido');
                pass = false;
            }
            return pass;
        },

        async findNroDocOrigen() {
            if (this.form.DocumentoOrigenId != 14) return;
            if (this.isNull(this.form.DocumentoOrigenNumero, true)) return;
            try {
                this.form.busy = true;
                let params = {};
                params.service = "findOrdenCompraItems";
                params.params = { NroOrden: this.form.DocumentoOrigenNumero };
                let { data } = await this.fetchCommon(params);
                let res = await this.$refs.ordenCompraDetails.open(data);
                this.form.Detalles = [];
                if (!this.isNull(res) && res.length > 0) {
                    this.disable.DetallesHeaderAdd = true;
                    for (let index = 0; index < data.length; index++) {
                        const element = data[index];
                        let insumo = element.Bien.InsumoFarm;
                        let IdTipoSalidaBienInsumo = await this.elijeSiEsEstrategicoDevuelveId(insumo.IdTipoSalidaBienInsumo, insumo.Nombre);
                        let temp = {
                            IdTipoSalidaBienInsumo: IdTipoSalidaBienInsumo,
                            Nombre: insumo.Nombre,
                            Codigo: insumo.Codigo,
                            IdProducto: insumo.IdProducto,
                            Precio: element.PrecUnitMoneda,
                            Cantidad: element.CantRecibida,
                            Total: element.PrecTotalMoneda,
                            FindRegSanitario: false,
                        };
                        if (element.MovAlmacenDetalle.Parts.length == 1) {
                            let reg = element.MovAlmacenDetalle.Parts[0];
                            if (reg.FV) {
                                let date = reg.FV;
                                let date_parts = reg.FV.split('/');
                                console.log(date_parts);
                                if (date_parts.length == 2) {
                                    date = Moment(`01/${date}`, 'DD/MM/YYYY').endOf('month').format('YYYY-MM-DD');
                                } else {
                                    date = Moment(date, 'DD/MM/YYYY').format('YYYY-MM-DD');
                                }
                                temp.FechaVencimiento = date;
                            }
                            temp.Lote = reg.Lote ?? null;
                            temp.RegistroSanitario = reg.RS ?? null;
                            if (temp.RegistroSanitario) {
                                this.searchRegistro(temp);
                            }
                        }
                        this.form.Detalles.push(temp)
                    }
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async searchRegistro(item) {
            try {
                this.form.busy = true;
                let params = {};
                params.service = "findOrFetch";
                params.params = { RegistroSanitario: item.RegistroSanitario };
                let { data } = await this.$fetchCommon('/farmacia/common', params);
                // item.FechaVencimiento = data.FechaVencimiento;
                item.FindRegSanitario = true;
                item.Payload = data;
                // this.$refs.json.open(item.Payload);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        // async searchRegistro(item) {
        //     try {
        //         this.form.busy = true;
        //         let resp = await fetch(`${this.meta.urlSrv}/scraper/digemid/find/${item.RegistroSanitario}`);
        //         let data = await resp.json()
        //         console.log(data);
        //         if (data.length > 0) {
        //             let temp = data[0];
        //             item.FechaVencimiento = temp.expires_at;
        //             item.Payload = temp.payload;
        //             item.FindRegSanitario = true;
        //             this.$refs.json.open(item.Payload);
        //         }
        //     } catch (error) {
        //         this.$toast2('error', error);
        //     } finally {
        //         this.form.busy = false;
        //     }
        // },
        detailError(idx) {
            return this.form.errors.get(`Detalles.${idx}.Cantidad`)
                || this.form.errors.get(`Detalles.${idx}.IdProducto`)
                || this.form.errors.get(`Detalles.${idx}.IdTipoSalidaBienInsumo`)
                || this.form.errors.get(`Detalles.${idx}.Cantidad`)
                || this.form.errors.get(`Detalles.${idx}.FechaVencimiento`)
                || this.form.errors.get(`Detalles.${idx}.RegistroSanitario`)
                || this.form.errors.get(`Detalles.${idx}.Precio`)
                || this.form.errors.get(`Detalles.${idx}.Lote`)
                || this.form.errors.get(`Detalles.${idx}.Total`)
        },
        handleMed(item) {
            // this.searchMed.Search = item.Descripcion;
            // this.searchMed.IdProducto = item.IdProducto;
            this.handleBuscarMedicamento({ item });
            this.clearMed();
        },
        clearMed() {
            this.searchMed.Search = null;
            this.searchMed.IdProducto = null;
        },
    },
}
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
}
</style>

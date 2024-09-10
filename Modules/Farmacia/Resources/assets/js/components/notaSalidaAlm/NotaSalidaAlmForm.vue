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
                        :disabled="disable.IdAlmacenOrigen" v-model="form.IdAlmacenOrigen"
                        :background-color="form.IdAlmacenOrigen ? 'blue lighten-5' : 'error lighten-4'"
                        :items="meta.almacenes" :readonly="readonly" :loading="form.busy"
                        :error-messages="form.errors.get('IdAlmacenOrigen')" @change="changeAlmacen($event)">
                    </v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <v-autocomplete label="Concepto" hide-details="auto" dense outlined v-model="form.IdTipoConcepto"
                        :items="conceptos" :readonly="readonly" :loading="form.busy"
                        :disabled="isNull(form.IdAlmacenOrigen)" :error-messages="form.errors.get('IdTipoConcepto')"
                        @change="changeConcepto()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="4">
                    <v-autocomplete label="Farmacia Destino" hide-details="auto" dense outlined
                        :disabled="isNull(form.IdTipoConcepto)" v-model="form.IdAlmacenDestino"
                        :items="meta['almacenesFiltrados']" :loading="form.busy" :readonly="readonly"
                        :error-messages="form.errors.get('IdAlmacenDestino')">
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
                                v-mask="'################'" v-model="form.DocumentoNumero" :readonly="readonly"
                                :loading="form.busy" :error-messages="form.errors.get('DocumentoNumero')">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="2" class="text-left" v-if="showFarmBtn">
                    <v-btn color="info" dark rounded small @click="$refs.BuscarMedicamento.open()">
                        <v-icon left>mdi-magnify</v-icon>
                        FARMACIA
                    </v-btn>
                    <BuscarMedicamento ref="BuscarMedicamento" @click:select="handleBuscarMedicamento"
                        :closeAfterSelect="false" :tipoPrecioNiNs="form.TipoPrecioNiNs"
                        :idAlmacen="form.IdAlmacenOrigen" />
                </v-col>
                <v-col cols="12">
                    <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                        :readonly="readonly || disable.DetallesCant" :perPage="-1">

                        <template #DocumentoNumero="{ item }">
                            <span style="font-size: 0.7rem;">{{ item.DocumentoNumero }}</span><br>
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
                            <!-- <VSelectMed v-model="item.Nombre" :ref="`prodRef${index}`"
                                :IdFarmacia="form.IdAlmacenOrigen" top :tipoPrecioNiNs="form.TipoPrecioNiNs"
                                :readonly="readonly || !showFarmBtn" @click:item="handleDetail($event, index)"
                                @click:clear="clearDetail(index)" hideStockZero :search="isNull(item.IdProducto)">
                                <template #prepend>
                                    <strong class="primary--text">
                                        ({{ item.Item ?? index + 1 }})
                                    </strong>
                                </template>
        </VSelectMed><br> -->
                            <!-- <v-text-field dense hide-details="auto" class="rm-inputline" readonly
                                :error-messages="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)"
                                v-model="item.Nombre">
                            </v-text-field> -->
                        </template>

                        <template #TipoSalidaBienInsumo="{ item }">
                            <v-select dense hide-details="auto" class="rm-inputline" :background-color="detailsColor"
                                :items="meta['tiposSalida'] || []" v-model="item.IdTipoSalidaBienInsumo"
                                :readonly="disableDetails || readonly"
                                :error-messages="form.errors.get(`Detalles.${item.idx_xyz}.IdTipoSalidaBienInsumo`)">
                            </v-select>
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

                        <template #RegistroSanitario="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.RegistroSanitario"
                                :readonly="disableDetails || readonly">
                            </v-text-field>
                        </template>

                        <template #Cantidad="{ item }">
                            <v-text-field dense v-mask="'############'" hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.Cantidad" @keyup="changeCantidad(item)"
                                :readonly="disable.DetallesCant || readonly">
                            </v-text-field>
                        </template>

                        <template #actions="{ item }">
                            <v-btn icon @click="removeDetail(item.idx_xyz)" x-small :disable="readonly" tabindex="-1">
                                <v-icon color="error">mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </CSlimDataTable>
                </v-col>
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
import { mapActions, mapState } from "vuex";
import BuscarMedicamento from './BuscarMedicamento.vue'
import VSelectMed from "./VSelectMed.vue";
export default {
    components: {
        BuscarMedicamento,
        VSelectMed
    },
    data: () => ({
        title: "FORMULARIO NOTA DE SALIDA ALMACEN",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/almacen/nota/salida",
        IdTipoDocumentoNINGUNO: 22,
        meta: [],
        metaLoaded: false,
        form: new Form({
            MovNumero: null,
            MovTipo: 'S',
            FechaCreacion: null,
            Estado: null,
            IdAlmacenOrigen: null,
            IdAlmacenDestino: null,
            //
            IdTipoConcepto: null,
            DocumentoIdTipo: null,
            Observaciones: null,
            //
            DocumentoNumero: null,
            Detalles: [],
            IdMotivoAnulacion: null,
            // PRODUCTOS
            TipoPrecioNiNs: null,
            DocumentoEsAutomatico: null,
            Total: 0,
        }),
        disable: new Form({
            IdAlmacenOrigen: false,
            IdAlmacenDestino: false,
            IdTipoConcepto: false,
            DocumentoIdTipo: true,
            DocumentoNumero: true,
            Observaciones: false,
            Detalles: false,
            DetallesCant: false,
            DetallesHeaderAdd: false,
        })
    }),
    computed: {
        ...mapState({
            idFarmNSFDefault: state => state.farmacia.maestras.IdFarmNS,
        }),
        respHeaders() {
            let headers = [
                { text: "N° Doc.", value: "DocumentoNumero", sortable: false },
                { text: "Farmacia", value: "AlmacenOrigen", sortable: false },
                { text: "Código", value: "Codigo", sortable: false, "width": "5rem" },
                { text: "Nombre Producto", value: "Nombre", sortable: true },
                { text: "Tipo Salida", value: "TipoSalidaBienInsumo", sortable: false, "width": "10rem" },
                { text: "Lote", value: "Lote", sortable: false, "width": "10rem" },
                { text: "Fecha Vencimiento", value: "FechaVencimiento", sortable: false, "width": "7rem" },
                { text: "Registro Sanitario", value: "RegistroSanitario", sortable: false, "width": "10rem" },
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
            if (!this.form.IdAlmacenOrigen
                || !this.meta['conceptos']
                || !this.meta['almacenes']) return [];
            let almacen = this.meta['almacenes'].find(x => x.value === this.form.IdAlmacenOrigen);
            return this.meta['conceptos'].filter(x => x.TipoMov === 'S'
                && x.TipoAlmacen === almacen.TipoAlmacen
                && x.TipoSuministro === almacen.TipoSuministro
            ).map(x => ({ ...x, disabled: false }));
        },
        concepto() {
            if (!this.form.IdTipoConcepto) return null;
            return this.conceptos.find(x => x.value === this.form.IdTipoConcepto);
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
            return this.isCreate && this.form.IdAlmacenOrigen && this.form.IdTipoConcepto
        }
    },
    // created() {
    //     window.addEventListener('keydown', this.handleKeyDown);
    // },
    // beforeDestroy() {
    //     window.removeEventListener('keydown', this.handleKeyDown);
    // },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        handleKeyDown(event) {
            //press F10
            if (event.keyCode === 121 && this.showFarmBtn) {
                this.addCleanDetail();
                event.preventDefault()
                // event.stopPropagation()
            }
        },
        async addCleanDetail() {
            if (!this.showFarmBtn) return;
            let total = this.form.Detalles.length;
            this.form.Detalles.push({
                nro: total + 1,
                IdProducto: null,
                Codigo: null,
                Nombre: null,
                Precio: 0,
                SaldoFarm: 0,
                StockGeneral: 0,
                Cantidad: null,
                Total: 0,
            });
            this.focusDetail(total);
        },
        async focusDetail(index) {
            await this.$nextTick();
            this.$refs[`prodRef${index}`].focus();
            this.form.Detalles[index].Nombre = null;
        },
        handleDetail(item, idx) {
            Object.assign(this.form.Detalles[idx], item);
            this.$refs[`cantRef${idx}`].focus();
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
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacenOrigen = this.idFarmNSFDefault;
        },
        async openForm(action = 'create', data) {
            this.form.IdAlmacenOrigen = this.idFarmNSFDefault;
            this.action = action;
            this.dialog = true;
            await this.getResources();
            if (data) {
                this.form.fillMatch(data);
                await this.find(data.MovNumero);
            }
        },
        async elijeSiEsEstrategicoDevuelveId(IdTipoSalidaBienInsumo) {
            //sghVentaEstrategico
            if (IdTipoSalidaBienInsumo == 3) {
                let { value } = await Swal.fire({
                    text: "El tipo de salida es: 'IntervSanitarias/Ventas', lo registrará como VENTAS?",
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
            let IdTipoSalidaBienInsumo = await this.elijeSiEsEstrategicoDevuelveId(item.IdTipoSalidaBienInsumo);
            IdTipoSalidaBienInsumo = IdTipoSalidaBienInsumo == 0 ? null : IdTipoSalidaBienInsumo;
            // if (this.form.Detalles.find(x => x.Codigo === item.Codigo)) return;
            this.form.Detalles.push({
                IdTipoSalidaBienInsumo: IdTipoSalidaBienInsumo,
                Nombre: item.Descripcion,
                Codigo: item.Codigo,
                IdProducto: item.IdProducto,
                Precio: item.Precio,
                Cantidad: 0,
                Total: 0,
                Lote: item.Lote,
                FechaVencimiento: item.FechaVencimiento,
                RegistroSanitario: item.RegistroSanitario,
                SaldoFarm: item.Saldo,
                DocumentoNumero: null
            });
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
                let { data } = await this.fetchCommon('CRUDAlmacenNotaSalida');
                this.meta = data;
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
        async getAlmacenesFiltrados(filter) {
            try {
                this.form.busy = true;
                this.meta['almacenesFiltrados'] = [];
                this.form.IdAlmacenDestino = null;
                let params = { service: 'almacenesFiltrar' }
                params.params = { filter: filter };
                let { data } = await this.fetchCommon(params);
                this.meta['almacenesFiltrados'] = data;
                if (data.length === 1) {
                    this.form.IdAlmacenDestino = data[0].value;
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
                this.form.IdAlmacenOrigen = data.IdAlmacenOrigen;
                await this.getAlmacenesByConcept();
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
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
                    Total = parseFloat(Total).toFixed(2);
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
                this.$store.commit("farmacia/maestras/SET_ID_FARM_NS", value);
            }
            this.form.IdAlmacenOrigen = value;
        },
        clearByConcepto() {
            this.form.DocumentoIdTipo = null;
            this.form.Observaciones = null;
            this.form.DocumentoNumero = null;
            this.form.Detalles = [];
        },
        async changeConcepto() {
            this.clearByConcepto();
            if (!this.form.IdTipoConcepto) return;
            if (!this.concepto) return;
            let item = this.concepto;
            this.disable.Detalles = false;
            this.form.DocumentoIdTipo = item.DocumentoId;
            await this.getAlmacenesByConcept();
            /**PRODUCTOS*/
            this.form.TipoPrecioNiNs = item.TipoPrecioParaNiNs;
            this.form.MuestraLoteParaDespachoNS = item.MuestraLoteParaDespachoNS === 'S';
            this.form.DocumentoEsAutomatico = item.DocumentoEsAutomatico === 'S';

            if (this.isCreate && this.form.DocumentoEsAutomatico) {
                this.form.DocumentoNumero = item?.DocumentoUltimoNumero + 1;
            }
        },

        async getAlmacenesByConcept() {
            if (!this.concepto) return;
            if (this.isCentroSalud) {
                await this.getAlmacenesFiltrados(this.concepto.NsFiltroAlmacenDestinoCS);
            } else {
                await this.getAlmacenesFiltrados(this.concepto.NsFiltroAlmacenDestino);
            }
        },

        changeCantidad(item) {
            if (item.Cantidad > item.CantidadMax) {
                item.Cantidad = item.CantidadMax;
            }
            let total = item.Cantidad * item.Precio;
            item.Total = total.toFixed(2);
            this.calcTotal();
        },

        calcTotal() {
            let total = 0;
            this.form.Detalles.forEach(x => {
                total += parseFloat(x.Total);
            });
            this.form.Total = total.toFixed(2);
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
            if (this.form.IdAlmacenDestino == this.form.IdAlmacenOrigen) {
                this.form.errors.set('IdAlmacenDestino', 'Debe ser diferente que la farmacia origen');
                this.form.errors.set('IdAlmacenOrigen', 'Debe ser diferente que la farmacia destino');
                pass = false;
            }
            if (this.action == 'delete' && this.isNull(this.form.IdMotivoAnulacion)) {
                this.form.errors.set('IdMotivoAnulacion', 'El motivo de anulación es requerido');
                pass = false;
            }
            return pass;
        },
        detailError(idx) {
            return this.form.errors.get(`Detalles.${idx}.Cantidad`)
                || this.form.errors.get(`Detalles.${idx}.IdProducto`)
                || this.form.errors.get(`Detalles.${idx}.IdTipoSalidaBienInsumo`)
                || this.form.errors.get(`Detalles.${idx}.Cantidad`)
                || this.form.errors.get(`Detalles.${idx}.FechaVencimiento`)
                || this.form.errors.get(`Detalles.${idx}.Precio`)
                || this.form.errors.get(`Detalles.${idx}.Total`)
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

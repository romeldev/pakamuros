<template>
    <CDataForm dialogWidth="80rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-1" class="pt-2">
                    <v-row dense v-if="form.FechaCreacion">
                        <v-col cols="2">
                            <v-text-field label="Guia Interna Salida" hide-details="auto" dense outlined disabled
                                v-model="form.DocumentoNumero" :loading="form.busy"
                                :error-messages="form.errors.get('DocumentoNumero')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Fecha Registro" type="datetime-local" hide-details="auto" dense
                                outlined readonly v-model="form.FechaCreacion" :loading="form.busy"
                                :error-messages="form.errors.get('FechaCreacion')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="2">
                            <v-text-field label="Estado" hide-details="auto" dense outlined readonly
                                v-model="form.Estado" :loading="form.busy" :error-messages="form.errors.get('Estado')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="5">
                            <v-autocomplete label="Motivo Anulación" hide-details="auto" dense outlined
                                v-model="form.IdMotivoAnulacion" :items="meta['motivosAnulacion'] || []"
                                :loading="form.busy" :error-messages="form.errors.get('IdMotivoAnulacion')">
                            </v-autocomplete>
                        </v-col>
                    </v-row>
                    <v-row dense>
                        <v-col cols="6">
                            <v-autocomplete label="Farmacia" hide-details="auto" dense outlined
                                :background-color="form.IdAlmacen ? 'blue lighten-5' : 'error lighten-4'"
                                v-model="form.IdAlmacen" :items="almacenes" :loading="form.busy"
                                :error-messages="form.errors.get('IdAlmacen')" @change="updateFarmDefault($event)">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="2">
                            <PacienteField clearable returnObject ref="pacienteFieldRef"
                                v-model="form.NroHistoriaClinica" :loading="form.busy" :readonly="readonly"
                                :errorMessages="form.errors.get('NroHistoriaClinica') || form.errors.get('IdPaciente')"
                                @keydown:enter="searchPaciente()" @change="searchPaciente()"
                                @handleItem="handlePaciente" @click:clear="clearPaciente()">
                            </PacienteField>
                        </v-col>
                        <v-col cols="4">
                            <v-text-field label="Paciente" hide-details="auto" dense outlined readonly
                                v-model="form.Paciente" :loading="form.busy"
                                :error-messages="form.errors.get('IdPaciente')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="4">
                            <v-autocomplete label="Prescriptor" hide-details="auto" dense outlined
                                v-model="form.IdPrescriptor" :items="meta['prescriptores']" :loading="form.busy"
                                :error-messages="form.errors.get('IdPrescriptor')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="4">
                            <v-text-field label="Fecha Prescripción" type="datetime-local" hide-details="auto" dense
                                outlined v-model="form.FechaHoraPrescribe" :loading="form.busy"
                                :error-messages="form.errors.get('FechaHoraPrescribe')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="4">
                            <v-autocomplete label="Coordinador" hide-details="auto" dense outlined
                                v-model="form.IdCoordinador" :items="meta['coordinadores']" :loading="form.busy"
                                :error-messages="form.errors.get('IdCoordinador')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="3">
                            <v-autocomplete label="Componente" hide-details="auto" dense outlined
                                @change="changeComponente" v-model="form.IdComponente" :items="meta['componentes']"
                                :loading="form.busy" :error-messages="form.errors.get('IdComponente')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="3">
                            <v-autocomplete label="Sub-Componente" hide-details="auto" dense outlined
                                :disabled="isNull(form.IdComponente)" v-model="form.IdSubComponente"
                                :items="_subComponentes" :loading="form.busy"
                                :error-messages="form.errors.get('IdSubComponente')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field label="Diagnostico" hide-details="auto" dense outlined
                                v-model="form.Diagnostico" :loading="form.busy" :readonly="readonly"
                                @keydown.enter="buscarDiagnostico" :error-messages="form.errors.get('IdDiagnostico')">
                                <template #append>
                                    <v-btn v-if="isNull(form.IdDiagnostico)" icon color="primary"
                                        @click="$refs.BuscarDiagnostico.openForm()" :disabled="readonly">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>
                                    <v-btn v-else icon color="error" @click="clearDiagnostico()" :disabled="readonly">
                                        <v-icon>mdi-close</v-icon>
                                    </v-btn>
                                </template>
                            </v-text-field>
                            <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleBuscarDiagnostico" />
                        </v-col>
                        <v-col cols="12">
                            <v-textarea label="Observaciones" hide-details="auto" dense outlined rows="2"
                                :readonly="readonly" v-model="form.Observaciones" :loading="form.busy"
                                :error-messages="form.errors.get('Observaciones')">
                            </v-textarea>
                        </v-col>
                        <v-col cols="2" class="text-left">
                            <BuscadorServMed :TienePaquetes="true" :IdFarmacia="form.IdAlmacen" :IdPuntoCarga="5"
                                :IdTipoFinanciamiento="1" @click:row="handleBuscar" title="Farmacia" v-if="showFarmBtn"
                                ref="BuscadorServMed" hideStockZero />
                        </v-col>
                        <v-col cols="12">
                            <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                                :readonly="readonly || disabled.Detalles" :perPage="-1">
                                <template #nro="{ index }">
                                    {{ index + 1 }}
                                </template>
                                <template #Nombre="{ item, index }">
                                    <VSelectMed v-model="item.Nombre" :ref="`prodRef${index}`"
                                        :IdFarmacia="form.IdAlmacen" :IdPuntoCarga="5" :IdTipoFinanciamiento="1"
                                        :readonly="readonly || !showFarmBtn" @click:item="handleDetail($event, index)"
                                        @click:clear="clearDetail(index)" hideStockZero
                                        :search="isNull(item.IdProducto)" />
                                    <!-- <span>{{ item.Nombre }}</span> -->
                                    <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)" />
                                </template>
                                <template #FechaVencimiento="{ item }">
                                    <v-text-field dense hide-details="auto" class="rm-inputline"
                                        :background-color="detailsColor" v-model="item.FechaVencimiento"
                                        :readonly="readonly" type="date">
                                    </v-text-field>
                                </template>
                                <template #Cantidad="{ item, index }">
                                    <v-text-field dense v-mask="'############'" :ref="`cantRef${index}`"
                                        hide-details="auto" class="rm-inputline" append-icon=""
                                        background-color="blue lighten-5" v-model="item.Cantidad"
                                        @keydown.enter="addCleanDetail()" @keyup="changeCantidad(item)"
                                        :readonly="readonly || disabled.Detalles">
                                    </v-text-field>
                                </template>
                                <template #actions="{ item }">
                                    <v-btn icon @click="removeDetail(item.idx_xyz)" small :disabled="readonly">
                                        <v-icon color="error">mdi-minus-circle-outline</v-icon>
                                    </v-btn>
                                </template>
                            </CSlimDataTable>
                            <small v-if="showFarmBtn" class="primary--text">(F10)AGREGAR</small>
                        </v-col>
                    </v-row>
                </v-tab-item>
            </v-tabs-items>
        </template>
    </CDataForm>
</template>

<script>
import BuscadorServMed from "./BuscadorServMed.vue";
import BuscarDiagnostico from "../BuscarDiagnostico.vue";
import { mapActions, mapState } from "vuex";
import moment from "moment";
import VSelectMed from "./VSelectMed.vue";
export default {
    components: { BuscadorServMed, BuscarDiagnostico, VSelectMed },
    data: () => ({
        tab: 'tab-1',
        title: "FORMULARIO INTERVENCIÓN SANITARIA",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/intervencion-sanitaria",
        srv_id: null,
        meta: [],
        form: new Form({
            DocumentoNumero: null,
            DocumentoIdTipo: null,
            FechaCreacion: null,
            Estado: null,
            IdAlmacen: null,
            /*FORM*/
            MovNumero: null,
            MovTipo: 'S',
            IdTipoConcepto: 16,
            DocumentoIdTipo: 23,
            IdCoordinador: null,
            IdPrescriptor: null,
            IdDiagnostico: null,
            Diagnostico: null,
            NroHistoriaClinica: null,
            IdPaciente: null,
            Paciente: null,
            IdComponente: null,
            IdSubComponente: null,
            FechaHoraPrescribe: moment().format("YYYY-MM-DDTHH:mm"),
            Observaciones: null,
            IdMotivoAnulacion: null,
            /*DETALLES*/
            Detalles: [],
        }),
    }),
    computed: {
        ...mapState({
            config: state => state.farmacia.maestras.meta.config || [],
            idFarmIntevSanDefault: state => state.farmacia.maestras.IdFarmIntervSan,
            almacenesCmp: state => state.farmacia.maestras.meta.almacenes || [],
        }),
        almacenes() {
            if (this.isNull(this.meta['almacenes'])) return [];
            return this.meta['almacenes'];
        },
        readonly() {
            return this.action !== 'create';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        showFarmBtn() {
            return !this.readonly && this.isNotNull(this.form.IdAlmacen);
        },
        _subComponentes() {
            if (this.isNull(this.meta['subComponentes'])) return [];
            return this.meta['subComponentes'].filter(x => x.idComponente == this.form.IdComponente);
        },
        disabled() {
            return {
                Detalles: !this.isCreate || this.isNotNull(this.form.IdReceta),
            }
        },
        detailsColor() {
            return this.disabled.Detalles ? 'grey lighten-3' : 'white';
        },
        respHeaders() {
            let items = [
                { text: "Nro", value: "nro", sortable: false, "width": "3rem" },
                { text: "Codigo", value: "Codigo", sortable: false, "width": "5rem" },
                { text: "NombreProducto", value: "Nombre", sortable: false },
                { text: "Lote", value: "Lote", sortable: false, "width": "5rem" },
                { text: "F.Venc", value: "FechaVencimiento", sortable: false, "width": "5rem" },
                // { text: "TipoSalida", value: "TipoSalida", sortable: false, "width": "5rem" },
                { text: "Saldo", value: "SaldoFarm", sortable: false, "width": "5rem" },
                { text: "Cant.", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "PrecioVenta", value: "Precio", sortable: false, "width": "5rem" },
                { text: "Total", value: "Total", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "3rem" }
            ];
            if (this.isCreate) {
                return items.filter(x => !['Lote', 'FechaVencimiento', 'TipoSalida'].includes(x.value));
            }
            return items;
        }
    },
    mounted() {
        this.getResources();
    },
    created() {
        window.addEventListener('keydown', this.handleKeyDown);
    },
    beforeDestroy() {
        window.removeEventListener('keydown', this.handleKeyDown);
    },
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
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacen = this.idFarmIntevSanDefault;
        },
        updateFarmDefault(value) {
            this.clearForm();
            if (value) {
                this.$store.commit("farmacia/maestras/SET_ID_FARM_INTERV_SAN", value);
            }
            this.form.IdAlmacen = value;
        },
        openForm(action = 'create', data) {
            this.form.IdAlmacen = this.idFarmIntevSanDefault;
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                this.find(data.MovNumero);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        async find(movNumero) {
            this.form.busy = true;
            let { data } = await this.form.get(`${this.apiUrl}/${movNumero}`);
            this.form.busy = false;
            this.form.fillMatch(data);
        },
        async submit() {
            try {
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
            let { data } = await this.fetchCommon('CRUDRegistroSanitario');
            this.meta = data;
        },
        handleBuscar({ item, isPack }) {
            if (isPack) {
                this.handleSelectPack(item);
            } else {
                if (this.form.Detalles.some(x => x.IdProducto == item.IdProducto)) return;
                this.form.Detalles.push({
                    Cantidad: 0,
                    Total: 0,
                    ...item,
                });
            }
        },
        handleSelectPack(item) {
            this.form.IdPaquete = item.IdFactPaquete;
            item.Detalles.forEach(x => {
                if (this.form.Detalles.some(y => y.IdProducto == x.IdProducto)) return;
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
        },
        handlePaciente(item) {
            this.form.IdPaciente = item.IdPaciente;
            this.form.NroHistoriaClinica = item.NroHistoriaClinica;
            this.form.Paciente = item.ApellidosNombres;
        },
        changeCantidad(item) {
            item.Total = (item.Cantidad * item.Precio).toFixed(2);
        },

        clearPaciente() {
            this.form.NroHistoriaClinica = null;
            this.form.IdPaciente = null;
            this.form.Paciente = null;
        },
        async searchPaciente() {
            if (this.isNull(this.form.NroHistoriaClinica) || this.$refs.pacienteFieldRef.searched) return;
            this.clearPaciente();
            await this.$refs.pacienteFieldRef.search()
        },
        removeDetail(index) {
            let rm = this.form.Detalles.splice(index, 1);
            this.form.errors.clear(`Detalles.${rm[0].idx_xyz}.Cantidad`);
            this.$emit("removed", rm[0]);
        },
        async buscarDiagnostico() {
            this.$refs.BuscarDiagnostico.form.Codigo = this.form.Diagnostico;
            await this.$refs.BuscarDiagnostico.getData();
        },
        handleBuscarDiagnostico(item) {
            this.form.IdDiagnostico = item.IdDiagnostico;
            this.form.Diagnostico = `(${item.CodigoCIE10}) ${item.Descripcion}`;
            this.$toast2('success', item.Descripcion + ' agregado correctamente');
        },
        clearDiagnostico() {
            this.form.IdDiagnostico = null;
            this.form.Diagnostico = null;
        },
        changeComponente() {
            this.form.IdSubComponente = null;
            if (this._subComponentes.length === 1) {
                this.form.IdSubComponente = this._subComponentes[0].value;
                this.changeSubComponente();
            }
        },
        changeSubComponente() {
            this.form.IdDiagnostico = null;
            if (this.form.IdSubComponente) {
                let item = this._subComponentes.find(x => x.value == this.form.IdSubComponente);
                console.log(item)
                if (item.diagnosticoId) {
                    this.form.IdDiagnostico = item.diagnosticoId;
                    this.form.Diagnostico = item.diagnosticoText;
                }
            }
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

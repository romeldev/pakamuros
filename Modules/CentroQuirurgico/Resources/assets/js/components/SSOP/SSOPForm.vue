<template>
    <CResourceForm :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="form.busy" :saving="form.busy"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:titleappend>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12" md="9">
                    <v-row dense>
                        <v-col cols="12">
                            <DatosGenerales :readonly="readonly" :form="form" :action="action"
                                @fetchHistorico="$refs.historialSSOP.fetchHistorico($event.IdAtencion)"
                                ref="datosGenerales" />
                        </v-col>
                        <v-col cols="12">
                            <v-tabs v-model="tab" centered dense>
                                <v-tabs-slider></v-tabs-slider>
                                <v-tab href="#tab-1">
                                    <v-icon v-if="form.errors.has('Diagnosticos') || form.errors.has('Intervenciones')"
                                        left color="error">
                                        mdi-alert</v-icon>
                                    DIAGNOSTICOS/INTERVENCIÓN
                                </v-tab>
                                <v-tab href="#tab-2">
                                    <v-icon v-if="form.errors.has('Comorbilidades')" left
                                        color="error">mdi-alert</v-icon>
                                    COMORBILIDADES/COMPLICACIONES
                                </v-tab>
                            </v-tabs>
                            <v-tabs-items v-model="tab">
                                <!-- <v-tab-item value="tab-1">
                                    <Diagnosticos :form="form" formKey="Diagnosticos" :readonly="readonly" />
                                    <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                        v-html="form.errors.get('Diagnosticos')"></div>
                                    <Intervenciones :form="form" formKey="Intervenciones" :readonly="readonly" />
                                    <div class="red--text text-caption ml-3" v-if="form.errors.has('Intervenciones')"
                                        v-html="form.errors.get('Intervenciones')"></div>
                                    <TratamientosAlt :form="form" formKey="TratamientosAlt" :readonly="readonly" />
                                    <div class="red--text text-caption ml-3" v-if="form.errors.has('TratamientosAlt')"
                                        v-html="form.errors.get('TratamientosAlt')"></div>
                                    <DiagnosticoIntervencion :readonly="readonly" :form="form" :meta="meta" /> 
                          
                                </v-tab-item> -->
                                <v-tab-item value="tab-1">
                                    <div class="mb-6">
                                        <Diagnosticos :form="form" formKey="Diagnosticos" :readonly="readonly" />
                                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                            v-html="form.errors.get('Diagnosticos')"></div>
                                    </div>
                                    <div class="mb-6">
                                        <Intervenciones :form="form" formKey="Intervenciones" :readonly="readonly" />
                                        <div class="red--text text-caption ml-3"
                                            v-if="form.errors.has('Intervenciones')"
                                            v-html="form.errors.get('Intervenciones')"></div>
                                    </div>
                                    <div class="mb-6">
                                        <TratamientosAlt :form="form" formKey="TratamientosAlt" :readonly="readonly" />
                                        <div class="red--text text-caption ml-3"
                                            v-if="form.errors.has('TratamientosAlt')"
                                            v-html="form.errors.get('TratamientosAlt')"></div>
                                    </div>
                                </v-tab-item>
                                <v-tab-item value="tab-2">
                                    <ComorbilidadComplicacion :readonly="readonly" :form="form" :meta="meta" />
                                </v-tab-item>
                            </v-tabs-items>
                        </v-col>
                        <v-col sm="4">
                            <v-autocomplete dense outlined hide-details="auto" label="Cirujano"
                                v-model="form.EspecialistaId" :items="meta.usuarios"
                                :error-messages="form.errors.get('EspecialistaId')">
                            </v-autocomplete>
                        </v-col>
                        <v-col sm="8">
                            <v-autocomplete dense outlined hide-details="auto" label="Asistentes"
                                v-model="form.AsistentesIds" :items="meta.usuarios"
                                :error-messages="form.errors.get('AsistentesIds')" multiple>
                                <template v-slot:selection="{ item, index }">
                                    <span v-if="index === 0">
                                        {{ item.text }}
                                    </span>
                                    <span v-if="index === 1" class="ml-2 grey--text text-caption">
                                        (+{{ form.AsistentesIds.length - 1 }} otros)
                                    </span>
                                </template>
                            </v-autocomplete>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" type="number" label="Tiempo Oper. (Hrs)"
                                :error-messages="form.errors.get('TiempoOperatorio')"
                                v-model="form.TiempoOperatorio"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined label="Hemoglobina" v-model="form.Hemoglobina.Resultado"
                                :hint="form.Hemoglobina.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Hemoglobina')" :loading="form.busy"
                                :error-messages="form.errors.get('Hemoglobina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined label="Grupo sanguíneo" v-model="form.GrupoSanguineo.Resultado"
                                :hint="form.GrupoSanguineo.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('GrupoSanguineo')" :loading="form.busy"
                                :error-messages="form.errors.get('GrupoSanguineo')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined label="Factor RH" v-model="form.FactorRH.Resultado"
                                :hint="form.FactorRH.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('FactorRH')" :loading="form.busy"
                                :error-messages="form.errors.get('FactorRH')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined hide-details="auto" label="Observaciones" rows="4"
                                v-model="form.Observacion" :error-messages="form.errors.get('Observacion')">
                            </v-textarea>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="3">
                    <HistorialSSOP ref="historialSSOP" />
                </v-col>
            </v-row>
            <ConsecuenciaNotratamForm ref="consecuenciaForm" @event:success="fetchMeta()">
            </ConsecuenciaNotratamForm>
        </template>
        <template #actionsprependspacer>
            <v-btn color="primary" @click="printConsentimiento('consentimiento')" :disabled="!form.id">
                <v-icon>mdi-printer</v-icon>
                <span>CONSENTIMIENTO</span>
            </v-btn>
            <v-btn color="primary" @click="print()" :disabled="!form.id">
                <v-icon>mdi-printer</v-icon>
                <span>SOLICITUD</span>
            </v-btn>
        </template>
    </CResourceForm>
</template>
<script>
import { mapState, mapActions } from "vuex";
import ConsecuenciaNotratamForm from "./ConsecuenciaNotratamForm.vue";
import HistorialSSOP from "./components/HistorialSSOP.vue";
import DatosGenerales from "./components/DatosGenerales.vue";
import DiagnosticoIntervencion from "./components/DiagnosticoIntervencion.vue";
import ComorbilidadComplicacion from "./components/ComorbilidadComplicacion.vue";
import Diagnosticos from './components/Diagnosticos.vue'
import Intervenciones from './components/Intervenciones.vue'
import TratamientosAlt from './components/TratamientosAltertanativos.vue'


export default {
    components: {
        ConsecuenciaNotratamForm,
        HistorialSSOP,
        DatosGenerales,
        DiagnosticoIntervencion,
        ComorbilidadComplicacion,
        Diagnosticos,
        Intervenciones,
        TratamientosAlt

    },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SOLICITUD SALA OPERACIÓN",
        dialog: false,
        dialogWidth: "80rem",
        apiResource: "cqx/sop/solicitud",
        metaService: "getMetaCRUDSolicitudSalaOpe", //si es null no hace request
        meta: [],
        selectedDiag: [],
        action: "create",
        tab: "tab-1",
        loadingPacDetalle: false,
        complic_selected: null,
        form: new Form({
            id: null,
            UsuarioId: null,
            idFuenteFinanciamiento: null,
            EspecialistaId: null,
            PacienteId: null,
            ServicioId: null,
            AtencionId: null,
            SolicitudHospId: null,
            TipoEdadId: null,
            Edad: null,
            IdSiaSis: null,
            EsEmergencia: null,
            TiempoOperatorio: null,
            FechaEstimadaQx: Moment().format("YYYY-MM-DD"),
            Hemoglobina: {},
            GrupoSanguineo: {},
            FactorRH: {},
            Observacion: null,
            ConsecuenciasNoTrat: "Progresión de la enfermedad",
            EstadoId: null,
            //ADITIONALS
            IdCuenta: null,
            IdTipoFinanciamiento: null,
            SIS: null,
            //     idFuenteFinanciamiento: null,
            NroHistoriaClinica: null,
            ApellidosNombres: null,
            TipoDocIdentidad: null,
            NroDocumento: null,
            EdadText: null,
            AsistentesIds: [],
            Diagnosticos: [],
            Procedimientos: [],
            TratamientosAlt: [],
            Comorbilidades: [],
            Intervenciones: [],
            TratamientosAlternativos: [],
            ConsecuenciasIds: [1],
            ComplicacionesIds: [],
            TratamientosAlt: [],
            FuenteFinanciamiento: null,
            idFuenteFinanciamiento: null,
            Sexo: null,
        }),
        // paciente: new Form({
        //     IdPaciente: null,
        //     ApellidosNombres: null,
        //     tipoDocIdentidad: null,
        //     NroDocumento: null,
        //     DireccionDomicilio: null,
        //     NroHistoriaClinica: null,
        //     Edad: null,
        //     TipoEdad: null,
        //     seguroSis: {}
        // }),
        headerDiagnosticos: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
        headerIntervenciones: [
            { text: "Codigo", value: "Codigo", sortable: false, width: "4rem" },
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Tipo", value: "tipo", sortable: false, width: "4rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
    }),
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            atencion: state => state.cqx.atencion.data,
        }),
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
        readonly_edit() {
            return this.form.id !== null;
        },
        serv_dest() {
            if (this.servicios) {
                return this.servicios.filter(x => [2, 3, 4].includes(x.IdTipoServicio));
            }
            return [];
        },
    },
    watch: {
        "form.EsEmergencia": {
            deep: true,
            handler(val) {
                if (val) {
                    this.form.FechaEstimadaQx = Moment().format("YYYY-MM-DD");
                }
            }
        }
    },
    created() {
        this.fetchMeta();
    },

    methods: {
        ...mapActions({
            fetchCQXCommon: "cqx/config/FETCH_TO_COMMON",
            fetchCommon: "FETCH_TO_COMMON",
        }),
        async openForm({ action = 'create', item, hosp }) {
            this.form.clear();
            this.form.reset();
            this.action = action;
            this.dialog = true;

            // console.log('item',item)
            if (item && Object.keys(item).length > 0) {
                //  console.log('hola1')

                this.$nextTick(() => {
                    this.find(item.id);
                    this.$refs.historialSSOP.fetchHistorico(item.atencion_id)
                });
            }

            if (hosp) {
                // console.log(hosp);
                this.$nextTick(() => {
                    this.fetchAtencionData(hosp.AtencionId);
                    this.form.innerAssignForm(hosp);
                    this.$refs.historialSSOP.fetchHistorico(hosp.AtencionId)
                });
            }
        },
        closeForm() {
            this.dialog = false;
            this.tab = "tab-1";
            this.cleanForm();
        },
        cleanForm() {
            this.cleared();
            // this.$refs.datosGenerales.$refs.nroCuentaRef.limpiarInput();
            this.$refs.historialSSOP.clean();
            this.selectedDiag = [];
            this.tab = "tab-1";
        },
        printConsentimiento(type) {
            window.open(`/${this.apiResource}/print/${this.form.id}?tipo=${type}`, "_blank");
        },
        print(item, type) {
            window.open(`/reporte/solicitud-sop/${this.form.id}`, '_blank')
        },
        async fetchMeta() {
            if (!this.metaService) return;
            const { data } = await this.fetchCQXCommon(this.metaService);
            this.meta = data;
        },
        async fetchAtencionData(atencion_id) {
            let params = {};
            params.service = "getAtencionesSSOP";
            params.params = { IdCuentaAtencion: atencion_id };
            const { data } = await this.$fetchCommon('/cqx/common', params);
            if (data.data.length == 0) {
                this.$toast2("error", "No se encontraron datos de la atención");
                return;
            }
            this.$refs.datosGenerales.handleCuenta(data.data[0]);
        },
        async find(id) {
            try {
                this.form.busy = true;
                let { data } = await axios.get(`/${this.apiResource}/${id}`);
                this.form.innerAssignForm(data);
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async submit(data) {
            try {
                let action = this.action;
                // let msg_confirm = '¿Realmente desea crear el registro?';

                // if (action === "delete" && !confirm(msg_confirm)) return;

                const { data } = await this.form.req(`/${this.apiResource}`, action);

                if (action === "create") {
                    Toastr.success("registro creado!");
                    this.action = "edit";
                    this.form.id = data.id;
                }
                if (action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (action === "delete") {
                    // Toastr.success("registro eliminado!");
                    this.$toast('info', this.isUpdate ? 'Registro eliminado exitosamente' : 'Registro eliminado exitosamente');
                    this.closeForm();
                }

                this.$emit("submited", data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        cleared() {
            this.form.clear();
            this.form.reset();
        },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}

.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>

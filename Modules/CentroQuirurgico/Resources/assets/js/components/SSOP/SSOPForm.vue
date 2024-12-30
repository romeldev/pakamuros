<template>
    <CResourceForm :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="form.busy" :saving="form.busy"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit" fullscreen>
        <template v-slot:titleappend>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12" md="9">
                    <v-row dense>
                        <v-col cols="12">
                            <DatosGenerales :readonly="readonly" :form="form"
                                @fetchHistorico="$refs.historialSSOP.fetchHistorico($event.atencion.IdAtencion)"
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
                                <v-tab-item value="tab-1">
                                    <DiagnosticoIntervencion :readonly="readonly" :form="form" :paciente="paciente"
                                        :meta="meta">
                                    </DiagnosticoIntervencion>
                                </v-tab-item>
                                <v-tab-item value="tab-2">
                                    <ComorbilidadComplicacion :readonly="readonly" :form="form" :paciente="paciente"
                                        :meta="meta">
                                    </ComorbilidadComplicacion>
                                </v-tab-item>
                            </v-tabs-items>
                        </v-col>
                        <v-col sm="4">
                            <v-autocomplete dense outlined hide-details="auto" label="CIRUJANO"
                                v-model="form.EspecialistaId" :items="meta.usuarios"
                                :error-messages="form.errors.get('EspecialistaId')"></v-autocomplete>
                        </v-col>
                        <v-col sm="8">
                            <v-autocomplete dense outlined hide-details="auto" label="ASISTENTES"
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
                            <v-text-field dense outlined hide-details="auto" type="number" label="TIEMPO OPER. (Hrs)"
                                :error-messages="form.errors.get('TiempoOperatorio')"
                                v-model="form.TiempoOperatorio"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="HEMOGLOBINA"
                                v-model="form.Hemoglobina" :error-messages="form.errors.get('Hemoglobina')"
                                :loading="form.busy"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="GRUPO SANGUINEO"
                                v-model="form.GrupoSanguineo" :error-messages="form.errors.get('GrupoSanguineo')"
                                :loading="form.busy"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="FACTOR RH" v-model="form.FactorRH"
                                :error-messages="form.errors.get('FactorRH')" :loading="form.busy"></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined hide-details="auto" label="OBSERVACIONES" rows="4"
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
            <v-btn color="primary" @click="print('consentimiento')" :disabled="!form.id">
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
export default {
    components: {
        ConsecuenciaNotratamForm,
        HistorialSSOP,
        DatosGenerales,
        DiagnosticoIntervencion,
        ComorbilidadComplicacion,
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
            AtencionId: null,
            IdCuenta: null,
            IdTipoFinanciamiento: null,
            ServicioId: null,
            EsEmergencia: null,
            EspecialistaId: null,
            SolicitudHospId: null,
            SIS: null,
            IdSiaSis: null,
            UsuarioId: null,
            NroHistoriaClinica: null,
            PacienteId: null,
            ApellidosNombres: null,
            TipoDocIdentidad: null,
            NroDocumento: null,
            TipoEdadId: null,
            Edad: null,
            EdadText: null,
            TiempoOperatorio: null,
            FechaEstimadaQx: Moment().format("YYYY-MM-DD"),
            Hemoglobina: null,
            GrupoSanguineo: null,
            FactorRH: null,
            Observacion: null,
            ConsecuenciasNoTrat: "Progresión de la enfermedad",
            EstadoId: null,
            AsistentesIds: [],
            Diagnosticos: [],
            Comorbilidades: [],
            Intervenciones: [],
            ConsecuenciasIds: [1],
            ComplicacionesIds: [],
            TratamientosAlt: [],
        }),
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
            tipoDocIdentidad: null,
            NroDocumento: null,
            DireccionDomicilio: null,
            NroHistoriaClinica: null,
            Edad: null,
            TipoEdad: null,
            seguroSis: {}
        }),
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
        "form.es_emergencia": {
            deep: true,
            handler(val) {
                if (val) {
                    this.form.fecha_estimada_qx = Moment().format("YYYY-MM-DD");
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
        closeForm() {
            this.dialog = false;
            this.tab = "tab-1";
            this.cleanForm();
        },
        cleanForm() {
            this.cleared();
            this.$refs.datosGenerales.$refs.nroCuentaRef.limpiarInput();
            this.$refs.historialSSOP.clean();
            this.selectedDiag = [];
            this.tab = "tab-1";
        },
        print(type) {
            window.open(`/${this.apiResource}/print/${this.form.id}?tipo=${type}`, "_blank");
        },
        async openForm({ action = 'create', item, hosp }) {
            this.form.clear();
            this.form.reset();
            this.action = action;
            this.dialog = true;
            if (item) {
                this.$nextTick(() => {
                    this.fetchSolicitud(item.id);
                    this.$refs.historialSSOP.fetchHistorico(item.atencion_id)
                });
            }
            if (hosp) {
                this.$nextTick(() => {
                    this.form.innerAssignForm(hosp);
                    this.fetchAtencionData(hosp.atencion_id);
                    this.fetchPacienteDatosAdicionales(hosp.paciente_id);
                    this.$refs.historialSSOP.fetchHistorico(hosp.atencion_id)
                });
            }
        },
        async fetchMeta() {
            if (!this.metaService) return;
            const { data } = await this.fetchCQXCommon(this.metaService);
            this.meta = data;
        },
        async fetchPacienteDatosAdicionales(paciente_id) {
            let params = {
                service: "getPacienteDatosAdicionales",
                params: { paciente_id: paciente_id }
            }
            this.loadingPacDetalle = true;
            try {
                const { data } = await this.fetchCQXCommon(params);
                this.form.grupo_sanguineo = data.GrupoSanguineo;
                this.form.factor_rh = data.FactorRH;
                this.form.hemoglobina = data.Hemoglobina;

            } finally {
                this.loadingPacDetalle = false;
            }
        },
        async fetchAtencionData(atencion_id) {
            let params = {
                service: "getAtencionesFullData",
                params: { atencion_id: atencion_id }
            }
            const { data } = await this.fetchCommon(params);
            this.$refs.datosGenerales.handleAtencion(data);
        },
        async fetchSolicitud(id) {
            try {
                axios.get(`/${this.apiResource}/${id}`).then(({ data }) => {
                    this.form.innerAssignForm(data);
                    this.fetchAtencionData(data.atencion_id);
                });
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            }
        },
        async submit(data) {
            try {
                let action = this.action;
                let msg_confirm = '¿Realmente desea crear el registro?';

                if (action === "delete" && !confirm(msg_confirm)) return;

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
                    Toastr.success("registro eliminado!");
                    this.closeForm();
                }

                this.$emit("submited", data);
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            }
        },
        cleared() {
            this.form.clear();
            this.form.reset();
            this.paciente.clear();
            this.paciente.reset();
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

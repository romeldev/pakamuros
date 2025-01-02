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
                            <DatosGenerales :readonly="readonly" :form="form" :paciente="paciente"
                                @fetchHistorico="$refs.historialSSOP.fetchHistorico($event.atencion.IdAtencion)"
                                ref="datosGenerales" />
                        </v-col>
                        <v-col cols="12">
                            <v-tabs v-model="tab" centered dense>
                                <v-tabs-slider></v-tabs-slider>
                                <v-tab href="#tab-1">
                                    <v-icon v-if="form.errors.has('diagnosticos') || form.errors.has('intervenciones')"
                                        left color="error">
                                        mdi-alert</v-icon>
                                    DIAGNOSTICOS/INTERVENCIÓN
                                </v-tab>
                                <v-tab href="#tab-2">
                                    <v-icon v-if="form.errors.has('comorbilidades')" left
                                        color="error">mdi-alert</v-icon>
                                    COMORBILIDADES/COMPLICACIONES
                                </v-tab>
                            </v-tabs>
                            <v-tabs-items v-model="tab">
                                <v-tab-item value="tab-1">
                                    <DiagnosticoIntervencion :readonly="readonly" :form="form" :paciente="paciente" :meta="meta">
                                    </DiagnosticoIntervencion>
                                </v-tab-item>
                                <v-tab-item value="tab-2">
                                    <v-col cols="6">
                                        <BuscadorDiagnostico @selected="handleComorbilidad"
                                            placeholder="Buscar comorbilidad">
                                        </BuscadorDiagnostico>
                                    </v-col>
                                    <v-col cols="12">
                                        <CSlimDataTable :respHeaders.sync="headerDiagnosticos"
                                            :items="form.comorbilidades" itemKey="CodigoCIE10"
                                            :selected.sync="selectedDiag" @removed="rmDiagnostico">
                                        </CSlimDataTable>
                                        <v-alert v-if="form.errors.has('comorbilidades')" dense type="error" outlined>
                                            {{ form.errors.get('comorbilidades') }}
                                        </v-alert>
                                    </v-col>
                                    <v-col cols="12">
                                        <table width="100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="2">
                                                        <CCrudAutocomplete dense clearable label="COMPLICACIONES"
                                                            v-model="form.complicaciones_ids" outlined
                                                            :items="meta['complicaciones']"
                                                            @click:crud="$refs.complicacionForm.openForm()" multiple
                                                            rows="4"
                                                            :errorMessages="form.errors.get('complicaciones_ids')"
                                                            hiddeSelected>
                                                        </CCrudAutocomplete>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(id, index) in form.complicaciones_ids" :key="id">
                                                    <td width="95%">
                                                        <v-autocomplete hide-details dense
                                                            :items="meta['complicaciones']" :value="id" readonly
                                                            append-icon="" class="rm-inputline mx-2"></v-autocomplete>
                                                    </td>
                                                    <td>
                                                        <v-btn icon @click="rmComplicacion(index)">
                                                            <v-icon color="red">mdi-close</v-icon>
                                                        </v-btn>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </v-col>
                                    <v-col cols="12">
                                        <table width="100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="2">
                                                        <CCrudAutocomplete dense clearable
                                                            label="CONSECUENCIAS DE NO TRATAMIENTO"
                                                            v-model="form.consecuencias_ids" outlined
                                                            :items="meta['consecuencias']" hiddeSelected
                                                            @click:crud="$refs.consecuenciaForm.openForm()" multiple
                                                            rows="4"
                                                            :errorMessages="form.errors.get('consecuencias_ids')">
                                                        </CCrudAutocomplete>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(id, index) in form.consecuencias_ids" :key="id">
                                                    <td width="95%">
                                                        <v-autocomplete hide-details dense
                                                            :items="meta['consecuencias']" :value="id" readonly
                                                            append-icon="" class="rm-inputline mx-2"></v-autocomplete>
                                                    </td>
                                                    <td>
                                                        <v-btn icon @click="rmConsecuencia(index)">
                                                            <v-icon color="red">mdi-close</v-icon>
                                                        </v-btn>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </v-col>
                                </v-tab-item>
                            </v-tabs-items>
                        </v-col>
                        <v-col sm="4">
                            <v-autocomplete dense outlined hide-details="auto" label="CIRUJANO"
                                v-model="form.especialista_id" :items="meta.usuarios"
                                :error-messages="form.errors.get('especialista_id')"></v-autocomplete>
                        </v-col>
                        <v-col sm="8">
                            <v-autocomplete dense outlined hide-details="auto" label="ASISTENTES"
                                v-model="form.asistentes_ids" :items="meta.usuarios"
                                :error-messages="form.errors.get('asistentes_ids')" multiple>
                                <template v-slot:selection="{ item, index }">
                                    <span v-if="index === 0">
                                        {{ item.text }}
                                    </span>
                                    <span v-if="index === 1" class="ml-2 grey--text text-caption">
                                        (+{{ form.asistentes_ids.length - 1 }} otros)
                                    </span>
                                </template>
                            </v-autocomplete>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" type="number" label="TIEMPO OPER. (Hrs)"
                                :error-messages="form.errors.get('tiempo_operatorio')"
                                v-model="form.tiempo_operatorio"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="HEMOGLOBINA"
                                v-model="form.hemoglobina" :error-messages="form.errors.get('hemoglobina')"
                                :loading="loadingPacDetalle"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="GRUPO SANGUINEO"
                                v-model="form.grupo_sanguineo" :error-messages="form.errors.get('grupo_sanguineo')"
                                :loading="loadingPacDetalle"></v-text-field>
                        </v-col>
                        <v-col sm="3">
                            <v-text-field dense outlined hide-details="auto" label="FACTOR RH" v-model="form.factor_rh"
                                :error-messages="form.errors.get('factor_rh')"
                                :loading="loadingPacDetalle"></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined hide-details="auto" label="OBSERVACIONES" rows="4"
                                v-model="form.observacion"
                                :error-messages="form.errors.get('observacion')"></v-textarea>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="3">
                    <HistorialSSOP ref="historialSSOP" />
                </v-col>
            </v-row>
            <ComplicacionForm ref="complicacionForm" @event:success="fetchMeta()"></ComplicacionForm>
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
import ComplicacionForm from './ComplicacionForm.vue';
import ConsecuenciaNotratamForm from "./ConsecuenciaNotratamForm.vue";
import HistorialSSOP from "./components/HistorialSSOP.vue";

import DatosGenerales from "./components/DatosGenerales.vue";
import DiagnosticoIntervencion from "./components/DiagnosticoIntervencion.vue";
export default {
    components: {
        ComplicacionForm,
        ConsecuenciaNotratamForm,
        HistorialSSOP,
        DatosGenerales,
        DiagnosticoIntervencion,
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
            IdDiagnostico: null,

            id: null,
            usuario_id: null,
            atencion_id: null,
            paciente_id: null,
            especialista_id: null,
            asistentes_ids: [],
            servicio_id: null,
            tipo_edad_id: null,
            edad: null,
            solicitud_hosp_id: null,
            IdSiaSis: null,
            es_emergencia: null,
            tiempo_operatorio: null,
            fecha_estimada_qx: Moment().format("YYYY-MM-DD"),
            hemoglobina: null,
            grupo_sanguineo: null,
            factor_rh: null,
            IdTipoFinanciamiento: null,

            diagnosticos: [],
            comorbilidades: [],
            intervenciones: [],
            consecuencias_ids: [1],
            complicaciones_ids: [],
            tratamientos_alt: [],
            observacion: null,
            consecuencias_no_trat: "Progresión de la enfermedad",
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
            this.cleanForm();
        },
        cleanForm() {
            this.cleared();
            this.$refs.nroCuentaRef.limpiarInput();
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
        handleDiagnostico({ item }) {
            //prevent duplicate
            if (this.form.diagnosticos.find((x) => x.CodigoCIE10 == item.Codigo))
                return;
            let temp = {
                IdDiagnostico: item.IdDiagnostico,
                CodigoCIE10: item.Codigo,
                Descripcion: item.Descripcion,
            };
            this.form.diagnosticos.push(temp);
        },
        handleComorbilidad({ item }) {
            //prevent duplicate
            if (this.form.comorbilidades.find((x) => x.CodigoCIE10 == item.Codigo))
                return;
            let temp = {
                IdDiagnostico: item.IdDiagnostico,
                CodigoCIE10: item.Codigo,
                Descripcion: item.Descripcion,
            };
            this.form.comorbilidades.push(temp);
        },
        handleProducto({ item }) {
            //prevent duplicate
            if (this.form.intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            let temp = {
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                CodigoCIE10: CodigoCIE10,
                Descripcion: item.Nombre,
            };
            this.form.intervenciones.push(temp);
        },
        handleTratamientoAlt({ item }) {
            //prevent duplicate
            if (this.form.intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            let temp = {
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                CodigoCIE10: CodigoCIE10,
                Descripcion: item.Nombre,
            };
            this.form.tratamientos_alt.push(temp);
        },
        rmDiagnostico(item) {
            //remove intervenciones with CodigoCIE10
            this.form.intervenciones = this.form.intervenciones.filter(
                (x) => x.CodigoCIE10 != item.CodigoCIE10
            );
        },
        rmComplicacion(index) {
            this.form.complicaciones_ids.splice(index, 1);
        },
        rmConsecuencia(index) {
            this.form.consecuencias_ids.splice(index, 1);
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
</style>

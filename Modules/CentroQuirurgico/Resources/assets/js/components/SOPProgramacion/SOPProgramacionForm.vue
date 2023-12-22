<template>
    <CDataForm dialogWidth="50rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span class="headline"> PROGRAMACIÓN SOP </span>
            <v-text-field placeholder="N° Solicitud SOP" outlined dense hide-details="auto" v-model="form.solicitud_id"
                :error-messages="form.errors.get('solicitud_id')" :clearable="!readonly" :readonly="readonly" shaped
                v-on:keyup.enter="finSolicitud"></v-text-field>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12" v-if="form.paciente_id">
                    <v-alert outlined color="primary">
                        <v-row dense no-gutters>
                            <v-col cols="12" md="9" class="text-h6">{{ form.paciente_text }}</v-col>
                            <v-col cols="12" md="3" class="text-h6">H.C {{ form.hc }}</v-col>
                            <v-col cols="12" md="4">N°CUENTA: {{ form.cuenta_id }}</v-col>
                            <v-col cols="12" md="4">DOC: {{ form.dni }}</v-col>
                            <v-col cols="12" md="4">
                                <div v-if="form.edad && tipoEdad">
                                    {{ form.edad + '(' + tipoEdad + ')' }}
                                </div>
                            </v-col>
                        </v-row>
                    </v-alert>
                </v-col>
                <v-col cols="6">
                    <v-text-field dense hide-details="auto" label="SALA" v-model="form.sala"
                        :error-messages="form.errors.get('sala')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-select dense hide-details="auto" label="TURNO" v-model="form.turno_id" :items="meta.turnos"
                        :error-messages="form.errors.get('turno_id')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-select>
                </v-col>
                <v-col cols="6">
                    <v-select dense hide-details="auto" label="ESTADO" v-model="form.estado_id" :items="meta.estados"
                        :error-messages="form.errors.get('estado_id')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-select>
                </v-col>
                <v-col cols="6">
                    <v-text-field dense hide-details="auto" label="DURACIÓN" v-model="form.tiempo" :items="meta.estados"
                        v-mask="'##:##'" :error-messages="form.errors.get('tiempo')" placeholder="HH::MM"
                        :clearable="!readonly" :readonly="readonly" outlined>
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-tabs v-model="tab" centered dense>
                        <v-tabs-slider></v-tabs-slider>
                        <v-tab href="#tab-1">
                            <v-icon v-if="form.errors.has('diagnosticos') || form.errors.has('intervenciones')" left
                                color="error">
                                mdi-alert</v-icon>
                            DIAGNOSTICOS/INTERVENCIÓN
                        </v-tab>
                        <v-tab href="#tab-2">
                            <v-icon v-if="form.errors.has('comorbilidades')" left color="error">mdi-alert</v-icon>
                            COMORBILIDADES/COMPLICACIONES
                        </v-tab>
                    </v-tabs>

                    <v-tabs-items v-model="tab">
                        <v-tab-item value="tab-1">
                            <v-row>
                                <v-col cols="12">
                                    <BuscadorDiagnostico @selected="handleDiagnostico"></BuscadorDiagnostico>
                                </v-col>
                                <v-col cols="12">
                                    <CSlimDataTable :respHeaders.sync="headerDiagnosticos" :items="form.diagnosticos"
                                        showSelect singleSelect itemKey="CodigoCIE10" :selected.sync="selectedDiag"
                                        @removed="rmDiagnostico">
                                    </CSlimDataTable>
                                    <v-alert v-if="form.errors.has('diagnosticos')" dense type="error" outlined>
                                        {{ form.errors.get('diagnosticos') }}
                                    </v-alert>
                                </v-col>
                                <template v-if="form.diagnosticos.length > 0">
                                    <v-col cols="6">
                                        <BuscadorCatalogoServicio @selected="handleProducto"
                                            placeholder="Intervención Quirurgica"
                                            :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                            ptsCarga="7,8,10,506,507,553,555,556,570,622">
                                        </BuscadorCatalogoServicio>
                                    </v-col>
                                    <v-col cols="12">
                                        <CSlimDataTable :respHeaders.sync="headerIntervenciones"
                                            :items="form.intervenciones">
                                            <template slot="CodigoCIE10" slot-scope="{ item, index }">
                                                <v-select :items="form.diagnosticos" item-text="CodigoCIE10"
                                                    item-value="CodigoCIE10"
                                                    :error-messages="form.errors.get(`intervenciones.${index}.CodigoCIE10`)"
                                                    v-model="item.CodigoCIE10" hide-details="auto" dense>
                                                </v-select>
                                            </template>
                                            <template slot="tipo" slot-scope="{ item, index }">
                                                <v-select :items="meta.tipos_interv"
                                                    :error-messages="form.errors.get(`intervenciones.${index}.tipo`)"
                                                    v-model="item.tipo" hide-details="auto" dense>
                                                </v-select>
                                            </template>
                                        </CSlimDataTable>
                                        <v-alert v-if="form.errors.has('intervenciones')" dense type="error" outlined>
                                            {{ form.errors.get('intervenciones') }}
                                        </v-alert>
                                    </v-col>
                                </template>
                                <v-col cols="12">
                                    <BuscadorCatalogoServicio @selected="handleTratamientoAlt"
                                        placeholder="Tratamiento Quirúrgico alternativo"
                                        :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                        ptsCarga="7,8,10,506,507,553,555,556,570,622">
                                    </BuscadorCatalogoServicio>
                                </v-col>
                                <v-col cols="12">
                                    <CSlimDataTable :respHeaders.sync="headerIntervenciones" :items="form.tratamientos_alt">
                                        <template slot="CodigoCIE10" slot-scope="{ item, index }">
                                            <v-select :items="form.diagnosticos" item-text="CodigoCIE10"
                                                item-value="CodigoCIE10"
                                                :error-messages="form.errors.get(`tratamientos_alt.${index}.CodigoCIE10`)"
                                                v-model="item.CodigoCIE10" hide-details="auto" dense>
                                            </v-select>
                                        </template>
                                        <template slot="tipo" slot-scope="{ item, index }">
                                            <v-select :items="meta.tipos_interv"
                                                :error-messages="form.errors.get(`tratamientos_alt.${index}.tipo`)"
                                                v-model="item.tipo" hide-details="auto" dense>
                                            </v-select>
                                        </template>
                                    </CSlimDataTable>
                                    <v-alert v-if="form.errors.has('tratamientos_alt')" dense type="error" outlined>
                                        {{ form.errors.get('tratamientos_alt') }}
                                    </v-alert>
                                </v-col>
                            </v-row>
                        </v-tab-item>
                    </v-tabs-items>

                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "PROGRAMACIÓN SOP",
        dialog: false,
        action: "create",
        apiUrl: "/cqx/sop/programacion",
        tab: "tab-1",
        srv_id: null,
        meta: [],
        selectedDiag: [],
        form: new Form({
            id: null,
            cab_id: null,
            solicitud_id: null,
            estado_id: 1,
            turno_id: null,
            orden: null,
            paciente_id: null,
            IdTipoFinanciamiento: null,
            paciente_text: null,
            hc: null,
            atencion_id: null,
            cuenta_id: null,
            edad: null,
            tipo_edad_id: 1,
            tiempo: null,
            dni: null,
            diagnosticos: [],
            intervenciones: [],
            comorbilidades: [],
            especialidades: [],
            anestesias: [],
            cirujanos: [],
            anestesiologos: [],
            observaciones: null,
        }),
        respHeaders: [
            { text: "Servicio", value: "text" },
            { text: "", value: "actions", sortable: false, "width": "3rem" }
        ],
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
            medicos: state => state.repo.maestras.medicos,
            tiposEdad: state => state.repo.maestras.tiposEdad,
        }),
        readonly() {
            return ['delete', 'watch'].includes(this.action);
        },
        tipoEdad() {
            if (!this.meta.tipos_edad) return null;
            let item = this.meta.tipos_edad.find(x => x.value == this.form.tipo_edad_id);
            return item ? item.text : null;
        }
    },
    mounted() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "cqx/config/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            let id = this.$route.params.id;
            this.form.cab_id = id;
            if (data) {
                // this.form.fill(data);
                this.find(data.id);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        async getResources() {
            let { data } = await this.fetchCommon('getCRUDProgramacion');
            this.meta = data;
        },
        async find(id) {
            let { data } = await this.form.get(`${this.apiUrl}/${id}`);
            this.form.fill(data);
        },
        async finSolicitud(event) {
            let id = event.target.value;
            if (!id) return;
            try {
                let { data } = await this.form.get(`/cqx/sop/solicitud/${id}`);
                this.form.solicitud_id = data.id;
                this.form.paciente_id = data.paciente_id;
                this.form.paciente_text = data.paciente_text;
                this.form.hc = data.NroHistoriaClinica;
                this.form.edad = data.edad;
                this.form.tipo_edad_id = data.tipo_edad_id;
                this.form.tiempo = data.tiempo_operatorio;
                this.form.atencion_id = data.atencion_id;
                this.form.cuenta_id = data.IdCuentaAtencion;
                this.form.dni = data.NroDocumento;
                console.log(data);
            } catch (error) {
                this.$toast('error', error);
            }
            // this.form.fill(data);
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
    },
}
</script>
<style scoped>
.placeholder-red>>>input::placeholder {
    color: rgb(255, 80, 80) !important;
}
</style>

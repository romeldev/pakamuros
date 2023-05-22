<template>
    <CResourceForm :icon="icon" :title="title" :dialogWidth="dialogWidth" fullscreen :loading="loading" :saving="saving"
        :showReqMssg="false" :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:titleappend>
            <div style="width=80rem!important;">
            </div>
        </template>
        <template slot="extratitleappend">
            <v-card-title class="pb-0">
                <v-tabs v-model="tab" dense next-icon="mdi-arrow-right-bold-box-outline"
                    prev-icon="mdi-arrow-left-bold-box-outline" show-arrows>
                    <v-tab>DATOS PERSONALES</v-tab>
                    <v-tab>ODONTOGRAMA</v-tab>
                    <v-tab :disabled="isStore">TRATAMIENTOS</v-tab>
                </v-tabs>
            </v-card-title>
        </template>
        <template v-slot:body>
            <v-tabs-items v-model="tab">
                <v-tab-item>
                    <v-card-text>
                        <div class="row">
                            <div class="col-sm-3">
                                <SearchNroCuenta :error="form.errors.has('cuenta_atencion_id')"
                                    :errorMessages="form.errors.get('cuenta_atencion_id')" ref="nroCuentaRef"
                                    @selected="cargaSearchNroCuenta($event)" @cleared="cleanForm"></SearchNroCuenta>
                            </div>
                            <div class="col-sm-6">
                                <v-text-field dense outlined hide-details="auto" label="APELLIDOS Y NOMBRES (PACIENTE)"
                                    v-model="paciente.ApellidosNombres" readonly :error="form.errors.has('tomo_prueba_id')"
                                    :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-text-field dense outlined readonly hide-details="auto" label="EDAD"
                                    v-model="form.edad_text" :error="form.errors.has('edad_text')"
                                    :error-messages="form.errors.get('edad_text')"></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-text-field dense outlined type="date" hide-details="auto" label="FechaNacimiento"
                                    v-model="paciente.FechaNacimientoText" readonly></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-text-field dense outlined hide-details="auto" :label="paciente.tipoDocIdentidad"
                                    v-model="paciente.NroDocumento" readonly></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-text-field dense outlined hide-details="auto" label="N° HC" v-model="form.paciente_hc"
                                    readonly :error="form.errors.has('paciente_hc')"
                                    :error-messages="form.errors.get('paciente_hc')"></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-text-field dense outlined hide-details="auto" label="Telefono" v-model="form.telefono"
                                    :error="form.errors.has('telefono')"
                                    :error-messages="form.errors.get('telefono')"></v-text-field>
                            </div>
                            <div class="col-sm-3">
                                <v-select dense outlined hide-details="auto" label="Etapa Vida" :items="meta['etapas_vida']"
                                    v-model="form.etapa_vida_id" :error="form.errors.has('etapa_vida_id')"
                                    :error-messages="form.errors.get('etapa_vida_id')"></v-select>
                            </div>
                            <div class="col-sm-3" v-if="esGestante">
                                <v-text-field dense outlined type="date" hide-details="auto" label="Fecha Est. Parto"
                                    v-model="form.fecha_estimada_parto" :error="form.errors.has('fecha_estimada_parto')"
                                    :error-messages="form.errors.get('fecha_estimada_parto')"></v-text-field>
                            </div>
                            <div class="col-sm-3" v-if="esGestante">
                                <v-text-field dense outlined type="number" hide-details="auto" label="CPN(N°)"
                                    v-model="form.cpn" :error="form.errors.has('cpn')"
                                    :error-messages="form.errors.get('cpn')"></v-text-field>
                            </div>
                            <div class="col-sm-3" v-if="esGestante">
                                <v-text-field dense outlined hide-details="auto" label="Edad Gestacional"
                                    v-model="form.edad_gestacional" :error="form.errors.has('edad_gestacional')"
                                    :error-messages="form.errors.get('edad_gestacional')"></v-text-field>
                            </div>
                            <div class="col-sm-6">
                                <v-autocomplete dense outlined :items="meta['especialistas']" hide-details="auto"
                                    label="Cirujano Dentista" v-model="form.especialista_id"
                                    :error="form.errors.has('especialista_id')"
                                    :error-messages="form.errors.get('especialista_id')"></v-autocomplete>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <v-textarea dense outlined hide-details="auto" label="Observaciones"
                                            v-model="form.observaciones" :error="form.errors.has('observaciones')"
                                            :error-messages="form.errors.get('observaciones')"></v-textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <search-diagnostico
                                                    @selected="cargaDiagnostico($event)"></search-diagnostico>
                                            </div>
                                            <div class="col-12">
                                                <c-slim-data-table :respHeaders.sync="RespHeaderDiag"
                                                    :items="form.diagnosticos">
                                                    <template slot="clasificacion" slot-scope="{ item, index }">
                                                        <v-select :items="meta['subclasificacionDiagnostico']"
                                                            v-model="item.clasificacion_id" :error="form.errors.has(
                                                                    `diagnosticos.${index}.clasificacion_id`
                                                                )
                                                                " :label="isNull(item.clasificacion_id)
            ? 'seleccione'
            : null
        " dense hide-details></v-select>
                                                    </template>
                                                </c-slim-data-table>
                                            </div>
                                            <div v-if="form.errors.has('diagnosticos')" class="col-12">
                                                <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-12">
                                                <search-tratamiento
                                                    @selected="cargaTratamiento($event)"></search-tratamiento>
                                            </div>
                                            <div class="col-12">
                                                <c-slim-data-table :respHeaders.sync="RespHeaders"
                                                    :items="form.factCatTratamientos">
                                                    <template slot="diagnostico" slot-scope="{ item, index }">
                                                        <v-select :items="form.diagnosticos" item-text="CodigoCIE10"
                                                            item-value="diagnostico_id" v-model="item.diagnostico_id"
                                                            :error="form.errors.has(
                                                                    `factCatTratamientos.${index}.diagnostico_id`
                                                                )
                                                                " :label="isNull(item.diagnostico_id)
            ? 'seleccione'
            : null
        " dense hide-details></v-select>
                                                    </template>
                                                </c-slim-data-table>
                                            </div>
                                            <div v-if="form.errors.has('factCatTratamientos')" class="col-12">
                                                <span class="red--text">*{{ form.errors.get("factCatTratamientos") }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </v-card-text>
                </v-tab-item>
                <v-tab-item eager>
                    <div class="row justify-content-around">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-auto">
                                    <v-autocomplete v-model="condicion" :items="condiciones" label="Condicion" hide-details
                                        dense clearable outlined></v-autocomplete>
                                </div>
                                <div class="col-auto" v-if="tieneEstado">
                                    <div class="form-check">
                                        <input id="flexCheckChecked" class="form-check-input" type="checkbox" checked
                                            v-model="estado" />
                                        <label class="form-check-label" for="flexCheckChecked">
                                            <strong for="flexCheckChecked">
                                                {{ estado ? "BUEN ESTADO" : "MAL ESTADO" }}
                                            </strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto text-center">
                            <span>ODONTOGRAMA INICIAL</span>
                            <Odontograma ref="odontogramaInicial" :newDientes="form.dientesIniciales"
                                :openModal="dienteModal" :disabled="!isStore" @updated="updateDientesIniciales"
                                @dienteSelected="dienteSelectedIni"></Odontograma>
                        </div>
                        <div v-show="!isStore" class="col-auto text-center">
                            <span>ODONTOGRAMA ACTUAL</span>
                            <Odontograma ref="odontogramaActual" :newDientes="form.dientesActuales" disabled
                                :openModal="dienteModal" @updated="updateDientesActuales" @dienteSelected="dienteSelected">
                            </Odontograma>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="row">
                                <div class="col-md-3">
                                    <v-text-field dense flat outlined v-model="form.cariados" label="Cariados"
                                        hide-details="auto" :error="form.errors.has('cariados')"
                                        :error-messages="form.errors.get('cariados')" type="text" />
                                </div>
                                <div class="col-md-3">
                                    <v-text-field dense flat outlined v-model="form.perdidos" label="Perdidos"
                                        hide-details="auto" :error="form.errors.has('perdidos')"
                                        :error-messages="form.errors.get('perdidos')" type="text" />
                                </div>
                                <div class="col-md-3">
                                    <v-text-field dense flat outlined v-model="form.obturados" label="Obturados"
                                        hide-details="auto" :error="form.errors.has('obturados')"
                                        :error-messages="form.errors.get('obturados')" type="text" />
                                </div>
                                <div class="col-md-3">
                                    <v-text-field dense flat outlined v-model="form.indice_cpod_ceod" label="CPOD/CEOD"
                                        hide-details="auto" :error="form.errors.has('indice_cpod_ceod')"
                                        :error-messages="form.errors.get('indice_cpod_ceod')" type="text" />
                                </div>
                            </div>
                            <strong class="mt-3">INICIAL</strong>
                            <div class="col-12">
                                <RiesgoCariesForm tipo="ini" :errors="form.errors" :evaluacionId="form.id"
                                    :consAzucarId.sync="form.riesgo_caries_ini.cons_azucar_id" :estadoHigieneId.sync="form.riesgo_caries_ini.estado_higiene_id
                                        " :expCariesId.sync="form.riesgo_caries_ini.exp_caries_id"
                                    :nivelRiesgoId.sync="form.riesgo_caries_ini.nivel_riesgo_id"
                                    :indicepb.sync="form.riesgo_caries_ini.indice_pb"
                                    :indicepc.sync="form.riesgo_caries_ini.indice_pc"
                                    :ihos.sync="form.riesgo_caries_ini.iho_s"
                                    :indiceHigOral.sync="form.riesgo_caries_ini.indice_hig_oral"></RiesgoCariesForm>
                            </div>
                        </div>
                        <div v-show="!isStore" class="col-md-6 text-center">
                            <strong>FINAL</strong>
                            <div class="col-12">
                                <RiesgoCariesForm tipo="fin" :errors="form.errors" :evaluacionId="form.id"
                                    :consAzucarId.sync="form.riesgo_caries_fin.cons_azucar_id" :estadoHigieneId.sync="form.riesgo_caries_fin.estado_higiene_id
                                        " :expCariesId.sync="form.riesgo_caries_fin.exp_caries_id"
                                    :nivelRiesgoId.sync="form.riesgo_caries_fin.nivel_riesgo_id"
                                    :indicepb.sync="form.riesgo_caries_fin.indice_pb"
                                    :indicepc.sync="form.riesgo_caries_fin.indice_pc"
                                    :ihos.sync="form.riesgo_caries_fin.iho_s"
                                    :indiceHigOral.sync="form.riesgo_caries_fin.indice_hig_oral"></RiesgoCariesForm>
                            </div>
                        </div>
                    </div>
                </v-tab-item>
                <v-tab-item>
                    <Tratamiento :evaluacionId="form.id" :paciente="paciente"></Tratamiento>
                </v-tab-item>
            </v-tabs-items>
        </template>
    </CResourceForm>
</template>
<script>
import Odontograma from "./Odontograma.vue";
import Tratamiento from "./tratamientos/Index.vue";
import RiesgoCariesForm from "./RiesgoCariesForm.vue";
import { mapMutations, mapActions, mapState } from "vuex";
export default {
    props: { apiResource: { type: String } },
    components: { Odontograma, Tratamiento, RiesgoCariesForm },
    data: () => ({
        tab: 0,
        icon: "mdi-clipboard-list",
        title: "FICHA DE EVALUACIÓN ODONTOLOGICA",
        dialog: false,
        dialogWidth: "50rem",
        metaService: "getMetaCRUDOdonto", //si es null no hace request
        meta: [],
        tipos: ["adulto", "infante", "ambos"],
        loading: false,
        saving: false,
        esGestante: false,
        dienteModal: true,
        item: null,
        action: "create",
        condicion: null,
        estado: true,
        tipo: "ambos",
        dientesIniciales: new Array(),
        form: new Form({
            id: null,
            dientesIniciales: new Array(),
            dientesActuales: new Array(),
            cuenta_atencion_id: null,
            paciente_id: null,
            paciente_hc: null,
            etapa_vida_id: null,
            fecha_estimada_parto: null,
            edad_text: null,
            telefono: null,
            cpn: null,
            edad_gestacional: null,
            especialista_id: null,
            observaciones: null,
            cariados: null,
            perdidos: null,
            obturados: null,
            indice_cpod_ceod: null,
            riesgo_caries_ini: {
                id: null,
                evaluacion_id: null,
                cons_azucar_id: null,
                estado_higiene_id: null,
                exp_caries_id: null,
                nivel_riesgo_id: null,
                indice_pb: null,
                indice_pc: null,
                iho_s: null,
                indice_hig_oral: [],
            },
            riesgo_caries_fin: {
                id: null,
                evaluacion_id: null,
                cons_azucar_id: null,
                estado_higiene_id: null,
                exp_caries_id: null,
                nivel_riesgo_id: null,
                indice_pb: null,
                indice_pc: null,
                iho_s: null,
                indice_hig_oral: [],
            },
            diagnosticos: [],
            factCatTratamientos: [],
        }),
        paciente: new Form({
            ApellidosNombres: null,
            FechaNacimientoText: null,
            tipoDocIdentidad: null,
            NroDocumento: null,
            Telefono: null,
            Edad: null,
        }),
        RespHeaderDiag: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "5rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            {
                text: "Clasificación",
                value: "clasificacion",
                sortable: false,
                width: "10rem",
            },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
        RespHeaders: [
            { text: "CIE10", value: "diagnostico", sortable: false, width: "10rem" },
            { text: "Codigo", value: "Codigo", sortable: false, width: "5rem" },
            { text: "Nombre", value: "Nombre", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
    }),
    computed: {
        ...mapState({
            condicionesRaw: (state) => state.ceStore.odonto.condiciones,
            secciones: (state) => state.ceStore.odonto.secciones,
        }),
        condiciones() {
            return this.condicionesRaw.filter((c) => c.no_seccion || c.header);
        },
        tieneEstado() {
            if (this.condiciones) {
                let condicion = this.condiciones.find(
                    (item) => item.value === this.condicion
                );
                if (condicion) {
                    return condicion.tiene_estado;
                }
            }
            return false;
        },
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
        isStore() {
            return this.action === "create";
        },
    },
    watch: {
        "form.etapa_vida_id": function (val) {
            this.esGestante = val == 5;
            this.form.fecha_estimada_parto = null;
            this.form.cpn = null;
            this.form.edad_gestacional = null;
        },
        tab(val) {
            let dientesIniciales = new Array(...this.form.dientesIniciales);
            this.form.dientesIniciales = dientesIniciales;
        },
        condicion(val) {
            this.dienteModal = val == null;
        },
    },
    async created() {
        await this.loadOdontograma();
        this.getMeta();
    },
    methods: {
        ...mapActions({
            loadOdontograma: "ceStore/odonto/LOAD_ODONTOGRAMA",
            update: "ceStore/odonto/PROCESS_CONDICIONES_DIENTE",
            exportDientes: "ceStore/odonto/EXPORT_DIENTES",
            processDientesRaw: "ceStore/odonto/PROCESS_DIENTES_RAW",
            insertCondicion: "ceStore/odonto/INSERT_CONDICION_DIENTE",
        }),
        ...mapMutations({
            setOdontograma: "ceStore/odonto/SET_ODONTOGRAMA",
        }),
        cleanForm() {
            this.condicion = null;
            this.form.clear();
            this.form.reset();
            this.form.dientesIniciales = new Array();
            this.paciente.clear();
            this.paciente.reset();
            this.$refs.odontogramaInicial.init();
            this.$refs.odontogramaActual.init();
            this.$refs.nroCuentaRef.nroCuenta = null;
            this.tab = 0;
        },
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            this.action = data.action;
            this.dialog = true;
            if (data.item) {
                this.getEvaluacionCRUD(data.item.id);
            }
        },
        async getEvaluacionCRUD(id) {
            if (!id) return;
            try {
                const { data } = await axios.post(`/ce/atencion/odonto/${id}`);
                let evalu = data.data;
                let dientesIniciales = Object.values(evalu.dientesIniciales);
                dientesIniciales = await this.processDientesRaw(dientesIniciales);
                let dientesActuales = Object.values(evalu.dientesActuales);
                dientesActuales = await this.processDientesRaw(dientesActuales);
                this.$refs.nroCuentaRef.nroCuenta = evalu.cuenta_atencion_id;
                this.form.innerAssignForm(evalu);
                this.paciente.innerAssignForm(evalu.paciente);
                this.form.dientesIniciales = new Array(...dientesIniciales);
                this.form.dientesActuales = new Array(...dientesActuales);
            } catch (error) {
                Toastr.error("getEvaluacionCRUD");
            }
        },
        async getMeta() {
            if (!this.metaService) return;
            if (this.meta.length != 0) return;
            try {
                const params = { service: this.metaService };
                const { data } = await this.form.get(`/ce/common`, {
                    params,
                });
                this.meta = data;
                //this.setOdontograma(data.odontograma);
            } catch (error) {
                Toastr.error(params.service);
            }
        },
        async submit(data) {
            let success = false;
            try {
                this.saving = true;

                if (
                    this.action === "delete" &&
                    !confirm("¿Realmente desea eliminar el registro?")
                )
                    return;
                await this.exportDientes(this.form.dientesIniciales);
                await this.exportDientes(this.form.dientesActuales);
                const { data } = await this.form.req(
                    `/${this.apiResource}`,
                    this.action
                );

                if (this.action === "create") {
                    Toastr.success("registro creado!");
                    this.form.clear();
                    this.cleanForm();
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                    this.form.clear();
                    this.cleanForm();
                }

                this.$emit("submited", data);
                success = true;
            } catch (error) {
                if (
                    !error.response ||
                    (error.response && error.response.status !== 422)
                ) {
                    this.$store.dispatch("SWAL_MESSAGE", {
                        message: error.response.data,
                    });
                }

                if (error.response && error.response.status === 422) {
                    if (this.form.errors.has("box_error"))
                        this.$store.dispatch("SWAL_MESSAGE", {
                            message: this.form.errors.get("box_error"),
                        });
                }
            } finally {
                this.saving = false;
            }
            return success;
        },
        closeForm() {
            this.cleanForm();
            this.dialog = false;
        },
        async updateDientesActuales(diente) {
            let index = this.form.dientesActuales.findIndex(
                (x) => x.id === diente.id
            );
            let newdientes = new Array(...this.form.dientesActuales);
            if (index !== -1) {
                newdientes[index] = new DienteClass(diente);
            } else {
                newdientes.push(new DienteClass(diente));
            }
            this.form.dientesActuales = newdientes;
        },
        async updateDientesIniciales(diente) {
            let index = this.form.dientesIniciales.findIndex(
                (x) => x.id === diente.id
            );
            let dientesIniciales = new Array(...this.form.dientesIniciales);
            if (index !== -1) {
                dientesIniciales[index] = new DienteClass(diente);
            } else {
                dientesIniciales.push(new DienteClass(diente));
            }
            this.form.dientesIniciales = dientesIniciales;
        },
        cargaSearchNroCuenta(data) {
            let paciente = data.paciente;
            this.paciente.innerAssignForm(data.paciente);
            //this.atencion.innerAssignForm(data.atencion);
            this.form.cuenta_atencion_id = data.atencion.IdCuentaAtencion;
            this.form.edad_text = paciente.Edad + " " + paciente.TipoEdad;
            this.form.paciente_id = paciente.IdPaciente;
            this.form.paciente_hc = paciente.NroHistoriaClinica;
            this.form.telefono = paciente.Telefono;
        },
        async dienteSelectedIni(data) {
            if (!this.condicion) return;
            let diente = data.diente;
            let metaCondicion = this.condiciones.find(
                (item) => item.value === this.condicion
            );
            metaCondicion.estado = this.estado;
            let alter = await this.insertCondicion({
                condiciones: data.condiciones,
                condicion: metaCondicion,
                seccion: null,
            });
            diente.condiciones = new Map(alter);
            this.updateDientesIniciales(diente);
            //this.condiciones = new Map(alter);
        },
        async dienteSelected(data) {
            if (!this.condicion) return;
            let diente = data.diente;
            let metaCondicion = this.condiciones.find(
                (item) => item.value === this.condicion
            );
            metaCondicion.estado = this.estado;
            let alter = await this.insertCondicion({
                condiciones: data.condiciones,
                condicion: metaCondicion,
                seccion: null,
            });
            diente.condiciones = new Map(alter);
            this.updateDientesActuales(diente);
            //this.condiciones = new Map(alter);
        },
        cargaDiagnostico(data) {
            let temp = {
                clasificacion_id: null,
                diagnostico_id: data.IdDiagnostico,
                CodigoCIE10: data.CodigoCIE10,
                Descripcion: data.Descripcion,
            };
            this.form.diagnosticos.push(temp);
        },
        cargaTratamiento(data) {
            let temp = {
                diagnostico_id: null,
                factcattratamiento_id: data.IdProducto,
                Codigo: data.Codigo,
                Nombre: data.Nombre,
            };
            this.form.factCatTratamientos.push(temp);
        },
    },
};
</script>

<style scoped>
.border-box {
    border: thin solid #333;
}

.border-top {
    border-top: thin solid #333;
}

.border-bottom {
    border-bottom: thin solid #333;
}
</style>

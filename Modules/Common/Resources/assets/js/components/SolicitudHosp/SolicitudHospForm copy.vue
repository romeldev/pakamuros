<template>
    <c-resource-form :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="loading" :saving="form.busy"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit"
        :fullscreen="$vuetify.breakpoint.smAndDown">
        <template v-slot:titleappend> </template>
        <template v-slot:body>
            <div class="row">
                <div class="col-sm-3">
                    <search-nro-cuenta :error="form.errors.has('atencion_id')" :disabled="readonly_edit"
                        :errorMessages="form.errors.get('atencion_id')" ref="nroCuentaRef" @selected="handleAtencion"
                        @cleared="cleared"></search-nro-cuenta>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="Apellidos y Nombres (Pciente)"
                        v-model="paciente.ApellidosNombres" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined hide-details="auto" :label="paciente.tipoDocIdentidad"
                        v-model="paciente.NroDocumento" readonly></v-text-field>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="Dirección (Paciente)"
                        v-model="paciente.DireccionDomicilio" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined readonly hide-details="auto" label="Edad" v-model="form.edad_text"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('edad')"></v-text-field>
                </div>
                <div class="col-4">
                    <v-autocomplete dense outlined hide-details="auto" label="Servicio Origen"
                        :readonly="readonly || readonly_edit" v-model="form.servicio_id" :items="servicios"
                        :error="form.errors.has('servicio_id')"
                        :error-messages="form.errors.get('servicio_id')"></v-autocomplete>
                </div>

                <div class="col-5">
                    <v-autocomplete dense outlined hide-details="auto" label="Servicio Destino"
                        v-model="form.serv_dest_id" :items="serv_dest" :error="form.errors.has('serv_dest_id')"
                        :error-messages="form.errors.get('serv_dest_id')"></v-autocomplete>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="date" label="Fecha (Hospitalización)"
                        v-model="form.fecha_hospitalizacion" :error="form.errors.has('fecha_hospitalizacion')"
                        :error-messages="form.errors.get('fecha_hospitalizacion')"></v-text-field>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="time" label="Hora (Hospitalización)"
                        v-model="form.hora_hospitalizacion" :error="form.errors.has('hora_hospitalizacion')"
                        :error-messages="form.errors.get('hora_hospitalizacion')"></v-text-field>
                </div>

                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="date" label="Fecha (Cirugía)"
                        v-model="form.fecha_estimada_qx" :error="form.errors.has('fecha_estimada_qx')"
                        :error-messages="form.errors.get('fecha_estimada_qx')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined hide-details="auto" label="Teléfono (Apoderado)"
                        v-model="form.telefono_apoderado" :error="form.errors.has('telefono_apoderado')"
                        :error-messages="form.errors.get('telefono_apoderado')"></v-text-field>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="Apellidos y Nombres (Apoderado)"
                        v-model="form.apoderado" :error="form.errors.has('apoderado')"
                        :error-messages="form.errors.get('apoderado')"></v-text-field>
                </div>
                <!-- <div class="col-6">
                    <BuscadorDiagnostico @selected="handleDiagnostico"></BuscadorDiagnostico>
                </div>
                <div class="col-12">
                    <c-slim-data-table :respHeaders.sync="RespHeaders" :items="form.diagnosticos"></c-slim-data-table>
                </div>
                <div v-if="form.errors.has('diagnosticos')" class="col-12">
                    <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
                </div> -->
                <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <b class="mt-1">DIAGNOSTICOS</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        @click="addDiagnostico()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVO DIAGNOSTICO</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense :headers="RespHeaders" :items-per-page="-1" :items="form.diagnosticos"
                            :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectDiagnostico v-model="item.Descripcion" :ref="`diagnostico${index}`"
                                        :readonly="readonly" @click:item="handleDiagnostico($event, index)"
                                        @click:clear="clearDiagnostico(index)" :search="isNull(item.IdDiagnostico)"
                                        :error-messages="form.errors.get(`diagnosticos.${index}.IdDiagnostico`)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmDiagnostico(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('diagnosticos')" dense type="error" outlined>
                            {{ form.errors.get('diagnosticos') }}
                        </v-alert>
                    </v-card>
                </v-col>
            </div>
        </template>
        <template #actionsprependspacer>
            <v-btn color="primary" @click="print" :disabled="!form.id" text>
                <v-icon>mdi-printer</v-icon>
                <span>IMPRIMIR</span>
            </v-btn>
            <v-btn color="warning" @click="openSSOP" :disabled="!(form.id && !isNull(form.fecha_estimada_qx))" text>
                <img :src="$imgIcon('img-sala-de-operaciones')" width="16" height="16" />
                <span>SOLICITUD SOP</span>
            </v-btn>
            <SSOPForm @submited="submitedSSOP" ref="ssopFormRef" />
        </template>
    </c-resource-form>
</template>
<script>
import { mapActions, mapState } from "vuex";
import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
export default {
    props: { apiResource: { type: String } },
    components: { SSOPForm },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SOLICITUD DE HOSPITALIZACIÓN",
        dialog: false,
        dialogWidth: "60rem",
        metaService: "getMetaCRUDOrdenHosp", //si es null no hace request
        camas: [],
        loading: false,
        action: "create",
        form: new Form({
            id: null,
            atencion_id: null,
            paciente_id: null,
            especialista_id: null,
            servicio_id: null,
            tipo_edad_id: null,
            edad: null,
            edad_text: null,
            fecha_hospitalizacion: null,
            hora_hospitalizacion: null,
            fecha_estimada_qx: null,
            apoderado: null,
            telefono_apoderado: null,
            cama_id: null,
            serv_dest_id: null,
            diagnosticos: [],
            observacion: null,
        }),
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
            tipoDocIdentidad: null,
            NroDocumento: null,
            DireccionDomicilio: null,
            Edad: null,
            TipoEdad: null,
        }),
        RespHeaders: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
    }),
    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
        readonly_edit() {
            return this.action === "edit";
        },
        serv_dest() {
            if (this.servicios) {
                return this.servicios.filter(x => [2, 3, 4].includes(x.IdTipoServicio));
            }
            return [];
        }
    },
    methods: {
        ...mapActions({
            fetchHospCommon: "hosp/config/FETCH_TO_COMMON",
        }),
        closeForm() {
            this.dialog = false;
            this.cleanForm();
        },
        cleanForm() {
            this.form.clear();
            this.paciente.clear();
            this.form.reset();
            this.paciente.reset();
            this.$refs.nroCuentaRef.limpiarInput();
        },
        print() {
            window.open(`/${this.apiResource}/print/${this.form.id}`, "_blank");
        },
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            await this.getCamasDisponibles();
            this.action = data.action;
            this.dialog = true;
            if (data.item) {
                this.$nextTick(() => {
                    console.log(data.item);
                    this.form.innerAssignForm(data.item);
                    this.paciente.innerAssignForm(data.item);
                    this.paciente.ApellidosNombres = data.item.paciente_text;
                });
            }
        },
        async getCamasDisponibles() {
            const { data } = await this.fetchHospCommon("getCamasDisponibles");
            this.camas = data;
        },
        async submit(data) {
            let success = false;
            try {
                if (
                    this.action === "delete" &&
                    !confirm("¿Realmente desea eliminar el registro?")
                )
                    return;
                const { data } = await this.form.req(
                    `/${this.apiResource}`,
                    this.action
                );

                if (this.action === "create") {
                    Toastr.success("registro creado!");
                    this.form.id = data.id;
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                    this.closeForm();
                }

                this.$emit("submited", data);
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            }
        },
        closeForm() {
            this.dialog = false;
            this.cleanForm();
        },
        handleAtencion(data) {
            this.paciente.innerAssignForm(data.paciente);
            this.form.servicio_id = data.atencion.IdServicioIngreso;
            this.form.atencion_id = data.atencion.IdAtencion;
            this.form.tipo_edad_id = data.paciente.IdTipoEdad;
            this.form.edad = data.paciente.Edad;
            this.form.edad_text = this.paciente.Edad + " " + this.paciente.TipoEdad;
            this.form.paciente_id = data.paciente.IdPaciente;
        },
        handleDiagnostico({ item }) {
            if (this.form.diagnosticos.find((x) => x.CodigoCIE10 == item.Codigo))
                return;
            let temp = {
                IdDiagnostico: item.IdDiagnostico,
                CodigoCIE10: item.Codigo,
                Descripcion: item.Descripcion,
            };
            this.form.diagnosticos.push(temp);
        },
        removeItem(index) {
            this.form.diagnosticos.splice(index, 1);
        },
        cleared() {
            this.form.clear();
            this.form.reset();
            this.paciente.clear();
            this.paciente.reset();
        },
        async setCuentaAndSearch(cuenta) {
            this.$nextTick(() => {
                this.$refs.nroCuentaRef.nroCuenta = cuenta;
                this.$refs.nroCuentaRef.buscarInterfaz();
            });
        },
        async openSSOP() {
            let tmp = Object.assign({}, this.form.data());
            tmp.solicitud_hosp_id = tmp.id;
            delete tmp.id;
            this.$refs.ssopFormRef.openForm({ hosp: tmp });
        },
        submitedSSOP() {

        },
        async focusDiagnostico(index) {
            await this.$nextTick();
            this.$refs[`diagnostico${index}`].focus();
            this.form.diagnosticos[index].Descripcion = null;
        },
        addDiagnostico() {
            let total = this.form.diagnosticos.length;
            this.form.diagnosticos.push({
                IdDiagnostico: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusDiagnostico(total);
        },
        handleDiagnostico(item, idx) {
            //prevent duplicate
            if (this.form.diagnosticos.find((x) => x.CodigoCIE10 == item.CodigoCIE10))
                return;
            this.form.diagnosticos[idx].CodigoCIE10 = item.CodigoCIE10;
            this.form.diagnosticos[idx].Descripcion = item.Descripcion;
            this.form.diagnosticos[idx].IdDiagnostico = item.IdDiagnostico;
            this.form.diagnosticos[idx].New = true;
            this.addDiagnostico();
        },
        rmDiagnostico(index) {
            this.form.diagnosticos.splice(index, 1);
        },
        clearDiagnostico(index) {
            this.form.diagnosticos[index].IdDiagnostico = null;
            this.form.diagnosticos[index].CodigoCIE10 = null;
            this.form.diagnosticos[index].Descripcion = null;
        },
    },
};
</script>

<style></style>

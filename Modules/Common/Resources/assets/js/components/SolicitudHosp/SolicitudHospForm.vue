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
                    <v-text-field dense outlined clearable hide-details="auto" label="Apellidos y Nombres (Paciente)"
                        v-model="paciente.ApellidosNombres" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined clearable hide-details="auto" :label="paciente.tipoDocIdentidad"
                        v-model="paciente.NroDocumento" readonly></v-text-field>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined clearable hide-details="auto" label="Dirección (Paciente)"
                        v-model="paciente.DireccionDomicilio" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3 col-4">
                    <v-text-field dense outlined clearable readonly hide-details="auto" label="Edad" v-model="form.edad_text"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('edad')"></v-text-field>
                </div>
                <div class="col-sm-4 col-8">
                    <v-autocomplete dense outlined clearable hide-details="auto" label="Consultorio Origen"
                        :readonly="readonly || readonly_edit" v-model="form.servicio_id" :items="servicios"
                        :error="form.errors.has('servicio_id')"
                        :error-messages="form.errors.get('servicio_id')"></v-autocomplete>
                </div>

                <div class="col-sm-5 col-12">
                    <v-autocomplete dense outlined clearable hide-details="auto" label="Consultorio Destino"
                        v-model="form.serv_dest_id" :items="serv_dest" :error="form.errors.has('serv_dest_id')"
                        :error-messages="form.errors.get('serv_dest_id')"></v-autocomplete>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined clearable hide-details="auto" type="date" label="Fecha (Hospitalización)"
                        v-model="form.fecha_hospitalizacion" :error="form.errors.has('fecha_hospitalizacion')"
                        :error-messages="form.errors.get('fecha_hospitalizacion')"></v-text-field>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined clearable hide-details="auto" type="time" label="Hora (Hospitalización)"
                        v-model="form.hora_hospitalizacion" :error="form.errors.has('hora_hospitalizacion')"
                        :error-messages="form.errors.get('hora_hospitalizacion')"></v-text-field>
                </div>

                <div class="col-sm-4">
                    <v-text-field dense outlined clearable hide-details="auto" type="date" label="Fecha (Cirugía)"
                        v-model="form.fecha_estimada_qx" :error="form.errors.has('fecha_estimada_qx')"
                        :error-messages="form.errors.get('fecha_estimada_qx')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined clearable hide-details="auto" label="Teléfono (Apoderado)"
                        v-model="form.telefono_apoderado" :error="form.errors.has('telefono_apoderado')"
                        :error-messages="form.errors.get('telefono_apoderado')"></v-text-field>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined clearable hide-details="auto" label="Apellidos y Nombres (Apoderado)"
                        v-model="form.apoderado" :error="form.errors.has('apoderado')"
                        :error-messages="form.errors.get('apoderado')"></v-text-field>
                </div>
                <div class="col-12">
                    <!-- <search-diagnostico @selected="handleDiagnostico($event)"></search-diagnostico> -->
                    <BuscadorDiagnostico @selected="handleDiagnostico"></BuscadorDiagnostico>
                </div>
                <div class="col-12">
                    <c-slim-data-table :respHeaders.sync="RespHeaders" :items="form.diagnosticos"></c-slim-data-table>
                </div>
                <div v-if="form.errors.has('diagnosticos')" class="col-12">
                    <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
                </div>
            </div>
        </template>
        <template #actionsprependspacer>
            <v-btn color="primary" @click="print" :disabled="!form.id">
                <v-icon small>mdi-printer</v-icon>
                <span>Imprimir</span>
            </v-btn>
            <v-btn color="warning" @click="openSSOP" :disabled="!(form.id && !isNull(form.fecha_estimada_qx))" >
                <img :src="$imgIcon('img-sala-de-operaciones')" width="16" height="16" />
                <span>Solicitud SOP</span>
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
        title: "SOLICITUD HOSPITALIZACIÓN",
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
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem", align: 'center' },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "Acciones", value: "actions", sortable: false, width: "5rem", align: 'center' },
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
        async openSSOP(){
            let tmp = Object.assign({}, this.form.data());
            tmp.solicitud_hosp_id = tmp.id;
            delete tmp.id;
            this.$refs.ssopFormRef.openForm({ hosp: tmp });
        },
        submitedSSOP(){

        }
    },
};
</script>

<style></style>

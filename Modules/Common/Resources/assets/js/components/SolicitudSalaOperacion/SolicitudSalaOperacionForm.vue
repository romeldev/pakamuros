<template>
    <c-resource-form :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="form.busy" :saving="form.busy"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:titleappend>
        </template>
        <template v-slot:body>
            <div class="row">
                <div class="col-sm-3">
                    <search-nro-cuenta :error="form.errors.has('atencion_id')" :disabled="readonly_edit"
                        :errorMessages="form.errors.get('atencion_id')" ref="nroCuentaRef" @selected="handleAtencion"
                        @cleared="cleared"></search-nro-cuenta>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="APELLIDOS Y NOMBRES (PACIENTE)"
                        v-model="paciente.ApellidosNombres" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined hide-details="auto" :label="paciente.tipoDocIdentidad"
                        v-model="paciente.NroDocumento" readonly></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined readonly hide-details="auto" label="EDAD" v-model="form.edad_text"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('edad')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined readonly hide-details="auto" label="H.C." v-model="paciente.NroHistoriaClinica">
                    </v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined readonly hide-details="auto" label="SIS" v-model="paciente.SIS"
                        :error="form.errors.has('IdSiaSis')" :error-messages="form.errors.get('IdSiaSis')"></v-text-field>
                </div>
                <div class="col-4">
                    <v-autocomplete dense outlined hide-details="auto" label="Serv.Origen"
                        :readonly="readonly || readonly_edit" v-model="form.servicio_id" :items="meta.servicios"
                        :error="form.errors.has('servicio_id')"
                        :error-messages="form.errors.get('servicio_id')"></v-autocomplete>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA (CIRUGÍA)"
                        v-model="form.fecha_estimada_qx" :error="form.errors.has('fecha_estimada_qx')"
                        :error-messages="form.errors.get('fecha_estimada_qx')"></v-text-field>
                </div>
                <div class="col-6">
                    <BuscadorDiagnostico @selected="handleDiagnostico"></BuscadorDiagnostico>
                </div>
                <div class="col-12">
                    <c-slim-data-table :respHeaders.sync="RespHeaders" :items="form.diagnosticos"></c-slim-data-table>
                </div>
                <div v-if="form.errors.has('diagnosticos')" class="col-12">
                    <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="time" label="TIEMPO OPERATORIO"
                        v-model="form.tiempo_operatorio" :error="form.errors.has('tiempo_operatorio')"
                        :error-messages="form.errors.get('tiempo_operatorio')"></v-text-field>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" label="CIRUJANO" v-model="form.especialista_id"
                        :error="form.errors.has('especialista_id')"
                        :error-messages="form.errors.get('especialista_id')"></v-text-field>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" label="ASISTENTE" v-model="form.asistente_id"
                        :error="form.errors.has('asistente_id')"
                        :error-messages="form.errors.get('asistente_id')"></v-text-field>
                </div>
                <div class="col-sm-6">
                    <v-text-field dense outlined hide-details="auto" label="HEMOGLOBINA" v-model="form.hemoglobina"
                        :error="form.errors.has('hemoglobina')"
                        :error-messages="form.errors.get('hemoglobina')"></v-text-field>
                </div>
                <div class="col-sm-6">
                    <v-text-field dense outlined hide-details="auto" label="GRUPO SANGUINEO" v-model="form.grupo_sanguineo"
                        :error="form.errors.has('grupo_sanguineo')"
                        :error-messages="form.errors.get('grupo_sanguineo')"></v-text-field>
                </div>
                <div class="col-12">
                    <v-textarea dense outlined hide-details="auto" label="OBSERVACIONES" rows="2"
                        v-model="form.grupo_sanguineo" :error="form.errors.has('grupo_sanguineo')"
                        :error-messages="form.errors.get('grupo_sanguineo')"></v-textarea>
                </div>
            </div>
        </template>
    </c-resource-form>
</template>
<script>
import { mapGetters, mapActions } from "vuex";
export default {
    props: { apiResource: { type: String } },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SOLICITUD SALA OPERACIÓN",
        dialog: true,
        dialogWidth: "60rem",
        metaService: "getMetaCRUDSolicitudSalaOpe", //si es null no hace request
        meta: [],
        camas: [],
        action: "create",
        form: new Form({
            id: null,
            usuario_id: null,
            atencion_id: null,
            paciente_id: null,
            especialista_id: null,
            asistente_id: null,
            servicio_id: null,
            tipo_edad_id: null,
            solicitud_hosp_id: null,
            IdSiaSis: null,
            edad: null,
            tipo_solicitud: null,
            tiempo_operatorio: null,
            fecha_estimada_qx: null,
            hemoglobina: null,
            grupo_sanguineo: null,

            diagnosticos: [],
            observacion: null,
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
            SIS: null,
        }),
        RespHeaders: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
    }),
    computed: {
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
        readonly_edit() {
            return this.action === "edit";
        },
        serv_dest() {
            if (this.meta.servicios) {
                return this.meta.servicios.filter(x => [2, 3, 4].includes(x.IdTipoServicio));
            }
            return [];
        }
    },
    created() {
        this.getMeta();
    },
    methods: {
        ...mapActions({
            fetchCQXCommon: "cqx/config/FETCH_TO_COMMON",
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
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            await this.getMeta();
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
        async getMeta() {
            if (!this.metaService) return;
            if (this.meta.length != 0) return;
            const { data } = await this.fetchCQXCommon(this.metaService);
            this.meta = data;
        },
        async submit(data) {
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
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                }

                this.$emit("submited", data);
                this.closeForm();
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
    },
};
</script>

<style></style>

<template>
    <c-resource-form :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="loading" :saving="saving"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:titleappend> </template>
        <template v-slot:body>
            <div class="row">
                <div class="col-sm-3">
                    <search-nro-cuenta :error="form.errors.has('atencion_id')"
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
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="DIRECCIÓN (PACIENTE)"
                        v-model="paciente.DireccionDomicilio" readonly :error="form.errors.has('tomo_prueba_id')"
                        :error-messages="form.errors.get('tomo_prueba_id')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined readonly hide-details="auto" label="EDAD" v-model="form.edad_text"
                        :error="form.errors.has('edad')" :error-messages="form.errors.get('edad')"></v-text-field>
                </div>
                <div class="col-6">
                    <v-autocomplete dense outlined hide-details="auto" label="Servicio" :readonly="readonly"
                        v-model="form.servicio_id" :items="meta.servicios" :error="form.errors.has('servicio_id')"
                        :error-messages="form.errors.get('servicio_id')"></v-autocomplete>
                </div>

                <div class="col-sm-3">
                    <v-autocomplete dense outlined hide-details="auto" label="CAMA" v-model="form.cama_id" :items="camas"
                        item-value="IdCama" :error="form.errors.has('cama_id')"
                        :error-messages="form.errors.get('cama_id')"></v-autocomplete>
                    <!-- <v-text-field dense outlined hide-details="auto" label="CAMA" v-model="form.cama"
                        :error="form.errors.has('cama')" :error-messages="form.errors.get('cama')"></v-text-field> -->
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA (HOSPITALIZACIÓN)"
                        v-model="form.fecha_hospitalizacion" :error="form.errors.has('fecha_hospitalizacion')"
                        :error-messages="form.errors.get('fecha_hospitalizacion')"></v-text-field>
                </div>
                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="time" label="HORA (HOSPITALIZACIÓN)"
                        v-model="form.hora_hospitalizacion" :error="form.errors.has('hora_hospitalizacion')"
                        :error-messages="form.errors.get('hora_hospitalizacion')"></v-text-field>
                </div>

                <div class="col-sm-4">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA (CIRUGÍA)"
                        v-model="form.fecha_estimada_qx" :error="form.errors.has('fecha_estimada_qx')"
                        :error-messages="form.errors.get('fecha_estimada_qx')"></v-text-field>
                </div>
                <div class="col-sm-3">
                    <v-text-field dense outlined hide-details="auto" label="TELEFONO (APODERADO)"
                        v-model="form.telefono_apoderado" :error="form.errors.has('telefono_apoderado')"
                        :error-messages="form.errors.get('telefono_apoderado')"></v-text-field>
                </div>
                <div class="col-sm-9">
                    <v-text-field dense outlined hide-details="auto" label="APELLIDOS Y NOMBRES (APODERADO)"
                        v-model="form.apoderado" :error="form.errors.has('apoderado')"
                        :error-messages="form.errors.get('apoderado')"></v-text-field>
                </div>
                <div class="col-6">
                    <search-diagnostico @selected="cargaDiagnostico($event)"></search-diagnostico>
                </div>
                <div class="col-12">
                    <c-slim-data-table :respHeaders.sync="RespHeaders" :items="form.diagnosticos"></c-slim-data-table>
                </div>
                <div v-if="form.errors.has('diagnosticos')" class="col-12">
                    <span class="red--text">*{{ form.errors.get("diagnosticos") }}</span>
                </div>
            </div>
        </template>
    </c-resource-form>
</template>
<script>
import CSlimDataTable from "../../../../../../../../resources/js/components/common/CSlimDataTable.vue";
import SearchNroCuenta from "../../../../../../../../resources/js/components/common/SearchNroCuenta.vue";
import { mapGetters, mapActions } from "vuex";
//import FormItemExamenesPreDonacion from './FormItemExamenLab.vue';
export default {
    props: { apiResource: { type: String } },
    components: { SearchNroCuenta, CSlimDataTable },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SOLICITUD DE HOSPITALIZACIÓN",
        dialog: false,
        dialogWidth: "60rem",
        metaService: "getMetaCRUDOrdenHosp", //si es null no hace request
        meta: [],
        camas: [],
        loading: false,
        saving: false,
        item: null,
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
        atencion: new Form({
            IdAtencion: null,
            FechaAtencion: null,
            NroAtencion: null,
            IdPaciente: null,
            ApellidosNombres: null,
        }),
        RespHeaders: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
    }),
    computed: {
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
    },
    created() {
        this.getMeta();
    },
    methods: {
        ...mapActions({
            fetchHospCommon: "hosp/config/FETCH_TO_COMMON",
        }),
        cleanForm() {
            this.form.clear();
            this.paciente.clear();
            this.atencion.clear();
            this.form.reset();
            this.paciente.reset();
            this.atencion.reset();
            this.$refs.nroCuentaRef.limpiarInput();
        },
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            await this.getMeta();
            await this.getCamasDisponibles();
            this.action = data.action;
            this.dialog = true;
            if (data.item) {
                this.item = data.item.examenPreDonacion;
                this.form.innerAssignForm(this.item);
            }
        },
        async getMeta() {
            if (!this.metaService) return;
            if (this.meta.length != 0) return;
            const { data } = await this.fetchHospCommon(this.metaService);
            this.meta = data;
        },
        async getCamasDisponibles() {
            const { data } = await this.fetchHospCommon("getCamasDisponibles");
            this.camas = data;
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
            this.dialog = false;
            this.cleanForm();
        },
        handleAtencion(data) {
            this.paciente.innerAssignForm(data.paciente);
            this.atencion.innerAssignForm(data.atencion);
            this.form.servicio_id = data.atencion.IdServicioIngreso;
            this.form.atencion_id = data.atencion.IdAtencion;
            this.form.tipo_edad_id = data.paciente.IdTipoEdad;
            this.form.edad = data.paciente.Edad;
            this.form.edad_text = this.paciente.Edad + " " + this.paciente.TipoEdad;
            this.form.paciente_id = data.paciente.IdPaciente;
        },
        cargaDiagnostico(data) {
            let temp = {
                IdDiagnostico: data.IdDiagnostico,
                CodigoCIE10: data.CodigoCIE10,
                Descripcion: data.Descripcion,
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
            this.atencion.clear();
            this.atencion.reset();
        },
    },
};
</script>

<style></style>

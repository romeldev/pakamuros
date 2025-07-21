<template>
    <c-resource-form :icon="icon" :title="title" :showReqMssg="false" :dialogWidth="dialogWidth" :loading="loading" :saving="form.busy"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit"
        :fullscreen="$vuetify.breakpoint.smAndDown">
        <template v-slot:titleappend> </template>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="12" sm="3">
                    <AtencionField ref="nroCuentaRef" clearable disabledSearched v-model="form.IdCuenta"
                        @handleItem="handleCuenta" :readonly="action != 'create'" apiUrl="/cqx/common"
                        service="getAtencionesSSOP" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1"
                        :loading="form.busy" :error="form.errors.has('AtencionId')"
                        :error-messages="form.errors.get('AtencionId')" @keydown:enter="searchCuenta()"
                        @click:clear="cleared()">
                    </AtencionField>
                </v-col>
                <v-col cols="12" sm="9">
                    <v-text-field dense outlined hide-details="auto" label="Apellidos y Nombres (Paciente)"
                        v-model="form.ApellidosNombres" readonly>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined hide-details="auto" label="N° Historia Clínica"
                        v-model="form.NroDocumento" readonly>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined hide-details="auto" label="Sexo" v-model="form.Sexo" readonly>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="5">
                    <v-text-field dense outlined hide-details="auto" label="Financiamiento"
                        v-model="form.FuenteFinanciamiento" readonly>
                    </v-text-field>
                </v-col>
                <!--v-col cols="12" sm="9">
                    <v-text-field dense outlined hide-details="auto" label="Dirección (Paciente)"
                        v-model="form.DireccionDomicilio" readonly>
                    </v-text-field>
                </v-col-->
                <!-- <v-col cols="12" sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="Edad" v-model="form.EdadText"
                        :error="form.errors.has('Edad')" :error-messages="form.errors.get('Edad')"></v-text-field>
                </v-col> -->
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined readonly hide-details="auto" label="Edad" v-model="form.EdadText"
                        :error="form.errors.has('Edad')" :error-messages="form.errors.get('Edad')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-autocomplete dense outlined hide-details="auto" label="Consultorio Origen"
                        :readonly="readonly || readonly_edit" v-model="form.ServicioId" :items="servicios"
                        :error="form.errors.has('ServicioId')" :error-messages="form.errors.get('ServicioId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" sm="5">
                    <v-autocomplete dense outlined hide-details="auto" label="Consultorio Destino"
                        v-model="form.ServDestId" :items="serv_dest" :error="form.errors.has('ServDestId')"
                        :error-messages="form.errors.get('ServDestId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field dense outlined hide-details="auto" type="date" label="Fecha (Hospitalización)"
                        v-model="form.FechaHospitalizacion" :error="form.errors.has('FechaHospitalizacion')"
                        :error-messages="form.errors.get('FechaHospitalizacion')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field dense outlined hide-details="auto" type="time" label="Hora (Hospitalización)"
                        v-model="form.HoraHospitalizacion" :error="form.errors.has('HoraHospitalizacion')"
                        :error-messages="form.errors.get('HoraHospitalizacion')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field dense outlined hide-details="auto" type="date" label="Fecha (Cirugía)"
                        v-model="form.FechaEstimadaQx" :error="form.errors.has('FechaEstimadaQx')"
                        :error-messages="form.errors.get('FechaEstimadaQx')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="3" md="3">
                    <v-text-field dense outlined hide-details="auto" label="Teléfono (Apoderado)"
                        v-model="form.TelefonoApoderado" :error="form.errors.has('TelefonoApoderado')"
                        :error-messages="form.errors.get('TelefonoApoderado')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="9" md="12">
                    <v-text-field dense outlined hide-details="auto" label="Apellidos y Nombres (Apoderado)"
                        v-model="form.Apoderado" :error="form.errors.has('Apoderado')"
                        :error-messages="form.errors.get('Apoderado')">
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <!-- <v-card outlined> -->
                    <!-- <v-card-subtitle class="d-flex py-2"> -->
                    <!-- <b class="mt-1">DIAGNOSTICOS</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        @click="addDiagnostico()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                    <span>NUEVO DIAGNOSTICO</span>
                                    </v-tooltip> -->
                        <!-- <v-col cols="12"> -->
                            <div class="mb-6">
                                <Diagnosticos :form="form" formKey="Diagnosticos" :readonly="readonly" />
                                <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"></div>
                            </div>
                        <!-- </v-col> -->
                    <!-- <v-spacer></v-spacer> -->
                    <!-- </v-card-subtitle> -->
                    <!-- <v-data-table dense :headers="RespHeaders" :items-per-page="-1" :items="form.Diagnosticos"
                            :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectDiagnostico v-model="item.Descripcion" :ref="`diagnostico${index}`"
                                        :readonly="readonly" @click:item="handleDiagnostico($event, index)"
                                        @click:clear="clearDiagnostico(index)" :search="isNull(item.IdDiagnostico)"
                                        :error-messages="form.errors.get(`Diagnosticos.${index}.IdDiagnostico`)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmDiagnostico(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table> -->
                    <!-- <v-alert v-if="form.errors.has('Diagnosticos')" dense type="error" outlined>
                            {{ form.errors.get('Diagnosticos') }}
                        </v-alert> -->
                    <!-- </v-card> -->
                </v-col>
            </v-row>
        </template>
        <template #actionsprependspacer>
            <v-btn color="primary" @click="print" :disabled="!form.id">
                <v-icon>mdi-printer</v-icon>
                <span>IMPRIMIR</span>
            </v-btn>
            <v-btn color="warning" @click="openSSOP" :disabled="!(form.id && !isNull(form.FechaEstimadaQx))">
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
import Diagnosticos from "@moduleCQX/components/SSOP/components/Diagnosticos.vue"

export default {
    components: {
        SSOPForm,
        Diagnosticos
    },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SOLICITUD DE HOSPITALIZACIÓN",
        apiResource: "/hospitalizacion/solicitud",
        dialog: false,
        dialogWidth: "60rem",
        metaService: "getMetaCRUDOrdenHosp", //si es null no hace request
        camas: [],
        loading: false,
        action: "create",
        form: new Form({
            id: null,
            IdCuenta: null,
            AtencionId: null,
            PacienteId: null,
            EspecialistaId: null,
            ServicioId: null,
            TipoEdadId: null,
            Edad: null,
            EdadText: null,
            FechaHospitalizacion: null,
            HoraHospitalizacion: null,
            FechaEstimadaQx: null,
            Apoderado: null,
            TelefonoApoderado: null,
            CamaId: null,
            ServDestId: null,
            Diagnosticos: [],
            Observacion: null,
            //aditional
            ApellidosNombres: null,
            NroDocumento: null,
            TipoDocumento: null,
            DireccionDomicilio: null,
            Sexo: null,
            Procedimientos: [],
            FuenteFinanciamiento: null,
        }),
        RespHeaders: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "Acciones", value: "actions", sortable: false, width: "5rem" },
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
            this.form.reset();
        },
        /*print() {
            window.open(`${this.apiResource}/print/${this.form.id}`, "_blank");
        },*/
        print(solicitud, type) {
            window.open(`/reporte/solicitud-hosp/${this.form.id}`, '_blank')
        },
        async openForm({ action = "create", item = null }) {
            this.form.clear();
            this.form.reset();
            this.action = action;
            this.dialog = true;
            // await this.getCamasDisponibles();
            if (item) {
                this.$nextTick(() => {
                    this.form.innerAssignForm(item);
                });
            }
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.nroCuentaRef.searched) return;
            this.form.busy = true;
            await this.$refs.nroCuentaRef.search();
            this.form.busy = false;
        },
        handleCuenta(data) {
            // console.log(data);
            this.form.IdCuenta = data.IdCuenta;
            this.form.AtencionId = data.IdAtencion;
            this.form.PacienteId = data.IdPaciente;
            this.form.ApellidosNombres = data.ApellidosNombres;
            this.form.ServicioId = data.IdServicioIngreso;
            this.form.AtencionId = data.IdAtencion;
            this.form.TipoEdadId = data.IdTipoEdad;
            this.form.Edad = data.Edad;
            this.form.EdadText = data.EdadText;
            this.form.TipoDocumento = data.TipoDocumento;
            this.form.NroDocumento = data.NroDocumento;
            this.form.DireccionDomicilio = data.DireccionDomicilio;
            this.form.FuenteFinanciamiento = data.FuenteFinanciamiento;
            this.form.Sexo = data.Sexo;
            if (data.Diagnosticos && Array.isArray(data.Diagnosticos)) {
                this.form.Diagnosticos = data.Diagnosticos.map(item => ({
                    IdDiagnostico: item.IdDiagnostico,
                    CodigoCIE10: item.Codigo,
                    // CORREGIR: Usar 'Diagnostico' en lugar de 'Descripcion'
                    Descripcion: item.Diagnostico // Asegúrate que el campo se llama 'Diagnostico'
                }));
            } else {
                this.form.Diagnosticos = [];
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
                    `${this.apiResource}`,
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
        handleDiagnostico({ item }) {
            if (this.form.Diagnosticos.find((x) => x.CodigoCIE10 == item.Codigo))
                return;
            let temp = {
                IdDiagnostico: item.IdDiagnostico,
                CodigoCIE10: item.Codigo,
                Descripcion: item.Descripcion,
            };
            this.form.Diagnosticos.push(temp);
        },
        removeItem(index) {
            this.form.Diagnosticos.splice(index, 1);
        },
        cleared() {
            this.form.clear();
            this.form.reset();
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
            this.form.Diagnosticos[index].Descripcion = null;
        },
        addDiagnostico() {
            let total = this.form.Diagnosticos.length;
            this.form.Diagnosticos.push({
                IdDiagnostico: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusDiagnostico(total);
        },
        handleDiagnostico(item, idx) {
            //prevent duplicate
            if (this.form.Diagnosticos.find((x) => x.CodigoCIE10 == item.CodigoCIE10))
                return;
            this.form.Diagnosticos[idx].CodigoCIE10 = item.CodigoCIE10;
            this.form.Diagnosticos[idx].Descripcion = item.Descripcion;
            this.form.Diagnosticos[idx].IdDiagnostico = item.IdDiagnostico;
            this.form.Diagnosticos[idx].New = true;
            this.addDiagnostico();
        },
        rmDiagnostico(index) {
            this.form.Diagnosticos.splice(index, 1);
        },
        clearDiagnostico(index) {
            this.form.Diagnosticos[index].IdDiagnostico = null;
            this.form.Diagnosticos[index].CodigoCIE10 = null;
            this.form.Diagnosticos[index].Descripcion = null;
        },
    },
};
</script>

<style></style>

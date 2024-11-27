<template>
    <v-card elevation="0">
        <v-card-title>
            <c-basic-filters iconTag="gif-cita" textTag="SOLICITUD DE HOSPITALIZACIÓN" :form.sync="filters" filtros :resource="apiResource" :donwload.sync="donwload" :pdf="false"
                :excel="false" create @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
                @crudClicked="$refs.frmRef.openForm($event)">
                <template v-slot:title> SOLICITUD DE HOSPITALIZACIÓN </template>
                <template slot="filters">
                    <div class="col-md-4 col-lg-2">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.don_mdl_don.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.don_mdl_don.openModal()">
                        </v-text-field>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <v-autocomplete hide-details dense outlined clearable :items="medicos" item-value="IdEmpleado"
                            v-model="filters.user_id" label="Especialista"></v-autocomplete>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_origen_id" label="Servicio Origen"></v-autocomplete>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_destino_id" label="Servicio Destino"></v-autocomplete>
                    </div>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text class="py-1">
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" :donwload.sync="donwload"
                ref="seleccionfiltersref">

                <template slot="paciente_text" slot-scope="{ item }">
                    {{ item.paciente_text | capitalize}}
                </template>

                <template slot="servicio_text" slot-scope="{ item }">
                    {{ item.servicio_text | capitalize}}
                </template>

                <template slot="serv_dest_text" slot-scope="{ item }">
                    {{ item.serv_dest_text | capitalize}}
                </template>

                <template slot="especialista_text" slot-scope="{ item }">
                    {{ item.especialista_text | capitalize}}
                </template>

                <template slot="apoderado" slot-scope="{ item }">
                    {{ item.apoderado | capitalize}}
                </template>

                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
                                ACCIONES
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item v-if="barItem('KH.OH', 'Modificar')"
                                @click="$refs.frmRef.openForm({ action: 'edit', item: item })">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                                    EDITAR
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="barItem('SalaOp', 'Agregar')" @click="openSalaOpeForm(item)">
                                <v-list-item-action style="margin-right:1px!important;">
                                    <img :src="$imgIcon('img-sala-de-operaciones')" width="16" height="16" />
                                </v-list-item-action>
                                <v-list-item-title class="error--text">
                                    SOLICITAR SALA OPERACION
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    GENERAR SOLICITUD
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="barItem('KH.OH', 'Eliminar')"
                                @click="$refs.frmRef.openForm({ action: 'delete', item: item })">
                                <v-list-item-title class="error--text">
                                    <v-icon left x-small color="error"> mdi-trash-can-outline </v-icon>
                                    ELIMINAR
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </c-simple-data-table>
        </v-card-text>
        <c-modal-paciente ref="don_mdl_don" @selected="cargarPaciente($event)"></c-modal-paciente>
        <SolicitudHospForm :apiResource="apiResource" @submited="$refs.seleccionfiltersref.getRecordsByFilter()"
            ref="frmRef"></SolicitudHospForm>
        <SSOPForm ref="frmSalaOpeRef"></SSOPForm>
    </v-card>
</template>

<script>
import SolicitudHospForm from "./SolicitudHospForm.vue";
import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
import { mapState, mapGetters } from "vuex";
export default {
    components: { SolicitudHospForm, SSOPForm },
    data: () => ({
        donwload: false,
        apiResource: "hospitalizacion/solicitud",
        headers: [],
        filters: {
            period: "between_dates",
            tipo_periodo: "fecha_admision",
            date_start: Moment().format("YYYY-MM-DD"),
            time_start: null,
            date_end: Moment().endOf("month").format("YYYY-MM-DD"),
            time_end: null,
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            paciente_id: null,
            tipo_servicio_id: null,
            tipo_alta_id: null,
            user_id: null,
            srv_origen_id: null,
            srv_destino_id: null,
        },
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
        }),
        tipos_periodos: [
            {
                value: "fecha_admision",
                text: "Fecha Admisión",
            },
            {
                value: "fecha_registro",
                text: "Fecha Registro",
            },
        ],
    }),
    computed: {
        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
        }),
        ...mapGetters({
            meta: "hosp/config/GET_META_ORDEN",
            userId: "GET_USER_ID"
        }),
    },
    async mounted() {
        if (this.inArray(this.medicos, this.userId, 'IdEmpleado')) {
            this.filters.user_id = this.userId;
        }
        this.headers = [
            {
                text: "N° Cuenta",
                align: "start",
                sortable: false,
                value: "atencion_id",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "paciente_text",
            },
            {
                text: "Servicio Origen",
                align: "start",
                sortable: false,
                value: "servicio_text",
            },
            {
                text: "Servicio Destino",
                align: "start",
                sortable: false,
                value: "serv_dest_text",
            },
            {
                text: "Especialista",
                align: "start",
                sortable: false,
                value: "especialista_text",
            },
            {
                text: "Fecha Hospitalización",
                align: "start",
                sortable: false,
                value: "hosp_date",
            },
            {
                text: "Fecha Cirugía",
                align: "start",
                sortable: false,
                value: "fecha_estimada_qx",
            },
            {
                text: "N° Solicitud Sala Operación",
                align: "start",
                sortable: false,
                value: "solSalaOpeCount",
            },
            {
                text: "Apoderado",
                align: "start",
                sortable: false,
                value: "apoderado",
            },
            {
                text: "Teléfono Apoderado",
                align: "start",
                sortable: false,
                value: "telefono_apoderado",
            },
            {
                text: "Fecha Registro",
                align: "start",
                sortable: false,
                value: "created_at",
            },
            {
                text: "",
                align: "start",
                sortable: false,
                value: "actions",
                width: "5",
            },
        ];
    },
    methods: {
        print(solicitud) {
            window.open(`/${this.apiResource}/print/${solicitud.id}`, "_blank");
        },
        clearPaciente() {
            this.paciente.clear();
            this.paciente.reset();
            this.filters.paciente_id = null;
        },
        cargarPaciente(value) {
            if (value.IdPaciente) {
                this.paciente.fillForce(value);
                this.filters.paciente_id = value.IdPaciente;
            }
        },
        openSalaOpeForm(item) {
            let tmp = Object.assign({}, item);
            tmp.solicitud_hosp_id = tmp.id;
            delete tmp.id;
            this.$refs.frmSalaOpeRef.openForm({ hosp: tmp })
        },
    },
};
</script>

<style></style>

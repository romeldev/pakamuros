<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter v-model="filters.SeeMore" :iconTag="icon" :textTag="title"
                @click:search="$refs.dataTable.getRecords()" @click:clean="clearForm()" filter clearable crud
                @click:create="$refs.frmRef.openForm({})">
                <template #body.append>
                    <v-col cols="12" md="2">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.mdlPacienteRef.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.mdlPacienteRef.openModal()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete hide-details dense outlined clearable :items="medicos" item-value="IdEmpleado"
                            v-model="filters.user_id" label="Especialista">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_origen_id" label="Servicio Origen"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_destino_id" label="Servicio Destino"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="filters.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="filters.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text class="py-1">
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="filters">
                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize }}
                </template>

                <template slot="Servicio" slot-scope="{ item }">
                    {{ item.Servicio | capitalize }}
                </template>

                <template slot="ServDest" slot-scope="{ item }">
                    {{ item.ServDest | capitalize }}
                </template>

                <template slot="Especialista" slot-scope="{ item }">
                    {{ item.Especialista | capitalize }}
                </template>

                <template slot="Apoderado" slot-scope="{ item }">
                    {{ item.Apoderado | capitalize }}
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
            </CDataTable>
        </v-card-text>
        <c-modal-paciente ref="don_mdl_don" @selected="cargarPaciente($event)"></c-modal-paciente>
        <SolicitudHospForm :apiResource="apiResource" @submited="$refs.dataTable.getRecords()"
            ref="frmRef">
        </SolicitudHospForm>
        <SSOPForm ref="frmSalaOpeRef"></SSOPForm>
    </v-card>
</template>

<script>
import SolicitudHospForm from "./SolicitudHospForm.vue";
import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
import { mapState, mapGetters } from "vuex";
import moment from 'moment';
export default {
    components: { SolicitudHospForm, SSOPForm },
    data: () => ({
        icon: "gif-cita",
        title: "SOLICITUD DE HOSPITALIZACIÓN",
        donwload: false,
        apiResource: "/hospitalizacion/solicitud",
        filters: new Form({
            fechaInicio: moment().format('YYYY-MM-DD'),
            fechaFin: moment().endOf('month').format('YYYY-MM-DD'),
            paciente_id: null,
            tipo_servicio_id: null,
            tipo_alta_id: null,
            user_id: null,
            srv_origen_id: null,
            srv_destino_id: null,
            SeeMore: true,
        }),
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
        }),
        tipos_periodos: [
            { value: "fecha_admision", text: "Fecha Admisión", },
            { value: "fecha_registro", text: "Fecha Registro" },
        ],
        headers: [
            { text: "N° Cuenta", value: "AtencionId", },
            { text: "Paciente", value: "Paciente", },
            { text: "Servicio Origen", value: "Servicio", },
            { text: "Servicio Destino", value: "ServDest", },
            { text: "Especialista", value: "Especialista", },
            { text: "Fecha Hospitalización", value: "HospDate", },
            { text: "Fecha Cirugía", value: "FechaEstimadaQx", },
            { text: "N° Solicitud Sala Operación", value: "SolSalaOpeCount", },
            { text: "Apoderado", value: "Apoderado", },
            { text: "Teléfono Apoderado", value: "TelefonoApoderado", },
            { text: "Fecha Registro", value: "CreatedAt", },
            { text: "", value: "actions", width: "5", },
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
    },
    methods: {
        print(solicitud) {
            window.open(`${this.apiResource}/print/${solicitud.id}`, "_blank");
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
        clearForm() {
            this.filters.clear();
            this.filters.reset();
            this.clearPaciente();
            this.$refs.dataTable.getRecords();
        },
        getData() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>

<style></style>

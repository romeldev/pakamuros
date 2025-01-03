<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter v-model="filters.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud @click:create="$emit('click:crud', {})">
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
                            v-model="filters.srv_origen_id" label="Servicio Origen">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio Qx" type="date" v-model="filters.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin Qx" type="date" v-model="filters.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-select hide-details dense outlined :items="OrderOpts" v-model="filters.OrderBy"
                            @change="getData()" label="Ordenar por">
                        </v-select>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text>
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="filters">
                <template slot="paciente_text" slot-scope="{ item }">
                    {{ item.paciente_text | capitalize }}
                </template>

                <template slot="servicio_text" slot-scope="{ item }">
                    {{ item.servicio_text | capitalize }}
                </template>

                <template slot="especialista_text" slot-scope="{ item }">
                    {{ item.especialista_text | capitalize }}
                </template>

                <template slot="tipoSolicitud" slot-scope="{ item }">
                    <v-chip
                        :color="item.es_emergencia === null ? 'warning' : (item.es_emergencia ? 'error' : 'success')"
                        text x-small>
                        {{ item.tipoSolicitud }}
                    </v-chip>
                </template>
                <template slot="estado" slot-scope="{ item }">
                    <CStateV2 :values="item.estado" small></CStateV2>
                </template>
                <template slot="fecha_estimada_qx" slot-scope="{ item }">
                    {{ $moment(item.fecha_estimada_qx, "YYYY-MM-DD").format("DD/MM/YYYY") }}
                </template>
                <template slot="created_at" slot-scope="{ item }">
                    {{ $moment(item.created_at, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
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
                            <v-list-item v-if="barItem('SalaOp', 'Modificar')"
                                @click="$emit('click:crud', { action: 'edit', item: item })">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                                    EDITAR
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    GENERAR SOLICITUD
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item, 'consentimiento')">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="primary"> mdi-printer </v-icon>
                                    GENERAR CONSENTIMIENTO
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="barItem('SalaOp', 'Eliminar')"
                                @click="$emit('click:crud', { action: 'delete', item: item })">
                                <v-list-item-title class="error--text">
                                    <v-icon left x-small color="error"> mdi-trash-can-outline </v-icon>
                                    ELIMINAR
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CDataTable>
            <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
        </v-card-text>
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapGetters } from "vuex";
export default {
    data: () => ({
        icon: "gif-cita",
        title: "SOLICITUD SALA DE OPERACIÓN",
        permissions: "CqxSalaOp",
        apiResource: "/cqx/sop/solicitud",
        headers: [],
        filters: {
            fechaInicio: moment().format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            user_id: null,
            srv_origen_id: null,
            paciente_id: null,
            OrderBy: 'FechaEstimadaQxAsc',
            SeeMore: true,
        },
        paciente: {},
        OrderOpts: [
            { text: "Fecha Cirugía ASC", value: "FechaEstimadaQxAsc" },
            { text: "Fecha Cirugía DESC", value: "FechaEstimadaQxDesc" },
            { text: "Fecha Registro ASC", value: "FechaCreacionAsc" },
            { text: "Fecha Registro DESC", value: "FechaCreacionDesc" },
        ],
    }),
    computed: {
        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
        }),
        ...mapGetters({
            userId: "GET_USER_ID"
        }),
    },
    created() {
        if (this.inArray(this.medicos, this.userId, 'IdEmpleado')) {
            this.filters.user_id = this.userId;
        }
        this.headers = [
            { text: "N° Cuenta", value: "IdCuentaAtencion", },
            { text: "Paciente", value: "paciente_text", },
            { text: "Serv.Origen", value: "servicio_text", },
            { text: "Tipo", value: "tipoSolicitud", },
            { text: "Cirujano", value: "especialista_text", },
            { text: "F.Cirugía", value: "fecha_estimada_qx", },
            { text: "Reg.", value: "created_at", },
            // { text: "Estado", value: "estado", },
            { text: "", value: "actions", width: "5", },
        ];
    },
    methods: {
        getData() {
            this.$refs.dataTable.getRecords();
        },
        print(item, type) {
            window.open(`${this.apiResource}/print/${item.id}?tipo=${type}`, "_blank");
        },
        handlePaciente(paciente) {
            this.paciente = paciente;
            this.filters.paciente_id = paciente.IdPaciente;
        },
        clearPaciente() {
            this.paciente = {};
            this.filters.paciente_id = null;
        },
    }
}
</script>

<style></style>

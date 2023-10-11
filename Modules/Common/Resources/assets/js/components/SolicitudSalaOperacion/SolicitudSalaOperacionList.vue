<template>
    <v-card elevation="0">
        <v-card-title>
            <c-basic-filters :form.sync="filters" :resource="apiResource" :pdf="false" :excel="false" create
                @clicked="$refs.seleccionfiltersref.getRecordsByFilter()" @crudClicked="$refs.frmRef.openForm($event)">
                <template v-slot:title> SOLICITUD SALA DE OPERACION </template>
                <template slot="filters">
                    <div class="col-md-4 col-lg-2">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.mdlPacienteRef.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.mdlPacienteRef.openModal()"></v-text-field>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <v-autocomplete hide-details dense outlined clearable :items="medicos" item-value="IdEmpleado"
                            v-model="filters.user_id" label="Especialista"></v-autocomplete>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_origen_id" label="Serv.Origen"></v-autocomplete>
                    </div>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text>
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" ref="seleccionfiltersref">
                <template slot="tipoSolicitud" slot-scope="{ item }">
                    <v-chip :color="item.es_emergencia === null ? 'warning' : (item.es_emergencia ? 'error' : 'success')" text x-small>
                        {{ item.tipoSolicitud }}
                    </v-chip>
                </template>
                <template slot="estado" slot-scope="{ item }">
                    <CStateV2 :values="item.estado" small></CStateV2>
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
                                @click="$refs.frmRef.openForm({ action: 'edit', item: item })">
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
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
        <SolicitudSalaOperacionForm :apiResource="apiResource" @submited="$refs.seleccionfiltersref.getRecordsByFilter()"
            ref="frmRef"></SolicitudSalaOperacionForm>
    </v-card>
</template>

<script>
import SolicitudSalaOperacionForm from "./SolicitudSalaOperacionForm.vue";
import { mapState, mapGetters } from "vuex";
export default {
    components: {
        SolicitudSalaOperacionForm,
    },
    data: () => ({
        apiResource: "cqx/sop/solicitud",
        headers: [],
        filters: {
            period: "between_dates",
            date_start: Moment().format("YYYY-MM-DD"),
            date_end: Moment().endOf("month").format("YYYY-MM-DD"),
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            user_id: null,
            srv_origen_id: null,
            paciente_id: null,
        },
        paciente: {},
    }),
    computed:{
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
            {
                text: "N° Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "paciente_text",
            },
            {
                text: "Serv.Origen",
                align: "start",
                sortable: false,
                value: "servicio_text",
            },
            {
                text: "Tipo",
                align: "start",
                sortable: false,
                value: "tipoSolicitud",
            },
            {
                text: "Cirujano",
                align: "start",
                sortable: false,
                value: "especialista_text",
            },
            {
                text: "F.Cirugía",
                align: "start",
                sortable: false,
                value: "fecha_estimada_qx",
            },
            {
                text: "Reg.",
                align: "start",
                sortable: false,
                value: "created_at",
            },
            {
                text: "Estado",
                align: "start",
                sortable: false,
                value: "estado",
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
        print(item, type) {
            window.open(`/${this.apiResource}/print/${item.id}?tipo=${type}`, "_blank");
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

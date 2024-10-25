<template>
    <v-card elevation="0" class="py-2">
        <v-card-title>
            <c-basic-filters :form.sync="filters" :resource="apiResource" :pdf="false" :excel="false" create
                @clicked="getData()" @crudClicked="$emit('click:crud', {})">
                <template v-slot:title> Solicitud Sala de Operación </template>
                <template slot="filters">
                    <v-col cols="12" sm="4">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.mdlPacienteRef.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.mdlPacienteRef.openModal()"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-autocomplete hide-details dense outlined clearable :items="medicos" item-value="IdEmpleado"
                            v-model="filters.user_id" label="Especialista"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-autocomplete hide-details dense outlined clearable :items="servicios"
                            v-model="filters.srv_origen_id" label="Consultorio Origen"></v-autocomplete>
                    </v-col>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text>
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" ref="seleccionfiltersref">
                <template slot="paciente_text" slot-scope="{ item }">
                    {{ item.paciente_text | capitalize}}
                </template>

                <template slot="servicio_text" slot-scope="{ item }">
                    {{ item.servicio_text | capitalize}}
                </template>

                <template slot="especialista_text" slot-scope="{ item }">
                    {{ item.especialista_text | capitalize}}
                </template>

                <template slot="tipoSolicitud" slot-scope="{ item }">
                    <v-chip :color="item.es_emergencia === null ? 'warning' : (item.es_emergencia ? 'error' : 'success')"
                        text x-small>
                        {{ item.tipoSolicitud }}
                    </v-chip>
                </template>
                <template slot="estado" slot-scope="{ item }">
                    <CStateV2 :values="item.estado" small></CStateV2>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" icon small>
                                <v-icon small>mdi-cog</v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item v-if="barItem('SalaOp', 'Modificar')"
                                @click="$emit('click:crud', { action: 'edit', item: item })">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="warning--text">
                                    <v-icon small class="warning--text" left>mdi-file-account</v-icon>
                                    Solicitud
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item, 'consentimiento')">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Consentimiento
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="barItem('SalaOp', 'Eliminar')"
                                @click="$emit('click:crud', { action: 'delete', item: item })">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </c-simple-data-table>
        </v-card-text>
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from "vuex";
export default {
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
            { text: "N° Cuenta", value: "IdCuentaAtencion", width: "5", align: 'center'},
            { text: "Paciente", value: "paciente_text", },
            { text: "Consultorio Origen", value: "servicio_text", },
            { text: "Tipo", value: "tipoSolicitud", align: 'center'},
            { text: "Profesional de la Salud", value: "especialista_text", },
            { text: "F. Cirugía", value: "fecha_estimada_qx", align: 'center'},
            { text: "F. Registro", value: "created_at", align: 'center'},
            // { text: "Estado", value: "estado", },
            { text: "Acciones", value: "actions", width: "5", align: 'center'},
        ];
    },
    methods: {
        getData() {
            this.$refs.seleccionfiltersref.getRecordsByFilter();
        },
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

<template>
    <v-card elevation="0">
        <!-- <v-card-title> -->
        <!-- @click:create="$emit('click:crud', {})" -->
        <CDataFilterSOP v-model="filters.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
            @click:clean="clearForm()" filter clearable crud @click:crud="$emit('click:crud', $event)">
            <template #body.append>


                <v-col cols="12" md="4">
                    <v-text-field dense outlined clearable type="search" placeholder="Buscar filtro"
                        v-model="filters.BuscarTexto" hide-details="auto" @keyup.enter="getData()">
                        <template #prepend>

                            <v-select dense outlined
                                style="min-width: 200px; height: 40px; margin-bottom: 16px; transform: translateY(-8px);"
                                :items="filtros" placeholder="Filtro" v-model="filters.BuscarPor" hide-details="auto"
                                @search="getData()"></v-select>

                        </template>
                    </v-text-field>
                </v-col>
                <!-- <v-col cols="12" md="2">
                        <v-autocomplete hide-details dense outlined clearable :items="medicos" item-value="IdEmpleado"
                            v-model="filters.user_id" label="Especialista">
                        </v-autocomplete>
                    </v-col> -->
                <v-col cols="12" md="2">
                    <v-autocomplete hide-details dense outlined clearable :items="medicosActivos"
                        item-value="IdEmpleado" v-model="filters.user_id" label="Especialista">
                    </v-autocomplete>
                </v-col>

                <v-col cols="12" md="2">
                    <v-autocomplete hide-details dense outlined v-model="filters.emergencia" :items="tipo"
                        label="Tipo de Solicitud" item-text="tipoSolicitud" item-value="tipoSolicitud"
                        clearable></v-autocomplete>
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
                <v-col cols="2" sm="2" md="1" class="text-left">
                    <v-btn color="primary" @click="$emit('click:search')" fab small title="BUSCAR" :loading="loading">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
                <v-spacer></v-spacer>
            </template>
        </CDataFilterSOP>
        <!-- </v-card-title> -->
        <v-card-text>
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="filters">
                <template slot="IdCuentaAtencion" slot-scope="{ item }">
                    <div class="d-flex">
                        {{ item.IdCuentaAtencion }}
                        <v-icon color="firma" v-if="item.Firma.EstaFirmado">mdi-seal-variant</v-icon>
                        <BtnFormato title="Firmar Solicitud" :item="item" tipoReporte="SOLICITUD_SOP" pageSize="A5"
                            url="solicitud-sop" @submited=submited />
                    </div>
                </template>
                <template slot="paciente_text" slot-scope="{ item }">
                    {{ item.paciente_text | capitalize }}
                </template>

                <template slot="servicio_text" slot-scope="{ item }">
                    {{ item.servicio_text | capitalize }}
                </template>

                <template slot="especialista_text" slot-scope="{ item }">
                    {{ item.especialista_text | capitalize }}
                </template>

                <!-- <template slot="tipoSolicitud" slot-scope="{ item }">
                    <v-chip
                        :color="item.es_emergencia === null ? 'warning' : (item.es_emergencia ? 'error' : 'success')"
                        text x-small>
                        {{ item.tipoSolicitud }}
                    </v-chip>
                </template> -->
                <template slot="tipoSolicitud" slot-scope="{ item }">
                    <v-chip :color="getColor(item)" :text-color="getTextColor(item)" text x-small>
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
                <template slot="EstadoProgramacion" slot-scope="{ item }">
                    <!-- Si está programado (1) -->
                    <v-chip color="#4CAF50" text-color="white" v-if="item.EstadoProgramacion === 1" text x-small>
                        Programado
                    </v-chip>

                    <!-- Si está sin programar (0) -->
                    <v-chip color="#BDBDBD" text-color="white" v-else-if="item.EstadoProgramacion === 0" text x-small>
                        Sin programar
                    </v-chip>

                    <!-- Si está denegado (null o -1) -->
                    <v-chip color="warning" text-color="white" v-else text x-small :title="item.MotivoDenegado">
                        Denegado
                    </v-chip>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" small icon>
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item
                                v-if="barItem('SalaOp', 'Modificar') && !item.Firma?.IdDoc && item.EstadoProgramacion !== -1"
                                @click="$emit('click:crud', { action: 'edit', item: item })">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                                    EDITAR
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item
                                v-if="abrir(item) && item.EstadoProgramacion !== 1 && item.EstadoProgramacion !== -1 && !item.Firma?.IdDoc"
                                @click="updateStatus(item, 1)">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary">mdi-calendar-clock</v-icon>
                                    PROGRAMAR SOP
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="abrir(item) && !item.Firma?.IdDoc"
                                @click="$emit('click:crud', { action: 'check-form', item: item })">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary">mdi-format-list-checks</v-icon>
                                    CHECK LIST
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    IMPRIMIR SOLICITUD
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item, 'consentimiento')">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    GENERAR CONSENTIMIENTO
                                </v-list-item-title>
                            </v-list-item>
                            <!-- Condición para mostrar el ítem "Denegar SOP" -->
                            <v-list-item
                                v-if="abrir(item) && item.EstadoProgramacion !== 1 && item.EstadoProgramacion !== -1 && !item.Firma?.IdDoc"
                                @click="updateStatus(item, -1)">
                                <v-list-item-title class="error--text">
                                    <v-icon left x-small color="error">mdi-block-helper</v-icon>
                                    DENEGAR SOP
                                </v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item v-if="barItem('SalaOp', 'Eliminar') && !item.Firma?.IdDoc" -->
                            <v-list-item
                                v-if="barItem('SalaOp', 'Eliminar') && !item.Firma?.IdDoc && item.EstadoProgramacion !== 1 && item.EstadoProgramacion !== -1"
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
        <!--   <ProgramacionForm ref="RecibirSolicitudSOP" @submited="handleRecibirSolicitudSOP" /> -->
        <MotivoDenegar ref="MotivoDenegar" />
    </v-card>
</template>
<script>
import moment from 'moment';
import { mapState, mapGetters } from "vuex";
import BtnFormato from '../BtnFormato.vue';
/* import ProgramacionForm from '../Programacion/ProgramacionForm.vue'
 */import MotivoDenegar from './MotivoDenegar.vue'
import CDataFilterSOP from './CDataFilterSOP.vue'
export default {
    components: {
        BtnFormato,
/*         ProgramacionForm,
 */        MotivoDenegar,
        CDataFilterSOP
    },
    data: () => ({
        icon: "gif-cita",
        title: "SOLICITUD SALA DE OPERACIÓN",
        permissions: "CqxSalaOp",
        apiResource: "/cqx/sop/solicitud",
        headers: [],
        tipo: [],

        // item: null, // guardar el item seleccionado, si es necesario
        filters: {
            fechaInicio: moment().format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            user_id: null,
            srv_origen_id: null,
            emergencia: null,
            paciente_id: null,
            OrderBy: 'FechaEstimadaQxAsc',
            SeeMore: true,
            BuscarPor: 'NroCuenta',
            BuscarTexto: null,
        },
        paciente: {},
        OrderOpts: [
            { text: "Fecha Cirugía ASC", value: "FechaEstimadaQxAsc" },
            { text: "Fecha Cirugía DESC", value: "FechaEstimadaQxDesc" },
            { text: "Fecha Registro ASC", value: "FechaCreacionAsc" },
            { text: "Fecha Registro DESC", value: "FechaCreacionDesc" },
        ],
        filtros: [
            { text: 'N° Cuenta', value: 'NroCuenta' },
            { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
            { text: 'N° Archivo', value: 'NumeroArchivo' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },

        ],
    }),

    computed: {
        medicosActivos() {
            const activos = this.medicos.filter(medico => medico.esActivo === true);
            console.log('Médicos activos:', activos);
            return activos;
        },
        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
            // tipo: (state) => state.repo.maestras.tipo,
        }),
        ...mapGetters({
            userId: "GET_USER_ID"
        }),
    },
    created() {
        this.getTipos();
        if (this.inArray(this.medicos, this.userId, 'IdEmpleado')) {
            this.filters.user_id = this.userId;
        }
        this.headers = [
            { text: "N° Cuenta", value: "IdCuentaAtencion", },
            { text: "Paciente", value: "paciente_text", },
            { text: "N° Historia", value: "NroDocumento", },
            { text: "Consultorio Origen", value: "servicio_text", },
            { text: "Tipo", value: "tipoSolicitud", },
            { text: "Cirujano", value: "especialista_text", },
            { text: 'Condición Quirúrgica', value: 'EstadoProgramacion' },
            { text: "Fecha Cirugía", value: "fecha_estimada_qx", },
            { text: "Fecha Registro", value: "created_at", },
            // { text: "Estado", value: "estado", },
            { text: "", value: "actions", width: "5", },
        ];
    },
    methods: {
        getColor(item) {
            if (item.es_emergencia === null) {
                return '#FFEB3B'; // Color para el que sigue
            } else if (item.es_emergencia) {
                return '#FF7043'; // Emergencia
            } else {
                return '#66BB6A'; // Electiva
            }
        },
        getTextColor(item) {
            if (item.es_emergencia === null) {
                return 'black'; // Texto negro para "el que sigue"
            } else {
                return 'white'; // Texto blanco para emergencia y electiva
            }
        },
        async getTipos() {
            try {
                const params = {
                    emergencia: this.filters.emergencia === 'EMERGENCIA' ? 1 :
                        this.filters.emergencia === 'ELECTIVA' ? 0 : null
                };
                const response = await axios.get('/cqx/sop/solicitud/tiposolicitud', { params });
                this.tipo = response.data.items;
            } catch (error) {
                console.error('Error al obtener los tipos de solicitud:', error);
            }
        },

        getData() {
            this.$refs.dataTable.getRecords();
        },
        print(item, type = null) {
            if (type != null) {
                window.open(`${this.apiResource}/print/${item.id}?tipo=${type}`, "_blank");
            } else {
                window.open(`/reporte/solicitud-sop/${item.id}`, '_blank')
            }
        },
        async updateStatus(item, newStatus) {
            this.$emit('click:crud', { action: newStatus === 1 ? 'programar' : 'denegar', item: item });
            this.getData()

        },
        abrir(item) {
            // Aquí decides si el ítem se puede programar o denegar
            return item.EstadoProgramacion !== 1 && item.EstadoProgramacion !== -1;
        },

        goToRecibirPaciente(item) {
            this.$router.push({ name: 'cqx.programaciones', params: { itemId: item.IdSolicitudSop } })
        },
        handlePaciente(paciente) {
            this.paciente = paciente;
            this.filters.paciente_id = paciente.IdPaciente;
        },
        clearPaciente() {
            this.paciente = {};
            this.filters.paciente_id = null;
        },
        submited(item) {
            const data = this.$refs.dataTable.records
            const index = data.findIndex(x => x.id == item.id)
            if (index >= 0) {
                let updatedItem = { ...item }
                this.$refs.dataTable.records.splice(index, 1, updatedItem)
                this.getData()

            }
            else this.$toast('error', 'No se encontró registro')
        }
    }
}
</script>

<style></style>

<template>
    <v-card elevation="0">
        <v-card-title>
            <CBasicFilters :form.sync="filters" :resource="apiResource" :donwload.sync="donwload" :pdf="false"
                @clicked="$refs.dataRef.getRecordsByFilter(true)">
                <template v-slot:title> CE: ORDENES MEDICAS </template>
                <template slot="filters" slot-scope="{ meta }">
                    <div class="col-md-2 col-lg-2">
                        <v-autocomplete v-model="filters.user_medico_id" :items="meta['especialistas']" label="Medico"
                            outlined clearable dense hide-details="auto"></v-autocomplete>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <SearchPacienteMenu @selected="handlePaciente($event)" ref="pacienteMenu">
                            <template v-slot:activator>
                                <v-text-field label="# HC" v-model="filters.hc" hide-details dense outlined clearable
                                    append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                                    @click:append="$refs.pacienteMenu.openEvent()"
                                    @click:clear="clearPaciente"></v-text-field>
                            </template>
                        </SearchPacienteMenu>
                    </div>
                </template>
            </CBasicFilters>
        </v-card-title>
        <v-card-text class="py-1">
            <CSimpleDataTable :apiResource="apiResource" :headers="headers" :filters="filters" :donwload.sync="donwload"
                ref="dataRef">
                <template slot="Interconsultas" slot-scope="{ item }">
                    <template v-if="item.Interconsultas.length > 0">
                        <v-chip v-for="(row, index) in item.Interconsultas" :key="index" color="primary" small label
                            outlined class="ml-1 mt-1">
                            {{ row }}
                        </v-chip>
                    </template>
                    <template v-else>{{ '' }}</template>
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
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="error--text">
                                    <v-icon left x-small color="error"> mdi-printer </v-icon>
                                    GENERAR PDF
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="edit(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                                    EDITAR
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CSimpleDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapMutations, mapActions } from "vuex";
export default {
    components: {},
    data: () => ({
        donwload: false,
        apiResource: "ce/atencion/ordenes-medicas",
        headers: [],
        filters: {
            period: "between_dates",
            tipo_periodo: "fecha_admision",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            time_start: null,
            date_end: Moment().format("YYYY-MM-DD"),
            time_end: null,
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            hc: null,
            user_medico_id: null,
            tipo_servicio_id: null,
            tipo_alta_id: null,
        },
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
        }),
    }),
    mounted() {
        this.headers = [
            {
                text: "N° Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "HC",
                align: "start",
                sortable: false,
                value: "HC",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "Paciente",
            },
            {
                text: "ServicioIngreso",
                align: "start",
                sortable: false,
                value: "ServicioIngreso",
            },
            {
                text: "MedicoIngreso",
                align: "start",
                sortable: false,
                value: "MedicoIngreso",
            },
            {
                text: "FechaConsulta",
                align: "start",
                sortable: false,
                value: "FechaIngreso",
            },
            {
                text: "Interconsultas",
                align: "start",
                sortable: false,
                value: "Interconsultas",
            },
            {
                text: "Solicitudes",
                align: "start",
                sortable: false,
                value: "Recetas",
            },
        ];
    },
    methods: {
        print(orden) {
            window.open(`/${this.apiResource}/print/${orden.id}`, "_blank");
        },
        edit(item) {
            let data = { action: "edit", item: item };
            this.$refs.frmRef.openForm(data);
        },
        handlePaciente(data) {
            console.log(data);
            console.log(data.NroHistoriaClinica);
            this.filters.hc = data.NroHistoriaClinica;
        },
        clearPaciente() {
            this.filters.hc = null;
        },
    },
};
</script>

<style></style>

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
                        <PacienteField v-model="filters.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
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
                    <v-btn icon small color="primary" @click="openCuenta(item)">
                        <v-icon> mdi-arrow-right-drop-circle </v-icon>
                    </v-btn>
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
            { text: "N° Cuenta", align: "start", sortable: false, value: "IdCuentaAtencion", },
            { text: "N° Archivo", align: "start", sortable: false, value: "NumeroArchivo", },
            { text: "N° Historia", align: "start", sortable: false, value: "NumeroHistoria", },
            { text: "Paciente", align: "start", sortable: false, value: "Paciente", },
            { text: "ServicioIngreso", align: "start", sortable: false, value: "ServicioIngreso", },
            { text: "MedicoIngreso", align: "start", sortable: false, value: "MedicoIngreso", },
            { text: "FechaConsulta", align: "start", sortable: false, value: "FechaIngreso", },
            { text: "Interconsultas", align: "start", sortable: false, value: "Interconsultas", },
            { text: "Solicitudes", align: "start", sortable: false, value: "Recetas", },
            { text: "Destino", align: "start", sortable: false, value: "DestinoAtencion", },
            { text: "Observacion", align: "start", sortable: false, value: "Observaciones", },
            { text: "", align: "start", sortable: false, value: "actions", with: "2rem" },
        ];
    },
    methods: {
        getData() {
            this.$refs.dataRef.getRecordsByFilter(true);
        },
        handlePaciente(data) {
            this.filters.hc = data.NroHistoriaClinica;
        },
        clearPaciente() {
            this.filters.hc = null;
        },
        openCuenta(cuenta){
            this.$router.push({ name: "archivo.informatizado.registro", params: { id: cuenta.IdCuentaAtencion } });
        }
    },
};
</script>

<style></style>

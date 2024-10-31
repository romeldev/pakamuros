<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter filter :iconTag="icon" :textTag="textTag" @click:search="getData()" crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-tooltip bottom>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn color="#107D42" v-bind="attrs" v-on="on" small dark @click="print('excel')"
                                    :loading="filters.busy">
                                    <v-icon small>mdi-microsoft-excel</v-icon>Exportar
                                </v-btn>
                            </template>
                            <span>EXPORTAR EXCEL</span>
                        </v-tooltip>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col cols="12" sm="5" md="3">
                        <v-text-field label="Fecha Inicio" type="date" v-model="filters.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="10" sm="5" md="3">
                        <v-text-field label="Fecha Fin" type="date" v-model="filters.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text class="py-1">
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="filters">
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    components: {},
    data: () => ({
        icon: "mdi-label",
        textTag: "ATENCIONES DIARIAS",
        donwload: false,
        apiResource: "/laboratorio/reports/atenciones",
        headers: [],
        filters: new Form({
            fechaInicio: Moment().startOf("month").format("YYYY-MM-DD"),
            fechaFin: Moment().format("YYYY-MM-DD"),
        }),
    }),
    mounted() {
        this.headers = [
            { text: "N° Cuenta", align: "center", sortable: false, value: "id_atencion", },
            { text: "Tipo Referencia", align: "center", sortable: false, value: "TipoReferencia", },
            { text: "Estado", align: "center", sortable: false, value: "EstadoImpresion", },
            { text: "N° Documento", align: "center", sortable: false, value: "NroDocumento", },
            { text: "N° H. Clínica", align: "center", sortable: false, value: "NroHistoriaClinica", },
            { text: "Nombre", align: "start", sortable: false, value: "ApellidosNombres", },
            { text: "Sexo", align: "center", sortable: false, value: "Sexo", },
            { text: "Edad", align: "center", sortable: false, value: "Edad", },
            { text: "F.C. Orden", align: "center", sortable: false, value: "OlFechaCreacion", },
            { text: "F.C. Examen", align: "center", sortable: false, value: "ExFechaCreacion", },
            { text: "Seguro", align: "center", sortable: false, value: "TipoSeguro", },
            { text: "Procedencia", align: "center", sortable: false, value: "DescripcionProcedencia", },
            { text: "Tipo Servicio", align: "start", sortable: false, value: "TIPO_SERVICIO", },
            { text: "Consultorio", align: "start", sortable: false, value: "DescripcionServicio", },
            { text: "P. de la Salud", align: "start", sortable: false, value: "DescripcionMedicoTratante", },
            { text: "Examen", align: "center", sortable: false, value: "examen", },
            { text: "Área", align: "center", sortable: false, value: "area_lab", },
        ];
    },
    methods: {
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        print(type = 'pdf') {
            let params = {
                ...this.filters.data(),
                type,
            };
            params = QueryString.stringify(params);
            window.open(`${this.apiResource}/export/?${params}`, "_blank");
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
    },
};
</script>

<style></style>

<template>
    <v-card elevation="0">
        <v-card-title>
            <c-basic-filters :form.sync="filters" :resource="apiResource" :donwload="donwload"
                @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                @crudClicked="$refs.seleccionformref.openForm($event)">
                <template v-slot:title> SOLICITUDES </template>
                <template v-slot:datefilters>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field hide-details dense outlined type="date" v-model="filters.date_start"
                            label="Fecha Inicio"></v-text-field>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field hide-details dense outlined type="time" v-model="filters.time_start"
                            label="Hora inicio"></v-text-field>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field hide-details dense outlined type="date" v-model="filters.date_end"
                            label="Fecha Fin"></v-text-field>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field hide-details dense outlined type="time" v-model="filters.time_end"
                            label="Hora fin"></v-text-field>
                    </div>
                </template>
                <template slot="filters" slot-scope="{ meta }">
                    <div class="col-md-3 col-lg-3">
                        <v-autocomplete :items="meta.servicios" outlined multiple chips dense hide-details clearable
                            label="SERVICIOS" v-model="serviciosSelected">
                            <template v-slot:selection="{ item, index }">
                                <v-chip v-if="index === 0">
                                    <span>{{ item.text }}</span>
                                </v-chip>
                                <span v-if="index === 1" class="grey--text text-caption">
                                    (+{{ serviciosSelected.length - 1 }} otros)
                                </span>
                            </template>
                        </v-autocomplete>
                    </div>
                    <div class="col-md-3 col-lg-3">
                        <v-autocomplete :items="meta.medicos" outlined dense hide-details clearable label="Medico"
                            v-model="filters.medicoId">
                        </v-autocomplete>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <SearchNroDocumento ref="nroCuentaRef" @selected="handlePaciente" @click:clear="clearNroDoc"/>
                    </div>
                </template>
                <template v-slot:downloads>
                    <v-btn color="error" @click.prevent="clickDownload('pdf')" :loading="loading_submit"><v-icon left>
                            mdi-file-document </v-icon>Exportar PDF</v-btn>
                    <v-btn color="info" @click.prevent="clickDownload('pdf-admision')" :loading="loading_submit"><v-icon left>
                            mdi-file-document </v-icon>Exportar PDF(ADMISIÓN)</v-btn>
                    <v-btn color="success" @click.prevent="clickDownload('excel')" :loading="loading_submit"><v-icon left>
                            mdi-microsoft-excel </v-icon>Exportar Excel</v-btn>
                    <v-btn color="warning" @click.prevent="clickDownload('excel-tec-enfermeria')"
                        :loading="loading_submit"><v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel (TEC.
                        ENFERMERIA)
                    </v-btn>
                    <v-btn color="primary" @click.prevent="clickDownload('excel-callcenter')"
                        :loading="loading_submit"><v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel (CALL
                        CENTER)</v-btn>
                    <v-btn color="primary" class="ml-2" title="Información respecto a formato CALL CENTER"
                        @click.stop="dialogInformationCallCenter = true">
                        <v-icon>mdi-information</v-icon>
                    </v-btn>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text class="py-1">
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" :donwload.sync="donwload"
                ref="seleccionfiltersref">
                <template slot="ApellidoPaterno" slot-scope="{ item }">
                    <div>
                        {{
                            `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.PrimerNombre}`
                        }}
                    </div>
                </template>
            </c-simple-data-table>
        </v-card-text>
        <v-dialog v-model="dialogInformationCallCenter" max-width="500">
            <v-card>
                <v-card-title class="text-h5">
                    Reporte: Excel (Call Center)
                </v-card-title>

                <v-card-text>
                    Este reporte muestra la información en un orden específico acorde
                    requerimientos de Call Center. Así mismo, no muestra información de
                    los siguientes servicios:

                    <v-data-table dense :headers="informationCallCenterHeaders" :items="informationCallCenterData"
                        :items-per-page="5"></v-data-table>
                </v-card-text>

                <v-card-actions>
                    <v-btn color="primary" text @click="dialogInformationCallCenter = false">
                        Cerrar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-card>
</template>

<script>
export default {
    name: "hcMovimientos",
    data: () => ({
        dialogInformationCallCenter: false,
        informationCallCenterHeaders: [],
        informationCallCenterData: [],
        donwload: false,
        loading_submit: false,
        apiResource: "hc/solicitadas",
        headers: [],
        filters: {
            period: "between_dates",
            date_start: Moment().format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
            time_start: null,
            time_end: null,
            serviciosId: null,
            medicoId: null,
            nro_documento: null,
        },
    }),
    computed: {
        serviciosSelected: {
            get() {
                return JSON.parse(this.filters.serviciosId);
            },
            set(val) {
                if (val.length > 0) {
                    this.filters.serviciosId = JSON.stringify(val);
                } else {
                    this.filters.serviciosId = null;
                }
            },
        },
    },
    mounted() {
        this.headers = [
            {
                text: "Fecha",
                align: "start",
                sortable: false,
                value: "Fecha",
            },
            {
                text: "Hora Ini.",
                align: "start",
                sortable: false,
                value: "HoraInicio",
            },
            {
                text: "F.F.",
                align: "start",
                sortable: false,
                value: "FuenteFinanciamiento",
            },
            {
                text: "Doctor",
                align: "start",
                sortable: false,
                value: "Doctor",
            },
            {
                text: "Servicio",
                align: "start",
                sortable: false,
                value: "Servicio",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "ApellidoPaterno",
            },
            {
                text: "N° Doc.",
                align: "start",
                sortable: false,
                value: "NroDocumento",
            },
            {
                text: "N° Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "H.C.",
                align: "start",
                sortable: false,
                value: "NroHistoriaClinica",
            },
            {
                text: "Telefono",
                align: "start",
                sortable: false,
                value: "Telefono",
            },
            {
                text: "NroReferencia",
                align: "start",
                sortable: false,
                value: "NroReferencia",
            },
            {
                text: "Referencia",
                align: "start",
                sortable: false,
                value: "Referencia",
            },
        ];
        this.informationCallCenterHeaders = [
            { text: "ID#", value: "IdServicio" },
            { text: "DESCRIPCIÓN", value: "Nombre" },
        ];

        this.informationCallCenterData = [
            // {"IdServicio": 25,   "Nombre":	"ECOGRAFÍA GINECO OBSTÉTRICA"},
            // {"IdServicio": 41,   "Nombre":	"ALTO RIESGO OBSTÉTRICO"},
            { IdServicio: 60, Nombre: "CRECIMIENTO Y DESARROLLO - CRED" },
            { IdServicio: 78, Nombre: "INMUNIZACIONES" },
            // {"IdServicio": 95,   "Nombre":	"ECOGRAFÍA OBSTÉTRICA"},
            { IdServicio: 123, Nombre: "CRED2" },
            { IdServicio: 132, Nombre: "MEDICINA GRAL I (PROGRAMAS)" },
            { IdServicio: 168, Nombre: "OBSTETRICIA PROCED" },
            { IdServicio: 178, Nombre: "SOP CX MAYOR GINECO OBSTETRICIA" },
            { IdServicio: 187, Nombre: "SOP CX MENOR GINECO OBSTETRICIA" },
            { IdServicio: 194, Nombre: "CRED" },
            { IdServicio: 195, Nombre: "INMUNIZACIONES" },
            { IdServicio: 196, Nombre: "TBC" },
            // {"IdServicio": 197,  "Nombre":	"VIH TARGA"},
            { IdServicio: 199, Nombre: "ZOONOSIS METAXENICA" },
            { IdServicio: 240, Nombre: "ADULTO MAYOR 1" },
            { IdServicio: 248, Nombre: "TOPICO DE GINECO-OBSTETRICO" },
            { IdServicio: 257, Nombre: "CRED2" },
            { IdServicio: 264, Nombre: "OBSTETRICIA II" },
            { IdServicio: 265, Nombre: "CONTROL CRED" },
            { IdServicio: 274, Nombre: "CONTROL CRED 1" },
            { IdServicio: 1291, Nombre: "NEUMOLOGÍA - TBC" },
            { IdServicio: 1293, Nombre: "MEDICINAL GENERAL 3 - CRED" },
            { IdServicio: 1294, Nombre: "PSICOLOGIA (CRED) VIRT" },
            { IdServicio: 1295, Nombre: "PSICOLOGIA (ADULTO MAYOR)" },
            { IdServicio: 1296, Nombre: "ODONTOLOGIA 4 (CRED)" },
            { IdServicio: 1297, Nombre: "ODONTOLOGIA 5 (CRED)" },
            { IdServicio: 1298, Nombre: "ODONTOLOGIA 6 (CRED)" },
            { IdServicio: 1299, Nombre: "ODONTOLOGIA 7 (ADULTO MAYOR)" },
            { IdServicio: 1300, Nombre: "ODONTOLOGIA 8 (ADULTO MAYOR)" },
            { IdServicio: 1301, Nombre: "ODONTOLOGIA 9 (ADULTO MAYOR)" },
            { IdServicio: 1311, Nombre: "TAMIZAJE SALUD MENTAL 1" },
            { IdServicio: 1312, Nombre: "TAMIZAJE SRQ Y VIOLENCIA (CRED) 1" },
            { IdServicio: 1313, Nombre: "TAMIZAJE SRQ Y VIOLENCIA (ADULTO MAYOR) 1" },
            { IdServicio: 1316, Nombre: "TAMIZAJE SALUD MENTAL 2" },
            { IdServicio: 1317, Nombre: "TAMIZAJE SALUD MENTAL 3" },
            // {"IdServicio": 1326, "Nombre":	"VIH TARGA 2"},
            { IdServicio: 1328, Nombre: "SALUD OCUPACIONAL 1 VIRT" },
            { IdServicio: 1354, Nombre: "CRED 3 (VIRTUAL)" },
            { IdServicio: 1355, Nombre: "CRED 4 (VIRTUAL)" },
            { IdServicio: 1356, Nombre: "INMUNIZACIONES 2 VIRTUAL" },
            // {"IdServicio": 1361, "Nombre":	"INFECTOLOGIA - VIH"},
        ];
    },
    methods: {
        clickDownload(type) {
            let query = QueryString.stringify({
                ...this.filters,
            });
            window.open(`/${this.apiResource}/${type}/?${query}`, "_blank");
        },
        handlePaciente(data){
            this.filters.nro_documento = data.NroDocumento;
        },
        clearNroDoc(){
            this.filters.nro_documento = null;
        },
    },
};
</script>

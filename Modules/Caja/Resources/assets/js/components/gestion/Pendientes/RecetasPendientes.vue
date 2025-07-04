<template>
    <v-dialog v-model="showModal" scrollable persistent :fullscreen="$vuetify.breakpoint.mdAndDown" width="1200">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-account-search</v-icon>
                SELECCIONAR ATENCIÓN
                <v-spacer></v-spacer>
                <v-btn @click="close()" fab dark x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="6" class="custom-campo">
                        <v-text-field v-model="filters.nroDocumento" label="N° Documento" dense outlined clearable
                            hide-details></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" class="custom-campo">
                        <v-text-field v-model="filters.historiaClinica" label="N°Archivo" dense outlined clearable
                            append-icon="mdi-magnify" hide-details @keypress.enter="searchPaciente"
                            @click:append="searchPaciente"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" class="custom-campo">
                        <v-text-field v-model="filters.date_start" label="Fecha Inicio" dense hide-details outlined
                            type="date" clearable @change="search()"></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="5" class="custom-campo">
                        <v-text-field v-model="filters.date_end" label="Fecha Fin" dense hide-details outlined
                            @change="search()" type="date" clearable></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="1" class="custom-width">
                        <v-btn color="primary" small fab @click="search">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="12" class="mt-0 mb-2">
                        <CDataTable :apiResource="apiResource" :headers="headers" :filters="filters" @dblclick:row="selected"
                            ref="dataTableRef">
                            <template slot="actions" slot-scope="{ item }">
                                <v-btn style="width: 24px; height: 24px;" fab dark color="primary" class="ml-1" @click="selected(item)">
                                    <v-icon small> mdi-plus </v-icon>
                                </v-btn>
                            </template>
                        </CDataTable>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
    </v-dialog>
</template>
<script>
export default {
    data: () => ({
        apiResource: "/caja/common",
        showModal: false,
        filters: new Form({
            service: "getRecetasPedientesPago",
            idCaja: null,
            nroDocumento: null,
            historiaClinica: null,
            period: "between_dates",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
        }),
        headers: []
    }),
    created() {
        this.headers = [
            { text: "N° Cuenta", value: "IdCuentaAtencion", align: 'center' },
            { text: "N° HC", value: "NroHistoriaClinica", align: 'center' },
            { text: "Paciente", value: "PacienteText" },
            { text: "N° Documento", value: "NroDocumento", align: 'center' },
            { text: "Fecha Emisión", value: "FechaReceta", align: 'center' },
            { text: "Punto Carga", value: "puntoCargaText", align: 'center' },
            { text: "Consultorio", value: "ServicioText" },
            { text: "N° Receta", value: "idReceta", align: 'center' },
            { text: "Total Pagar", value: "Total", align: 'center' },
            { text: "Acciones", value: "actions", sortable: false, align: 'center' },
        ]
    },
    methods: {
        async open(data) {
            this.showModal = true;
            await this.$nextTick();
            await this.search();
        },
        close() {
            this.filters.clear();
            this.filters.reset()
            this.$refs.dataTableRef?.clear();
            this.showModal = false;
        },
        selected(data) {
            this.$emit("click:row", data);
            this.close();
        },
        searchPaciente() {
            let value = this.filters.historiaClinica;
            let data = new Object();
            if (value) {
                data.filter = {
                    type: "NroHistoriaClinica",
                    parameter: value,
                };
            }
            this.$refs.mdlPacienteRef.openModal(data);
        },
        handlePaciente(data) {
            this.filters.historiaClinica = data.NroHistoriaClinica;
            this.filters.nroDocumento = data.NroDocumento;
        },
        async search(reset = true) {
            await this.$refs.dataTableRef?.getRecords(reset);
        },
    },
};
</script>

<style>
    @media (min-width: 960px) {  /* breakpoint lg de Vuetify */
        .custom-width {
            flex: 0 0 12.00%;  /* 1.5/12 = 12.5% */
            max-width: 12.00%;
        }
        .custom-campo {
            flex: 0 0 22.00% !important;  /* 2.5/12 = 20.8333% */
            max-width: 22.00% !important;
        }
    }
</style>

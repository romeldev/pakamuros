<template>
    <v-dialog v-model="showModal" persistent width="70rem">
        <v-card>
            <v-btn elevation="0" x-small @click="close()" color="error" title="Cerrar" fab absolute right style="right: 1px;top: 1px;">
                <v-icon color="white">mdi-close</v-icon>
            </v-btn>
            <v-card-title>
                <v-row>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.nroDocumento" label="N° Documento" dense outlined clearable
                            hide-details></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field v-model="filters.historiaClinica" label="N°Archivo" dense outlined clearable
                            append-icon="mdi-magnify" hide-details @keypress.enter="searchPaciente"
                            @click:append="searchPaciente"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_start" label="Fecha Inicio" dense hide-details outlined
                            type="date" clearable @change="search()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_end" label="Fecha Fin" dense hide-details outlined
                            @change="search()" type="date" clearable></v-text-field>
                    </v-col>
                    <v-col cols="12" md="1">
                        <v-btn color="primary" small fab @click="search">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <CDataTable :apiResource="apiResource" :headers="headers" :filters="filters" @dblclick:row="selected"
                    ref="dataTableRef">
                    <template slot="actions" slot-scope="{ item }">
                        <v-btn icon small @click="selected(item)">
                            <v-icon color="primary"> mdi-plus-circle-outline </v-icon>
                        </v-btn>
                    </template>
                </CDataTable>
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
            { text: "N°Cuenta", value: "IdCuentaAtencion" },
            { text: "N°HC", value: "NroHistoriaClinica" },
            { text: "Paciente", value: "PacienteText" },
            { text: "N°Doc.", value: "NroDocumento" },
            { text: "FechaEmision", value: "FechaReceta" },
            { text: "PuntoCarga", value: "puntoCargaText" },
            { text: "Servicio", value: "ServicioText" },
            { text: "N°Receta", value: "idReceta" },
            { text: "TotalPagar", value: "Total" },
            { text: "Acciones", value: "actions", sortable: false },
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

<style></style>

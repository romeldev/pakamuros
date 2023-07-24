<template>
    <v-dialog v-model="showModal" persistent width="70rem">
        <v-card>
            <v-card-title>
                <v-row>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.nroDocumento" label="N° Documento" dense outlined clearable
                            hide-details></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field v-model="filters.historiaClinica" label="N°HC" dense outlined clearable
                            append-icon="mdi-magnify" hide-details @keypress.enter="searchPaciente"
                            @click:append="searchPaciente"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_start" label="Fecha Inicio" dense hide-details outlined
                            @keydown.enter="search" type="date"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_end" label="Fecha Fin" dense hide-details outlined
                            @keydown.enter="search" type="date"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="1">
                        <v-btn color="primary" small fab @click="search">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <CSimpleDataTable :alterApiResource="apiResource" :headers="headers" :filters="filters"
                    @dblclick:row="selected" ref="dataTableRef">
                    <template slot="actions" slot-scope="{ item }">
                        <v-btn icon small @click="selected(item)">
                            <v-icon color="primary"> mdi-plus-circle-outline </v-icon>
                        </v-btn>
                    </template>
                </CSimpleDataTable>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" text @click="close">Cerrar</v-btn>
            </v-card-actions>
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
        open(data) {
            this.showModal = true;
            this.search();
        },
        close() {
            this.showModal = false;
        },
        selected(data) {
            this.$emit("click:row", data);
            this.showModal = false;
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
        search() {
            this.$refs.dataTableRef?.getRecordsByFilter();
        },
    },
};
</script>

<style></style>

<template>
    <v-dialog v-model="showModal" persistent width="80rem">
        <v-card>
            <v-btn elevation="0" x-small @click="close()" color="error" title="Cerrar" fab absolute right
                style="right: 1px;top: 1px;">
                <v-icon color="white">mdi-close</v-icon>
            </v-btn>
            <v-card-title>
                <v-row>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.nroDocumento" label="N° Documento" dense outlined clearable
                            hide-details></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field v-model="filters.historiaClinica" label="N°HC" dense outlined clearable
                            append-icon="mdi-magnify" hide-details @keypress.enter="searchPaciente"
                            @click:append="search()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_start" label="Fecha Inicio" dense hide-details outlined
                            @keydown.enter="search()" type="date"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model="filters.date_end" label="Fecha Fin" dense hide-details outlined
                            @keydown.enter="search()" type="date"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="1">
                        <v-btn color="primary" small fab @click="search()">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-tabs v-model="tab" center-active fixed-tabs>
                <v-tab>Farmacia</v-tab>
                <v-tab>Servicios</v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab">
                <v-tab-item class="scroll">
                    <v-card>
                        <PendientePagoFarm eager :filters="filters" ref="pendientePagoFarmRef"
                            @click:row="readData($event, 'F')" />
                    </v-card>
                </v-tab-item>
                <v-tab-item class="scroll">
                    <PendientePagoService eager :filters="filters" ref="pendientePagoFarmServiceRef"
                        @click:row="readData($event, 'S')" />
                </v-tab-item>
            </v-tabs-items>
        </v-card>
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
    </v-dialog>
</template>
<script>
import PendientePagoFarm from "./PendientePagoFarm.vue";
import PendientePagoService from "./PendientePagoService.vue";
export default {
    components: {
        PendientePagoFarm,
        PendientePagoService,
    },
    data: () => ({
        tab: null,
        showModal: false,
        filters: new Form({
            idCaja: null,
            nroDocumento: null,
            historiaClinica: null,
            period: "between_dates",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
        }),
    }),
    methods: {
        async open(data) {
            this.showModal = true;
            await this.$nextTick();
            await this.search();
        },
        close() {
            this.filters.clear();
            this.filters.reset()
            this.$refs.pendientePagoFarmRef?.clear();
            this.$refs.pendientePagoFarmServiceRef?.clear();
            this.showModal = false;
        },
        readData(data, tipo) {
            this.$emit("click:row", data, tipo);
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
        async search() {
            await this.$refs.pendientePagoFarmRef?.search();
            await this.$refs.pendientePagoFarmServiceRef?.search();
        },
    },
};
</script>
<style scoped>
.scroll {
    height: calc(80vh - 64px - 96px - 32px);
    overflow-y: auto;
}
</style>

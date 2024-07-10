<template>
    <CDataTable :apiResource="apiResource" :headers="headers" :filters="filtersComputed"
        @dblclick:row="$emit('click:row', $event)" ref="dataTableRef">
        <template slot="actions" slot-scope="{ item }">
            <v-btn icon small @click="$emit('click:row', item)">
                <v-icon color="primary"> mdi-plus-circle-outline </v-icon>
            </v-btn>
        </template>
        <template slot="EstadoFact" slot-scope="{ item }">
            <v-chip small :color="item.EstadoFactColor" outlined label>{{ item.EstadoFact }}</v-chip>
        </template>
    </CDataTable>
</template>

<script>
export default {
    props: {
        filters: {
            type: Object,
            required: false,
        },
    },
    computed: {
        filtersComputed() {
            let filters = {
                service: "getOrdenesPendientesPago",
                tipo: "S",
            };
            let data = this.filters.hasOwnProperty('originalData') ? this.filters.data() : this.filters;
            return Object.assign(filters, data);
        },
    },
    data: () => ({
        apiResource: "/caja/common",
        headers: [
            { text: "IdOrdenPago", value: "IdOrdenPago", align: "start", sortable: true, },
            { text: "FechaCreación", value: "FechaCreacion", align: "start", sortable: true, },
            { text: "TotalPagar", value: "TotalPagar", align: "start", sortable: true, },
            { text: "Cuenta", value: "IdCuentaAtencion", align: "start", sortable: true, },
            { text: "HC", value: "NroHistoriaClinica", align: "start", sortable: false, },
            { text: "Paciente", value: "PacienteText", align: "start", sortable: false, },
            { text: "N°Documento", value: "NroDocumento", align: "start", sortable: false, },
            { text: "IdOrden", value: "IdOrden", align: "start", sortable: false, },
            { text: "Servicio", value: "ServicioText", align: "start", sortable: false, },
            { text: "EstadoFact", value: "EstadoFact", align: "start", sortable: false, },
            { text: "", value: "actions", align: "start", sortable: false, },
        ],
    }),
    mounted() {
        this.search();
    },
    methods: {
        async search() {
            await this.$refs.dataTableRef.getRecords();
        },
        clear() {
            this.$refs.dataTableRef.clear();
        }
    },
};
</script>

<style></style>

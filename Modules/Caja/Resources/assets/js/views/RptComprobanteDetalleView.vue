<template>
    <v-card>
        <v-card-title class="py-3">
            <CBasicFilters class="ma-0" :form.sync="filters" :resource="apiResource" donwload
                @clicked="$refs.seleccionfiltersref.getRecordsByFilter()" @crudClicked="$refs.frmRef.openForm($event)">
                <template v-slot:title>Reporte Detallado </template>
                <template slot="filters"  slot-scope="{ meta }" class="ml-0">
                    <div class="col-md-2">
                        <v-select dense outlined :items="['BIEN', 'SERVICIO']" v-model="filters.tipo" label="Tipo"
                            hide-details clearable></v-select>
                    </div>
                    <div class="col-md-2">
                        <v-select dense outlined :items="meta.comprobanteEstados" v-model="filters.comprobanteEstadoId" label="Estado"
                            hide-details clearable></v-select>
                    </div>
                    <!-- <div class="col-md-4 col-lg-4">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.mdlPacienteRef.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.mdlPacienteRef.openModal()"></v-text-field>
                    </div> -->
                </template>
            </CBasicFilters>
        </v-card-title>
        <v-card-text class="pa-0">
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" ref="seleccionfiltersref">
                <template slot="RazonSocial" slot-scope="{ item }">
                    {{ item.RazonSocial | capitalize}}
                </template>

                <template slot="FechaCobranza" slot-scope="{ item }">
                    {{ $moment(item.FechaCobranza).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize}}
                </template>

                <template slot="Caja" slot-scope="{ item }">
                    {{ item.Caja | capitalize}}
                </template>

            </c-simple-data-table>
        </v-card-text>
        <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente>
        <ModalChartLine/>
    </v-card>
</template>

<script>
import ModalChartLine from "./ModalChartLine";
export default {
    components: {
        ModalChartLine
    },
    data: () => ({
        apiResource: "caja/comprobante/detalle",
        headers: [],
        filters: {
            period: "between_dates",
            tipo: null,
            comprobanteEstadoId: null,
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            date_end: Moment().endOf("month").format("YYYY-MM-DD"),
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
        },
        paciente: {},
    }),
    created() {
        this.headers = [
            {
                text: "Código CPT",
                align: "start",
                sortable: false,
                value: "CodigoCPT",
            },
            {
                text: "Código",
                align: "start",
                sortable: false,
                value: "Codigo",
            },
            {
                text: "Nombre",
                align: "start",
                sortable: false,
                value: "Nombre",
            },
            {
                text: "Cantidad",
                align: "start",
                sortable: false,
                value: "Cantidad",
            },
            {
                text: "Serie",
                align: "start",
                sortable: false,
                value: "NroSerie",
            },
            {
                text: "Correlativo",
                align: "start",
                sortable: false,
                value: "NroDocumento",
            },
            {
                text: "Razón Social",
                align: "start",
                sortable: false,
                value: "RazonSocial",
            },
            {
                text: "N° DocIden",
                align: "start",
                sortable: false,
                value: "RUC",
            },
            {
                text: "Fecha Cobranza",
                align: "start",
                sortable: false,
                value: "FechaCobranza",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "Paciente",
            },
            {
                text: "Caja",
                align: "start",
                sortable: false,
                value: "Caja",
                width: "5",
            },
        ];
    },
    methods: {
        print(item) {
            window.open(`/${this.apiResource}/print/${item.id}`, "_blank");
        },
        handlePaciente(paciente) {

        },
        clearPaciente() {

        },
    }
}
</script>

<style></style>

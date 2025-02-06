<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter v-model="form.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="#107D42" dark small @click="print('excel')" :loading="form.busy">
                            <v-icon left>mdi-microsoft-excel</v-icon>
                            EXPORTAR EXCEL
                        </v-btn>
                        <v-btn color="error" dark small @click="print()" :loading="form.busy">
                            <v-icon left>mdi-microsoft-excel</v-icon>
                            EXPORTAR PDF
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-select dense outlined :items="['BIEN', 'SERVICIO']" v-model="form.tipo" label="Tipo"
                            hide-details clearable>
                        </v-select>
                    </v-col>
                    <v-col md="2">
                        <v-select dense outlined :items="meta.estados_comprobante" v-model="form.estadoId"
                            label="Estado Comprobante" hide-details clearable>
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template slot="RazonSocial" slot-scope="{ item }">
                    {{ item.RazonSocial | capitalize }}
                </template>

                <template slot="FechaCobranza" slot-scope="{ item }">
                    {{ $moment(item.FechaCobranza).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize }}
                </template>

                <template slot="Caja" slot-scope="{ item }">
                    {{ item.Caja | capitalize }}
                </template>
            </CDataTable>
        </v-card-text>
        <!-- <CModalPaciente ref="mdlPacienteRef" @selected="handlePaciente"></CModalPaciente> -->
        <ModalChartLine />
    </v-card>
</template>

<script>
import ModalChartLine from "./ModalChartLine";
export default {
    components: {
        ModalChartLine
    },
    data: () => ({
        icon: "mdi-file-document",
        title: "Comprobante Detallado",
        apiUrl: "/caja/comprobante/detalle",
        meta: {},
        form: new Form({
            tipo: null,
            estadoId: null,
            fechaInicio: Moment().startOf("month").format("YYYY-MM-DD"),
            fechaFin: Moment().endOf("month").format("YYYY-MM-DD"),
        }),
        headers: [
            { text: "Código CPT", align: "start", sortable: false, value: "CodigoCPT", },
            { text: "Código", align: "start", sortable: false, value: "Codigo", },
            { text: "Nombre", align: "start", sortable: false, value: "Nombre", },
            { text: "Cantidad", align: "start", sortable: false, value: "Cantidad", },
            { text: "Serie", align: "start", sortable: false, value: "NroSerie", },
            { text: "Correlativo", align: "start", sortable: false, value: "NroDocumento", },
            { text: "Razón Social", align: "start", sortable: false, value: "RazonSocial", },
            { text: "N° DocIden", align: "start", sortable: false, value: "RUC", },
            { text: "Fecha Cobranza", align: "start", sortable: false, value: "FechaCobranza", },
            { text: "Paciente", align: "start", sortable: false, value: "Paciente", },
            { text: "Caja", align: "start", sortable: false, value: "Caja" },
        ],
    }),
    created() {
        this.getMeta();
    },
    methods: {
        print(type = 'pdf') {
            let params = QueryString.stringify(this.form.data());
            window.open(`${this.apiUrl}/export/${type}?${params}`, '_blank');
        },
        async getData() {
            this.$refs.dataTable.getRecords();
        },

        async getMeta() {
            try {
                let { data } = await this.$fetchCommon("/caja/common", "metaRptComprobanteDetallado");
                this.meta = data;
            } catch (error) {
                this.$toast2("error", "Error al cargar metadatos");
            }
        }
    }
}
</script>

<style></style>

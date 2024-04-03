<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="success" small outlined @click="print('excel')" :loading="form.busy">
                            <VueIcon icon="mdi-microsoft-excel" left></VueIcon>
                            EXPORTAR EXCEL
                        </v-btn>
                        <v-btn color="error" small outlined @click="print('pdf')" :loading="form.busy">
                            <VueIcon icon="mdi-file-pdf-box" left></VueIcon>
                            EXPORTAR PDF
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="Farmacia" :items="meta['almacenes']" v-model="form.almacenId"
                            hide-details dense outlined clearable>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Movimiento" v-model="form.movNumero" hide-details dense
                            v-mask="'################'" outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details outlined clearable append-icon="mdi-magnify"
                            @keydown.enter="getData()" @click:append="$refs.seleccionfarmref.openModal()"
                            v-model="form.codigo" label="Codigo Insumo">
                        </v-text-field>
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
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form">

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>
                <template slot="Insumo" slot-scope="{ item }">
                    ({{ item.Codigo }}) - {{ item.Insumo | capitalize }}
                </template>

                <template #FechaVencimiento="{ item }">
                    {{ $moment(item.FechaVencimiento, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY") }}
                </template>
                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
            <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
            </CModalFarmInsumo>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/reportes/kardex",
        title: "FARMACIA-KARDEX",
        icon: "mdi-swap-vertical",
        permissions: "NS",
        form: new Form({
            almacenId: null,
            conceptoId: null,
            comprobante: null,
            movNumero: null,
            documentoNumero: null,
            codigo: null,
            empleadosId: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'N° Movimiento', value: 'MovNumero' },
            { text: 'Tipo', value: 'MovTipo' },
            { text: 'Origen', value: 'Origen' },
            { text: 'Destino', value: 'Destino' },
            { text: 'N° Documento', value: 'DocumentoNumero' },
            // { text: 'Estado', value: 'Estado' },
            { text: 'Concepto', value: 'TipoConcepto' },
            { text: 'TipoOperacion', value: 'TipoOperacion' },
            { text: 'Insumo', value: 'Insumo' },
            { text: 'Lote', value: 'Lote' },
            { text: 'F.Venc.', value: 'FechaVencimiento' },
            { text: 'PrecioUni', value: 'Precio' },
            { text: 'Cantidad', value: 'Cantidad' },
            { text: 'Total', value: 'Total' },
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: 'Estado', value: 'Estado' },
        ],
    }),
    computed: {
        headersComp() {
            let headers = this.headers;
            return headers;
        },
    },
    created() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.getData();
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('getListKardex');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        print(formato) {
            let params = QueryString.stringify(this.form.data());
            let url = `${this.apiUrl}/export/${formato}?${params}`;
            if (formato === 'pdf') {
                this.$refs.PrintTicket.open(url);
            } else {
                window.open(url, '_blank');
            }
        },
        selectedInsumo(event) {
            this.form.codigo = event.Codigo;
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

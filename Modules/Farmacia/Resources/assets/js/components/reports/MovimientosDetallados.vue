<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="#107D42" dark small @click="print('excel')" :loading="filters.busy">
                            <v-icon left>mdi-microsoft-excel</v-icon>
                            EXPORTAR EXCEL
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete dense hide-details outlined :items="meta.Farmacias" clearable
                            v-model="filters.farmaciaId" label="Farmacia"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details outlined clearable v-model="filters.atencionIds"
                            label="Cuentas"></v-text-field>
                    </v-col>
                    <v-col md="2">
                        <v-text-field dense hide-details outlined clearable v-model="filters.DocumentoNumero"
                            label="N° Documento"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details outlined clearable append-icon="mdi-magnify"
                            @click:append="$refs.seleccionfarmref.openModal()" v-model="filters.codigo"
                            label="Codigo Insumo"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="filters.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="filters.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text class="py-1">
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="filters.data()">
                <template slot="estado" slot-scope="{ item }">
                    <c-state :values="item.estado" small></c-state>
                </template>
            </CDataTable>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
        </CModalFarmInsumo>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    name: "hcMovimientos",
    data: () => ({
        icon: "mdi-file-document",
        title: "Movimientos de Medicamentos Detallado",
        donwload: false,
        apiResource: "/farmacia/movimientos",
        headers: [],
        meta: {},
        filters: new Form({
            fechaInicio: moment().format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            DocumentoNumero: null,
            farmaciaId: null,
            atencionIds: null,
            codigo: null,
        }),
    }),
    mounted() {
        this.headers = [
            { text: "Fecha", align: "start", sortable: false, value: "fechaCreacion", },
            { text: "N° Mov", align: "start", sortable: false, value: "movNumero", },
            { text: "Concepto", align: "start", sortable: false, value: "tipoConcepto", },
            { text: "Tipo Mov", align: "start", sortable: false, value: "tipoMov", },
            { text: "TipoOperacion", align: "start", sortable: false, value: "tipoOperacion", },
            { text: "N° Doc", align: "start", sortable: false, value: "DocumentoNumero", },
            { text: "Origen", align: "start", sortable: false, value: "origen", },
            { text: "destino", align: "start", sortable: false, value: "destino", },
            { text: "Prescriptor", align: "start", sortable: false, value: "prescriptor", },
            { text: "Serv.Ing", align: "start", sortable: false, value: "servicioIngreso", },
            { text: "Paciente", align: "start", sortable: false, value: "pacienteName", },
            { text: "N°Cuenta", align: "start", sortable: false, value: "idAtencion", },
            { text: "Item", align: "start", sortable: false, value: "item", },
            { text: "Codigo", align: "start", sortable: false, value: "codigo", },
            { text: "NombreProducto", align: "start", sortable: false, value: "insumoName", },
            { text: "Cantidad", align: "start", sortable: false, value: "cantidad", },
            { text: "Precio", align: "start", sortable: false, value: "precio", },
            { text: "Total", align: "start", sortable: false, value: "total", },
            { text: "Estado", align: "start", sortable: false, value: "estado", },
        ];
    },
    created() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        selectedInsumo(event) {
            this.filters.codigo = event.Codigo;
        },
        async getData(){
            this.$refs.dataTable.getRecords();
        },
        clearForm() {
            this.filters.reset();
            this.filters.clear();
            this.filters.errors.clear();
            this.getData();
        },
        async getResources() {
            try {
                this.filters.busy = true;
                let { data } = await this.fetchCommon('listStockDisponible');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.filters.busy = false;
            }
        },
        print(formato) {
            let params = QueryString.stringify(this.filters.data());
            let url = `${this.apiResource}/export/${formato}?${params}`;
            window.open(url, '_blank');
        },
    },
};
</script>

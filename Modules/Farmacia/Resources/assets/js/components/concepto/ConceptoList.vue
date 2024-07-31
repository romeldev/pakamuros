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
                            hide-details="auto" dense outlined clearable :error-messages="form.errors.get('almacenId')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details="auto" outlined clearable append-icon="mdi-magnify"
                            @keydown.enter="getData()" @click:append="$refs.seleccionfarmref.openModal()"
                            :error-messages="form.errors.get('codigo')" v-model="form.codigo" label="Codigo Insumo">
                        </v-text-field>
                    </v-col>
                    <v-col md="2">
                        <v-autocomplete label="Tipo Salida" :items="meta['TiposSalidas']" v-model="form.IdTipoSalida"
                            hide-details="auto" dense outlined clearable :error-messages="form.errors.get('IdTipoSalida')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-checkbox dense label="Solo Negativos" hide-details="auto" class="fix-check-lbl"
                            v-model="form.negativos">
                        </v-checkbox>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-checkbox dense label="Ocultar Stock Zero" hide-details="auto" class="fix-check-lbl" true-value="1" false-value="0"
                            v-model="form.hideStockZero">
                        </v-checkbox>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" queryActions :filters="form"
                autoSearch>

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize }}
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
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/reportes/conceptos",
        title: "Saldos Lotes Calculados",
        icon: "mdi-swap-vertical",
        permissions: "NS",
        form: new Form({
            almacenId: null,
            codigo: null,
            IdTipoSalida: null,
            negativos: false,
            hideStockZero: 0,
        }),
        meta: [],
        headers: [
            { text: 'Concepto', value: 'text' },
            { text: 'codigoMINSA', value: 'codigoMINSA' },
            { text: 'TipoSuministro', value: 'TipoSuministro' },
            { text: 'TipoAlmacen', value: 'TipoAlmacen' },
            { text: 'TipoMov', value: 'TipoMov' },
            { text: 'ConceptoCodigo', value: 'ConceptoCodigo' },
            { text: 'DocumentoCodigo', value: 'DocumentoCodigo' },
            { text: 'DocumentoEsAutomatico', value: 'DocumentoEsAutomatico' },
            { text: 'DocumentoUltimoNumero', value: 'DocumentoUltimoNumero' },
            { text: 'NiDocumentoOrigenCodigo', value: 'NiDocumentoOrigenCodigo' },
            { text: 'NiDocumentoOrigenEsAutomatico', value: 'NiDocumentoOrigenEsAutomatico' },
            { text: 'NiDocumentoOrigenUltimoNumero', value: 'NiDocumentoOrigenUltimoNumero' },
            { text: 'NiDocumentoOrigenId', value: 'NiDocumentoOrigenId' },
            { text: 'DocumentoId', value: 'DocumentoId' },
            { text: 'NsFiltroAlmacenDestino', value: 'NsFiltroAlmacenDestino' },
            { text: 'NiFiltroAlmacenOrigen', value: 'NiFiltroAlmacenOrigen' },
            { text: 'NiEsCompra', value: 'NiEsCompra' },
            { text: 'NiEsDevolucionPaciente', value: 'NiEsDevolucionPaciente' },
            { text: 'TipoPrecioParaNiNs', value: 'TipoPrecioParaNiNs' },
            { text: 'MuestraLoteParaDespachoNS', value: 'MuestraLoteParaDespachoNS' },
            { text: 'NiFiltroAlmacenOrigenCS', value: 'NiFiltroAlmacenOrigenCS' },
            { text: 'NsFiltroAlmacenDestinoCS', value: 'NsFiltroAlmacenDestinoCS' },
            // { text: 'Estado', value: 'Estado' },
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

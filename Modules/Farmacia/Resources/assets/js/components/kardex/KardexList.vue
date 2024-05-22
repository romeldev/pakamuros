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
                            hide-details="auto" dense outlined :error-messages="form.errors.get('almacenId')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Movimiento" v-model="form.movNumero" hide-details="auto" dense
                            v-mask="'################'" outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify"
                            @keydown.enter="getData()" @click:append="$refs.seleccionfarmref.openModal()"
                            :error-messages="form.errors.get('codigo')" v-model="form.codigo" label="Codigo Insumo">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details="auto"
                            dense :error-messages="form.errors.get('fechaInicio')" outlined @change="getData()"
                            @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details="auto" dense
                            outlined :error-messages="form.errors.get('fechaFin')" @change="getData()"
                            @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" queryActions :filters="form"
                @dblclick:row="openTicket($event)">

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize }}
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
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: 'Tipo', value: 'MovTipo' },
            { text: 'N°Mov', value: 'MovNumero' },
            { text: 'Cant.', value: 'Cantidad' },
            { text: 'Origen', value: 'Origen' },
            { text: 'Destino', value: 'Destino' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'N° Documento', value: 'NroDoc' },
            { text: 'Concepto', value: 'TipoConcepto' },
            { text: 'TipoOperacion', value: 'TipoOperacion' },
            { text: 'Lote', value: 'Lote' },
            { text: 'F.Venc.', value: 'FechaVencimiento' },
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
            if (!this.validateForm()) return;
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
        validateForm() {
            let valid = true;
            this.form.errors.clear();
            if (this.isNull(this.form.almacenId, true)) {
                this.form.errors.set('almacenId', 'Seleccione una farmacia');
                valid = false;
            }
            if (this.isNull(this.form.codigo, true)) {
                this.form.errors.set('codigo', 'Seleccione un insumo');
                valid = false;
            }
            if (this.isNull(this.form.fechaInicio, true)) {
                this.form.errors.set('fechaInicio', 'Seleccione una fecha de inicio');
                valid = false;
            }
            if (this.isNull(this.form.fechaFin, true)) {
                this.form.errors.set('fechaFin', 'Seleccione una fecha de fin');
                valid = false;
            }
            if (this.form.fechaInicio > this.form.fechaFin) {
                this.form.errors.set('fechaInicio', 'La fecha de inicio no puede ser mayor a la fecha de fin');
                valid = false;
            }
            return valid;
        },
        openTicket(item) {
            let url = null;
            if (item.MovTipo == 'S') {
                url = `/farmacia/nota/salida/${item.MovNumero}/ticket`
            } else {
                url = `/farmacia/nota/ingreso/${item.MovNumero}/ticket`
            }
            window.open(url, '_blank');
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

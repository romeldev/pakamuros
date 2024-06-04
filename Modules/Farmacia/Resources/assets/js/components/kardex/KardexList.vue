<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <v-btn color="#107D42" dark small @click="print('pdf')" :loading="form.busy">
                <v-icon left>mdi-microsoft-excel</v-icon>
                EXPORTAR EXCEL
            </v-btn>
            <v-btn color="error" small outlined @click="print('pdf')" :loading="form.busy">
                <VueIcon icon="mdi-file-pdf-box" left></VueIcon>
                EXPORTAR PDF
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row dense class="pa-3">
                <v-col md="2">
                    <v-autocomplete label="Farmacia" :items="meta['almacenes']" v-model="form.almacenId"
                        hide-details="auto" dense outlined :error-messages="form.errors.get('almacenId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field label="Lote" v-model="form.lote" hide-details="auto" dense outlined clearable
                        @keydown.enter="getData()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify"
                        @keydown.enter="getData()" @click:append="$refs.seleccionfarmref.openModal()"
                        :error-messages="form.errors.get('codigo')" v-model="form.codigo" label="Codigo Insumo">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details="auto" dense
                        :error-messages="form.errors.get('fechaInicio')" outlined @change="getData()"
                        @keydown.enter="getData()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details="auto" dense
                        outlined :error-messages="form.errors.get('fechaFin')" @change="getData()"
                        @keydown.enter="getData()">
                    </v-text-field>
                </v-col>
            </v-row>
            <v-data-table :headers="headers" :items="items" @dblclick:row="openTicket">
                <template v-slot:item.FechaVencimiento="{ item }">
                    {{ $moment(item.FechaVencimiento, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY") }}
                </template>
            </v-data-table>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
        </CModalFarmInsumo>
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
        items: [],
        saldoIni: 0,
        ingresos: 0,
        salidas: 0,
        form: new Form({
            almacenId: null,
            lote: null,
            codigo: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: 'Tipo', value: 'MovTipo' },
            { text: 'N°Mov', value: 'MovNumero' },
            { text: 'Salida', value: 'Ingreso' },
            { text: 'Salida', value: 'Salida' },
            { text: 'Saldo', value: 'Saldo' },
            { text: 'Origen', value: 'Origen' },
            { text: 'Destino', value: 'Destino' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'N° Documento', value: 'NroDoc' },
            { text: 'Concepto', value: 'TipoConcepto' },
            { text: 'TipoOperacion', value: 'TipoOperacion' },
            { text: 'Lote', value: 'Lote' },
            { text: 'F.Venc.', value: 'FechaVencimiento' },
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
        async getData(reset = true) {
            if (!this.validateForm()) return;
            try {
                this.form.busy = true;
                let { data } = await axios.get(`${this.apiUrl}`, { params: this.form.data() });
                this.items = data.records;
                this.saldoIni = data.saldoIni;
                this.ingresos = data.ingresos;
                this.salidas = data.salidas;
                if (this.items.length > 0) {
                    //insert to init of array
                    this.items.unshift({ 'Saldo': this.saldoIni })
                    this.items.push({ 'Ingreso': this.ingresos, 'Salida': this.salidas })
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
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
        openTicket(target, { item }) {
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

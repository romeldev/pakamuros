<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()" :loading="form.busy"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <!-- <v-btn color="success" small outlined @click="print('excel')" :loading="form.busy">
                            <VueIcon icon="mdi-microsoft-excel" left></VueIcon>
                            EXPORTAR EXCEL
                        </v-btn> -->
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
                            hide-details="auto" dense outlined clearable
                            :error-messages="form.errors.get('IdTipoSalida')">
                        </v-autocomplete>
                    </v-col>
                    <v-col md="2">
                        <v-text-field dense hide-details="auto" outlined
                            @keydown.enter="getData()" type="datetime-local"
                            v-model="form.fechaInicio" label="Fecha inicial">
                        </v-text-field>
                    </v-col>
                    <v-col md="2">
                        <v-text-field dense hide-details="auto" outlined
                            @keydown.enter="getData()" type="datetime-local"
                            v-model="form.fechaFin" label="Fecha final">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <v-data-table :headers="headersComp" :items="records">
                <template v-slot:item.FechaVencimiento="{ item }">
                    {{ item.FechaVencimiento ? $moment(item.FechaVencimiento, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY") :
                null }}
                </template>
            </v-data-table>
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
        apiUrl: "/farmacia/reportes/informe-consumo-integrado",
        title: "Informe de consumo integrado",
        icon: "mdi-swap-vertical",
        permissions: "NS",
        records: [],
        form: new Form({
            almacenId: null,
            codigo: null,
            IdTipoSalida: null,
            fechaInicio: moment().startOf('day').format('YYYY-MM-DD HH:mm'),
            fechaFin: moment().endOf('day').format('YYYY-MM-DD HH:mm')
        }),
        meta: [],
        headers: [
            { text: 'ID', value: 'IdProducto', sortable: true },
            { text: 'Codigo', value: 'Codigo', sortable: true },
            { text: 'TipoSalida', value: 'TipoSalida', sortable: true },
            { text: 'Insumo', value: 'Insumo', sortable: true },
            { text: 'Venta', value: 'Venta', sortable: true },
            { text: 'Sis', value: 'Sis', sortable: true },
            { text: 'InterSan', value: 'InterSan', sortable: true },
            { text: 'FacPerd', value: 'FacPerd', sortable: true },
            { text: 'DefNac', value: 'DefNac', sortable: true },
            { text: 'Exo', value: 'Exo', sortable: true },
            { text: 'Soat', value: 'Soat', sortable: true },
            { text: 'CredHosp', value: 'CredHosp', sortable: true },
            { text: 'OtrosConv', value: 'OtrosConv', sortable: true },
            { text: 'Devolucion', value: 'Devolucion', sortable: true },
            { text: 'Vencido', value: 'Vencido', sortable: true },
            { text: 'Merma', value: 'Merma', sortable: true },
            { text: 'Distri', value: 'Distri', sortable: true },
            { text: 'Transf', value: 'Transf', sortable: true },
            { text: 'VentaInst', value: 'VentaInst', sortable: true },
            { text: 'DevVen', value: 'DevVen', sortable: true },
            { text: 'DevMerma', value: 'DevMerma', sortable: true },
            { text: 'OtrasSal', value: 'OtrasSal', sortable: true },
            { text: 'Total', value: 'Total', sortable: true },
            { text: 'StockFin', value: 'StockFin', sortable: true },
            { text: 'FecExp', value: 'FecExp', sortable: true },
            { text: 'Requerimiento', value: 'Requerimiento', sortable: true },
            { text: 'DoSaldo', value: 'DoSaldo', sortable: true },
            { text: 'DoIngre', value: 'DoIngre', sortable: true },
            { text: 'DoCon', value: 'DoCon', sortable: true },
            { text: 'DoOtr', value: 'DoOtr', sortable: true },
            { text: 'DoTot', value: 'DoTot', sortable: true },
            { text: 'DoStk', value: 'DoStk', sortable: true },
            { text: 'DoFecExp', value: 'DoFecExp', sortable: true}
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
        this.getData();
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
                console.log(data)
                this.records = data;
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
            this.form.errors.clear();
            if (this.isNull(this.form.almacenId, true)) {
                this.form.errors.set('almacenId', 'Seleccione una farmacia');
            }
            if (this.isNull(this.form.fechaInicio, true)) {
                this.form.errors.set('fechaInicio', 'Seleccione una fecha de inicio');
            }
            if (this.isNull(this.form.fechaFin, true)) {
                this.form.errors.set('fechaFin', 'Seleccione una fecha de fin');
            }
            if (this.form.fechaInicio > this.form.fechaFin) {
                this.form.errors.set('fechaInicio', 'La fecha de inicio no puede ser mayor a la fecha de fin');
            }
            return !this.form.errors.any()
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

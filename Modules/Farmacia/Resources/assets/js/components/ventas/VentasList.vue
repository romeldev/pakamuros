<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can('Ventas', 'A')">
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="#107D42" dark small @click="print('excel')" :loading="form.busy">
                            <v-icon left>mdi-microsoft-excel</v-icon>
                            EXPORTAR EXCEL
                        </v-btn>
                        <v-btn color="primary" small outlined @click="$emit('click:crud')">
                            <v-icon left>mdi-plus</v-icon>
                            Nuevo
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="Farmacia" :items="almacenes" v-model="form.almacenId" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col md="2">
                        <v-autocomplete label="Vendedor" :items="vendedores" v-model="form.IdEmpleado" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Cuenta" v-model="form.idCuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Comprobante" v-model="form.docNumero" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" v-if="!form.preventa">
                        <v-text-field label="N° Mov" v-model="form.movimiento" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" v-if="form.preventa">
                        <v-text-field label="DocIdentidadExt" v-model="form.DocIdentidadExt" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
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
                    <v-col cols="12" md="2" v-if="!form.preventa">
                        <v-select label="Tipo Financiamiento" :items="financiamientos"
                            v-model="form.idFuenteFinanciamiento" item-text="Descripcion"
                            item-value="IdFuenteFinanciamiento" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-checkbox v-model="form.preventa" label="PreVenta" class="fix-check-lbl"
                            @change="getData()"></v-checkbox>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form" @dblclick:row="ticket">

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize }}
                </template>

                <template slot="Usuario" slot-scope="{ item }">
                    {{ item.Usuario | capitalize }}
                </template>

                <template slot="FarmaciaOrigen" slot-scope="{ item }">
                    {{ item.FarmaciaOrigen | capitalize }}
                </template>

                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" :hiddeEdit="!item.CanEdit"
                        :hiddeDelete="!item.CanDelete" :permissions="permissions">
                        <template #body.append>
                            <v-list-item title="Ticket" @click="ticket(item)">
                                <v-icon small left class="warning--text">mdi-invoice-text-outline</v-icon>
                                <v-list-item-title class="warning--text">Ticket</v-list-item-title>
                            </v-list-item>
                        </template>
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
            <ModalProductoVencido ref="ProductoVencido" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        title: "FARMACIA - VENTAS",
        icon: "gif-jeringuilla",
        permissions: "Ventas",
        form: new Form({
            SeeMore: true,
            hc: null,
            preventa: false,
            almacenId: null,
            idCuenta: null,
            docNumero: null,
            movimiento: null,
            DocIdentidadExt: null,
            idFuenteFinanciamiento: null,
            IdEmpleado: null,
            fechaInicio: moment().format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: 'N° Comprobante', value: 'DocumentoNumero' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Tipo Financiamiento', value: 'TipoFinanciamiento' },
            { text: 'N° Cuenta', value: 'IdCuenta' },
            { text: 'Total', value: 'Total' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'N° Archivo', value: 'NroHistoriaClinica' },
            { text: 'IdPreVenta', value: 'IdPreVenta' },
            { text: 'Usuario', value: 'Usuario' },
            { text: 'Farmacia Origen', value: 'FarmaciaOrigen' },
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
        ],
    }),
    computed: {
        ...mapState({
            _almacenes: state => state.farmacia.maestras.meta.almacenes || [],
            financiamientos: state => state.farmacia.maestras.meta.financiamientos || [],
            vendedores: state => state.farmacia.maestras.meta.vendedores || [],
        }),
        headersComp() {
            let headers = this.headers;
            if (this.form.almacenId) {
                headers = headers.filter(x => x.value != 'FarmaciaOrigen');
            }
            if (this.form.idFuenteFinanciamiento) {
                headers = headers.filter(x => x.value != 'TipoFinanciamiento');
            }
            if (this.form.preventa) {
                headers = headers.filter(x => x.value != 'DocumentoNumero');
                headers.unshift({ text: 'N°PreVenta', value: 'PreventaNumero' });
            }
            return headers;
        },
        apiUrl() {
            return this.form.preventa ? '/farmacia/preventa' : '/farmacia/venta';
        },
        almacenes(){
            return this._almacenes.filter(x => x.esFarmacia);
        }
    },
    created() {
        this.getMaestras();
    },
    methods: {
        ...mapActions({
            getMaestras: "farmacia/maestras/FETCH_MAESTRAS",
        }),
        clearPaciente() {
            this.form.hc = null;
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        ticket(item) {
            let url = `${this.apiUrl}/${this.form.preventa ? item.IdPreVenta : item.MovNumero}/ticket`
            this.$refs.PrintTicket.open(url)
        },
        async onPrint(mode) {
            await this.$refs.PrintTicket.onPrint(mode)
        },
        print(formato) {
            let params = QueryString.stringify(this.form.data());
            let url = `/farmacia/venta/export/${formato}?${params}`;
            if (formato === 'pdf') {
                this.$refs.PrintTicket.open(url);
            } else {
                window.open(url, '_blank');
            }
        },
    },
};
</script>
<style scoped>
.fix-check-lbl {
    margin-top: 0px !important;
    margin-bottom: 0px !important;
}
.fix-check-lbl>>>label {
    margin-top: 0px !important;
    margin-bottom: 0px !important;
}
</style>

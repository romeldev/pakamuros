<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable :crud="$can('Ventas', 'A')" @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="FARMACIA" :items="almacenes" v-model="form.almacenId" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="CUENTA" v-model="form.idCuenta" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N°DOCUMENTO" v-model="form.docNumero" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="FECHA INICIAL" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="FECHA FINAL" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" v-if="!form.preventa">
                        <v-select label="FINANCIAMIENTO" :items="financiamientos" v-model="form.idFuenteFinanciamiento"
                            item-text="Descripcion" item-value="IdFuenteFinanciamiento" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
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
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch saveQuery loadQuery
                :filters="form" @dblclick:row="ticket">
                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD-MM-YYYY HH:mm") }} <v-icon>mdi-invoice
                    </v-icon>
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" :hiddeEdit="!item.CanEdit || true"
                        :hiddeDelete="!item.CanDelete" :permissions="permissions">
                        <template #body.preprend>
                            <v-btn fab x-small color="success" title="TICKET" @click="ticket(item)">
                                <v-icon>mdi-file-document </v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        title: "FARMACIA-VENTAS",
        icon: "gif-jeringuilla",
        permissions: "Ventas",
        form: new Form({
            hc: null,
            preventa: false,
            almacenId: null,
            idCuenta: null,
            docNumero: null,
            idFuenteFinanciamiento: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: 'N°', value: 'DocumentoNumero' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Producto/Plan', value: 'TipoFinanciamiento' },
            { text: 'N°Cuenta', value: 'IdCuenta' },
            { text: 'Total', value: 'Total' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'HC', value: 'NroHistoriaClinica' },
            { text: 'IdPreVenta', value: 'IdPreVenta' },
            { text: 'Usuario', value: 'Usuario' },
            { text: 'FarmaciaOrigen', value: 'FarmaciaOrigen' },
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
        ],
    }),
    computed: {
        ...mapState({
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
            financiamientos: state => state.farmacia.maestras.meta.financiamientos || [],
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
    },
    created() {
        let temp = this.loadQueryFilter(this.form);
        this.form = temp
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
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

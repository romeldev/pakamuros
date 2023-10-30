<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable :crud="$can('Ventas', 'A')">
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="FARMACIA" :items="almacenes" v-model="form.almacenId" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <SearchPacienteMenu @selected="handlePaciente($event)" ref="pacienteMenu">
                            <template v-slot:activator>
                                <v-text-field label="# HC" v-model="form.hc" hide-details dense outlined clearable
                                    append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                                    @click:append="$refs.pacienteMenu.openEvent()" @click:clear="clearPaciente"
                                    @keydown.enter="getData()">
                                </v-text-field>
                            </template>
                        </SearchPacienteMenu>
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
                    <v-col cols="12" md="2">
                        <v-select label="FINANCIAMIENTO" :items="financiamientos" v-model="form.idFuenteFinanciamiento"
                            item-text="Descripcion" item-value="IdFuenteFinanciamiento" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch saveQuery loadQuery :filters="form">
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" />
                    <!-- <v-btn fab x-small outlined color="success" title="Visualizar">
                        <v-icon x-small color="success"> mdi-eye </v-icon>
                    </v-btn> -->
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/farmacia/venta",
        },
    },
    data: () => ({
        title: "FARMACIA-VENTAS",
        icon: "gif-jeringuilla",
        form: new Form({
            hc: null,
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
            { text: 'N°Cuenta', value: 'IdCuentaAtencion' },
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
            financiamientos: state => state.farmacia.maestras.meta.financiamientos  || [],
        }),
        headersComp() {
            if (this.form.almacenId) {
                return this.headers.filter(x => x.value != 'FarmaciaOrigen');
            }
            return this.headers;
        }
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
        getData() {
            this.$refs.dataTable.getRecords()
        }
    },
};
</script>

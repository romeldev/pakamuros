<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="success" small outlined @click="print('excel')" :loading="form.busy">
                            <VueIcon icon="mdi-microsoft-excel" left></VueIcon>
                            EXPORTAR EXCEL
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete dense hide-details outlined :items="meta.farmacias" clearable
                            v-model="form.farmaciaId" label="Farmacia">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details outlined :items="meta.medicos" clearable
                            v-model="form.empleadoId" label="Medicos">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details outlined :items="meta.estados" clearable
                            v-model="form.estadoId" label="Estado">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details outlined clearable v-model="form.atencionIds" label="Cuentas">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense hide-details outlined clearable v-model="form.DocumentoNumero"
                            label="N° Documento">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details="auto"
                            dense :loading="form.busy" :error-messages="form.errors.get('fechaInicio')" outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details="auto" dense
                            clearable :loading="form.busy" outlined :error-messages="form.errors.get('fechaFin')"
                            @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-title>
        <v-card-text>
            <CDataTable :apiResource="apiResource" ref="dataTable" :headers="headers" queryActions
                :filters="form.data()" autoSearch>
                <template slot="servicioIngreso" slot-scope="{ item }">
                    <div>{{ item.servicioIngreso }}</div>
                    <v-chip small :color="item.tipoServicioColor" label>{{ item.tipoServicioText }}</v-chip>
                </template>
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
import { mapActions } from "vuex";
export default {
    name: "FarmRecetasDiarias",
    data: () => ({
        icon: "mdi-file-document",
        title: "Recetas Diarias",
        donwload: false,
        apiResource: "/farmacia/reportes/recetas",
        meta: [],
        form: new Form({
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            empleadoId: null,
            estadoId: null,
            DocumentoNumero: null,
            farmaciaId: null,
            atencionIds: null,
            codigo: null,
        }),
        headers: [
            { text: "N°Receta", align: "start", sortable: false, value: "idReceta", },
            { text: "F.Reg.Receta", align: "start", sortable: false, value: "fechaRegReceta", },
            { text: "F.Despacho", align: "start", sortable: false, value: "fechaRegDespacho", },
            { text: "N° Mov", align: "start", sortable: false, value: "movNumero", },
            { text: "Concepto", align: "start", sortable: false, value: "tipoConcepto", },
            { text: "TipoOperacion", align: "start", sortable: false, value: "tipoOperacion", },
            { text: "N° Doc", align: "start", sortable: false, value: "DocumentoNumero", },
            { text: "Farmacia", align: "start", sortable: false, value: "origen", },
            { text: "Prescriptor", align: "start", sortable: false, value: "prescriptor", },
            { text: "Serv.Ing", align: "start", sortable: false, value: "servicioIngreso", },
            { text: "Paciente", align: "start", sortable: false, value: "pacienteName", },
            { text: "Telefono", align: "start", sortable: false, value: "telefono", },
            { text: "N°Cuenta", align: "start", sortable: false, value: "idAtencion", },
            { text: "FF", align: "start", sortable: false, value: "fuenteFinanciamiento", },
            { text: "Estado", align: "start", sortable: false, value: "estado", },
            { text: "Dispensador", align: "start", sortable: false, value: "dispensador", },
        ]
    }),
    computed: {
        empleadosSelected: {
            get() {
                return JSON.parse(this.filters.empleadosId);
            },
            set(val) {
                if (val.length > 0) {
                    this.filters.empleadosId = JSON.stringify(val);
                } else {
                    this.filters.empleadosId = null;
                }
            },
        },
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
        generateDoc(id) {
            window.open(`/${this.apiResource}/print/${id}`, "_blank");
        },
        print(formato) {
            let params = QueryString.stringify(this.form.data());
            let url = `${this.apiResource}/export/${formato}?${params}`;
            if (formato === 'pdf') {
                this.$refs.PrintTicket.open(url);
            } else {
                window.open(url, '_blank');
            }
        },
        async getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('reportRecetasDiarias');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
    },
};
</script>

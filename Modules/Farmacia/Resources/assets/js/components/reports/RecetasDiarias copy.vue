<template>
    <v-card elevation="0">
        <v-card-title>
            <c-basic-filters :form.sync="filters" :resource="apiResource" :donwload="donwload" :pdf='false'
                @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                @crudClicked="$refs.seleccionformref.openForm($event)">
                <template v-slot:title>
                    RECETAS DIARIAS
                </template>
                <template slot="filters" slot-scope="{ meta }">
                    <div class="col-md-2 col-lg-2">
                        <v-autocomplete dense hide-details outlined :items="meta.farmacias" clearable
                            v-model="filters.farmaciaId" label="Farmacia"></v-autocomplete>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-autocomplete dense hide-details outlined :items="meta.medicos" clearable
                            v-model="filters.empleadoId" label="Medicos"></v-autocomplete>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-autocomplete dense hide-details outlined :items="meta.estados" clearable
                            v-model="filters.estadoId" label="Estado"></v-autocomplete>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field dense hide-details outlined clearable v-model="filters.atencionIds"
                            label="Cuentas"></v-text-field>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <v-text-field dense hide-details outlined clearable v-model="filters.DocumentoNumero"
                            label="N° Documento"></v-text-field>
                    </div>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text class="py-1">
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters"
                :donwload.sync="donwload" ref="seleccionfiltersref">
                <template slot="servicioIngreso" slot-scope="{ item }">
                    <div>{{ item.servicioIngreso }}</div>
                    <v-chip small :color="item.tipoServicioColor" label>{{ item.tipoServicioText }}</v-chip>
                </template>
                <template slot="estado" slot-scope="{ item }">
                    <c-state :values="item.estado" small></c-state>
                </template>
            </c-simple-data-table>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
        </CModalFarmInsumo>
    </v-card>
</template>

<script>
export default {
    name: "FarmRecetasDiarias",
    data: () => ({
        donwload: false,
        apiResource: "farmacia/reportes/recetas",
        headers: [],
        filters: {
            period: "date",
            date_start: Moment().format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            empleadoId: null,
            estadoId: null,
            DocumentoNumero: null,
            farmaciaId: null,
            atencionIds: null,
            codigo: null,
        },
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
    mounted() {
        this.headers = [
            {
                text: "N°Receta",
                align: "start",
                sortable: false,
                value: "idReceta",
            },
            {
                text: "F.Reg.Receta",
                align: "start",
                sortable: false,
                value: "fechaRegReceta",
            },
            {
                text: "F.Despacho",
                align: "start",
                sortable: false,
                value: "fechaRegDespacho",
            },
            {
                text: "N° Mov",
                align: "start",
                sortable: false,
                value: "movNumero",
            },
            {
                text: "Concepto",
                align: "start",
                sortable: false,
                value: "tipoConcepto",
            },
            {
                text: "TipoOperacion",
                align: "start",
                sortable: false,
                value: "tipoOperacion",
            },
            {
                text: "N° Doc",
                align: "start",
                sortable: false,
                value: "DocumentoNumero",
            },
            {
                text: "Farmacia",
                align: "start",
                sortable: false,
                value: "origen",
            },
            {
                text: "Prescriptor",
                align: "start",
                sortable: false,
                value: "prescriptor",
            },
            {
                text: "Serv.Ing",
                align: "start",
                sortable: false,
                value: "servicioIngreso",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "pacienteName",
            },
            {
                text: "Telefono",
                align: "start",
                sortable: false,
                value: "telefono",
            },
            {
                text: "N°Cuenta",
                align: "start",
                sortable: false,
                value: "idAtencion",
            },
            {
                text: "FF",
                align: "start",
                sortable: false,
                value: "fuenteFinanciamiento",
            },
            {
                text: "Estado",
                align: "start",
                sortable: false,
                value: "estado",
            },
            {
                text: "Dispensador",
                align: "start",
                sortable: false,
                value: "dispensador",
            },
        ];
    },
    methods: {
        selectedInsumo(event) {
            this.filters.codigo = event.Codigo;
        },
        generateDoc(id) {
            window.open(`/${this.apiResource}/print/${id}`, "_blank");
        },
    },
};
</script>

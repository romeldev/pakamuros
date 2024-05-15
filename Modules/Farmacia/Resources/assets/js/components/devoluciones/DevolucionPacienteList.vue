<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="success" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <v-btn color="error" small outlined @click="print('pdf')" :loading="form.busy">
                            <VueIcon icon="mdi-file-pdf-box" left></VueIcon>
                            EXPORTAR
                        </v-btn>
                        <v-btn color="success" small outlined @click="print('excel')" :loading="form.busy">
                            <VueIcon icon="mdi-file-excel-outline" left></VueIcon>
                            EXPORTAR
                        </v-btn>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="Farmacia" :items="almacenes" v-model="form.almacenId" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col md="2">
                        <v-autocomplete label="Personal" :items="meta.empleados" v-model="form.empleadoId" hide-details
                            dense outlined clearable></v-autocomplete>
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
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headersComp" autoSearch queryActions
                :filters="form">
                <template slot="AlmacenOrigen" slot-scope="{ item }">
                    {{ item.AlmacenOrigen | capitalize }}
                </template>

                <template slot="AlmacenDestino" slot-scope="{ item }">
                    {{ item.AlmacenDestino | capitalize }}
                </template>

                <template slot="Empleado" slot-scope="{ item }">
                    {{ item.Empleado | capitalize }}
                </template>

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>

                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial hiddeEdit :hiddeDelete="hiddeDelete(item)"
                        @click="$emit('click:crud', $event, item)" :permissions="permissions">
                        <template #body.prepend>
                            <v-btn v-if="$can(permissions, 'C')" fab x-small color="success" title="TICKET"
                                @click="ticket(item)">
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
        apiUrl: "/farmacia/reportes/devoluciones-paciente",
        title: "DEVOLUCIONES-PACIENTE",
        icon: "mdi-clipboard-arrow-down-outline",
        permissions: "NI",
        form: new Form({
            almacenId: null,
            empleadoId: null,
            comprobante: null,
            movNumero: null,
            documentoNumero: null,
            idCuenta: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'N° Movimiento', value: 'MovNumero' },
            { text: 'Tipo', value: 'MovTipo' },
            { text: 'Origen', value: 'AlmacenOrigen' },
            { text: 'Destino', value: 'AlmacenDestino' },
            { text: 'Tipo Doc.', value: 'TipoDocAbreviatura' },
            { text: 'N° Documento', value: 'DocumentoNumero' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Concepto', value: 'TipoConcepto' },
            { text: 'Total', value: 'Total' },
            { text: 'N° Cuenta', value: 'Cuenta' },
            { text: 'Empleado', value: 'Empleado' },
            { text: 'Fecha', value: 'FechaCreacion' },
            // { text: '', value: 'actions', sortable: false, "width": "1rem" },
        ],
    }),
    computed: {
        ...mapState({
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
        }),
        headersComp() {
            let headers = this.headers;
            if (this.form.almacenId) {
                headers = headers.filter(x => x.value != 'AlmacenDestino');
            }
            return headers;
        },
    },
    created() {
        this.getMaestras();
        this.getResources();
    },
    methods: {
        ...mapActions({
            getMaestras: "farmacia/maestras/FETCH_MAESTRAS",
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
                let { data } = await this.fetchCommon('getListDevolucionesPaciente');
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
        hiddeDelete(item) {
            return item.EstadoId == 0 || ([4, 19].includes(item.IdTipoConcepto));
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col md="2">
                        <v-autocomplete label="Farmacia" :items="almacenes" v-model="form.almacenId" hide-details dense
                            outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col md="2">
                        <v-autocomplete label="Concepto" :items="meta.conceptos" v-model="form.conceptoId" hide-details
                            dense outlined clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Comprobante" v-model="form.comprobante" hide-details dense outlined
                            clearable @keydown.enter="getData()" placeholder="B001-000000">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Movimiento" v-model="form.movNumero" hide-details dense
                            v-mask="'################'" outlined clearable @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Documento" v-model="form.documentoNumero" hide-details dense outlined
                            clearable @keydown.enter="getData()">
                        </v-text-field>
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

                <template slot="TipoConcepto" slot-scope="{ item }">
                    {{ item.TipoConcepto | capitalize }}
                </template>

                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                </template>
                <template  #EstadoRecepcion="{ item }">
                    <v-chip v-if="!isNull(item.EstadoRecepcion)" :color="item.EstadoRecepcionColor" label outlined small>{{ item.EstadoRecepcion }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial hiddeEdit :hiddeDelete="item.EstadoId == 0" @click="$emit('click:crud', $event, item)"
                        :permissions="permissions">
                        <template #body.prepend>
                            <v-btn v-if="$can(permissions, 'C')" fab x-small color="success" title="TICKET"
                                @click="formato(item)">
                                <v-icon>mdi-file-document</v-icon>
                            </v-btn>
                            <v-btn v-if="$can(permissions, 'C')" fab x-small color="warning" title="OFICIO"
                                @click="formato(item, 'oficio')">
                                <v-icon>mdi-file</v-icon>
                            </v-btn>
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
        apiUrl: "/farmacia/nota/salida",
        title: "FARMACIA-NOTA-SALIDA",
        icon: "mdi-clipboard-arrow-up-outline",
        permissions: "NSF",
        form: new Form({
            almacenId: null,
            conceptoId: null,
            comprobante: null,
            movNumero: null,
            documentoNumero: null,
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
            { text: 'EstadoRecepcion', value: 'EstadoRecepcion' },
            { text: 'Concepto', value: 'TipoConcepto' },
            { text: 'Total', value: 'Total' },
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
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
                let { data } = await this.fetchCommon('getListNotaSalida');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        formato(item, formato = 'ticket') {
            let url = `${this.apiUrl}/${item.MovNumero}/${formato}`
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

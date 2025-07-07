<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" filter
                clearable crud>
                <template #crud>
                    <v-col cols="auto">
                        <v-spacer></v-spacer>
                        <template v-if="!IdGestioncaja">
                            <v-btn color="primary" small class="mr-2" @click="openOpeningForm()" :loading="loading"
                                :disabled="!$canPermissions('Caja - Realizar Apertura')">
                                <v-icon left>mdi-cash-register</v-icon>
                                ABRIR CAJA
                            </v-btn>
                        </template>
                        <template v-else>
                            <v-btn color="primary" small class="mr-2" @click="openDocForm()" :loading="loading"
                                :disabled="!can('GestionCaja', 'Agregar')">
                                <v-icon left>mdi-receipt-text-plus-outline</v-icon>
                                NUEVO COMPROBANTE
                            </v-btn>
                            <v-btn color="success" small class="mr-2" @click="closeOpening()" :loading="loading"
                                :disabled="!$canPermissions('Caja - Realizar Cierre')">
                                <v-icon left>mdi-cash-register</v-icon>
                                CERRAR CAJA
                            </v-btn>
                        </template>
                    </v-col>
                </template>
                <template #body.append>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-autocomplete v-model="filters.serie" :items="meta['series']" label="Serie" hide-details outlined
                            dense clearable />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-text-field v-model="filters.numero" label="N° Comprobante" hide-details outlined dense v-mask="'############'"
                            clearable @keydown.enter="getData()" />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-text-field label="N° Archivo" hide-details outlined dense v-model="filters.hc"
                            append-icon="mdi-account-search-outline" clearable clear-icon="mdi-close-circle"
                            @click:append="buscarPaciente" @click:clear="limpiarVista"
                            v-on:keyup.enter="buscarPaciente" />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-text-field v-model="filters.RUC" label="N° Documento Identidad" hide-details outlined dense
                            clearable @keydown.enter="getData()" />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-text-field v-model="filters.Cuenta" v-mask="'#############'" label="N° Cuenta" hide-details
                            outlined dense clearable @keydown.enter="getData()" />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-select v-model="filters.estado_id" :items="meta['estados']" label="Estado" hide-details
                            outlined dense clearable />
                    </v-col>
                    <v-col cols="12" sm="6" md="6" class="custom-campo custom-campoMD">
                        <v-autocomplete v-model="filters.cajero_id" :items="meta['cajeros']" label="Cajero" hide-details
                            outlined dense clearable />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-autocomplete v-model="filters.caja_id" :items="meta['cajas']" label="Caja" hide-details outlined
                            dense clearable />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo custom-campoMD">
                        <v-select v-model="filters.turno_id" :items="meta['turnos']" label="Turno" hide-details outlined
                            dense clearable />
                    </v-col>
                    <v-col cols="6" sm="6" md="6" class="custom-campo custom-campoMD">
                        <v-text-field v-model="filters.razon" label="Razón Social" hide-details outlined dense clearable
                            @keydown.enter="getData()" />
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="custom-campo">
                        <v-text-field label="Fecha Inicio" type="date" v-model="filters.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="5" md="3" class="custom-campo">
                        <v-text-field label="Fecha Fin" type="date" v-model="filters.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="py-1">
            <CSimpleDataTable @dblclick:row="openDoc" :apiResource="apiResource" :filters="filters.data()"
                :donwload.sync="donwload" :headers="headers" ref="dataRef">

                <template slot="RazonSocial" slot-scope="{ item }">
                    {{ item.RazonSocial | capitalize }}
                </template>

                <template slot="razon_social_receptor" slot-scope="{ item }">
                    {{ item.razon_social_receptor | capitalize }}
                </template>

                <template slot="cajaTurno_text" slot-scope="{ item }">
                    {{ item.cajaTurno_text | capitalize }}
                </template>

                <template slot="caja_text" slot-scope="{ item }">
                    {{ item.caja_text | capitalize }}
                </template>

                <template slot="cajero_text" slot-scope="{ item }">
                    {{ item.cajero_text | capitalize }}
                </template>

                <template slot="paciente_text" slot-scope="{ item }">
                    {{ item.paciente_text | capitalize }}
                </template>

                <template slot="farmacia_text" slot-scope="{ item }">
                    {{ item.farmacia_text | capitalize }}
                </template>

                <template slot="FechaCobranza" slot-scope="{ item }">
                    <!-- {{ $moment(item.FechaCobranza, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }} -->
                    {{ item.FechaEmision ? $moment(item.FechaEmision).format('DD/MM/YYYY HH:mm') : '' }}
                </template>

                <template slot="estadoComprobante_text" slot-scope="{ item }">
                    <v-chip :color="estadoColor(item)" x-small>{{
                item.estadoComprobante_text
            }}</v-chip>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn v-bind="attrs" v-on="on" icon small>
                                <v-icon small>mdi-cog</v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="openCreditNote(item)">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>
                                        mdi-file-document
                                    </v-icon>
                                    Nota Crédito
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CSimpleDataTable>
        </v-card-text>
        <CModalPaciente ref="pacRef" @selected="loadData"></CModalPaciente>
        <DocumentDialog ref="docRef"></DocumentDialog>
        <DocumentForm ref="docFormRef" @click:emitir="handleNewDoc"></DocumentForm>
        <CreditNoteForm ref="creditNoteFormRef" @event:succes="handleComprobante"></CreditNoteForm>
        <OpeningForm ref="openingRef"></OpeningForm>
    </v-card>
</template>

<script>
import DocumentDialog from "@moduleCaja/components/gestion/DocumentDialog.vue";
import CreditNoteForm from "@moduleCaja/components/gestion/CreditNoteForm.vue";
import OpeningForm from "@moduleCaja/components/gestion/OpeningForm.vue";
import DocumentForm from "@moduleCaja/components/gestion/DocumentForm.vue";
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        DocumentDialog,
        CreditNoteForm,
        OpeningForm,
        DocumentForm
    },
    data: () => ({
        icon: "mdi-cash-register",
        title: "CAJA - GESTION",
        permissions: "GestionCaja",
        donwload: false,
        apiResource: "caja/gestion",
        headers: [],
        meta: [],
        filters: new Form({
            period: "between_dates",
            tipo_periodo: "fecha_admision",
            fechaInicio: Moment().startOf("month").format("YYYY-MM-DD"),
            fechaFin: Moment().format("YYYY-MM-DD"),
            razon: null,
            serie: null,
            numero: null,
            RUC: null,
            Cuenta: null,
            hc: null,
            caja_id: null,
            turno_id: null,
            estado_id: null,
        }),
    }),
    computed: {
        ...mapGetters({
            IdGestioncaja: "caja/opening/GET_ID_GESTION_CAJA",
            IdTurno: "caja/opening/GET_ID_TURNO",
            IdCaja: "caja/opening/GET_ID_CAJA",
            loading: "caja/opening/GET_LOADING",
            cajaText: "caja/opening/GET_CAJA_TEXT",
        }),
    },
    created() {
        this.fetchApertura();
        this.getMeta();
        this.headers = [
            { text: "N° Serie", value: "NroSerie", align: 'center' },
            { text: "N° Documento", value: "NroDocumento", align: 'center' },
            { text: "Total", value: "Total", align: 'center' },
            { text: "Paciente", value: "RazonSocial" },
            { text: "Razón Social", value: "razon_social_receptor" },
            { text: "Turno", value: "cajaTurno_text", align: 'center' },
            { text: "Caja", value: "caja_text", align: 'center' },
            { text: "Cajero", value: "cajero_text" },
            { text: "Forma Pago", value: "formaPago_text", align: 'center' },
            // { text: "Paciente", value: "paciente_text" },
            { text: "N° Archivo", value: "NroHistoriaClinica", align: 'center' },
            { text: "N° Cuenta", value: "IdCuentaAtencion", align: 'center' },
            { text: "Fecha Emisión", value: "FechaCobranza", align: 'center' },
            { text: "Estado", value: "estadoComprobante_text", align: 'center' },
            { text: "Tipo", value: "tipoOrden_text", align: 'center' },
            { text: "Farmacia", value: "farmacia_text", align: 'center' },
            { text: "Acciones", value: "actions", align: 'center' },
        ];
    },
    methods: {
        ...mapActions({
            fetchApertura: "caja/opening/FETCH_APERTURA",
            clearApertura: "caja/opening/CLEAR_APERTURA",
        }),
        openDoc(data) {
            //window.open(`/caja/document/${data.IdComprobantePago}`, '_blank');
            var baseUrl = window.location.origin;
            let url = `${baseUrl}/caja/document/print/${data.IdComprobantePago}`;
            this.$refs.docRef.open(url);
        },
        openOpeningForm() {
            this.$refs.openingRef.open();
        },
        openDocForm() {
            this.$refs.docFormRef.open();
        },
        openCreditNote(doc) {
            if (doc.IdEstadoComprobante == 4) {
                if (this.can('NotaCredito', 'Agregar')) {
                    this.$refs.creditNoteFormRef.open(doc);
                } else {
                    this.$store.dispatch("SHOW_WARNING", {
                        message: "No tiene permisos para emitir notas de credito",
                    });
                }
            } else {
                var baseUrl = window.location.origin;
                let url = `${baseUrl}/caja/document/nota-credito/` + doc.IdDevolucion;
                this.$refs.docRef.open(url);
            }
        },
        buscarPaciente() {
            this.$refs.pacRef.openModal();
        },
        closeOpening() {
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "CIERRE DE CAJA",
                message: "Estas seguro de realizar esta accion?",
                icon: "question",
                callback: () => {
                    this.saveCloseOpening();
                },
            });
        },
        saveCloseOpening() {
            axios
                .get(`/caja/cerrar`)
                .then(({ data }) => {
                    this.$store.dispatch("SHOW_SUCCESS", {
                        message: data,
                    });
                    this.clearApertura();
                })
                .catch((error) => {
                    this.$store.dispatch("SHOW_ERROR", error);
                });
        },
        limpiarVista() {
            this.filters.hc = null;
        },
        loadData(data) {
            this.filters.hc = data.NroHistoriaClinica;
        },
        handleNewDoc(data) {
            this.$refs.dataRef.getRecordsByFilter(true);
            this.openDoc(data);
        },
        handleComprobante(data) {
            this.$refs.dataRef.getRecordsByFilter(true);
        },
        estadoColor(item) {
            switch (item.IdEstadoComprobante) {
                case 4:
                    return "success";
                case 6:
                    return "warning";
                case 9:
                    return "error";
                default:
                    return "primary";
            }
        },
        async getMeta() {
            try {
                let { data } = await axios.get(`/${this.apiResource}/filter`);
                this.meta = data;
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error)
            }
        },
        async getData() {
            this.$refs.dataRef.getRecordsByFilter(true);
        },
        clearForm() {
            this.filters.reset();
            this.filters.clear();
            this.filters.fechaInicio = Moment().startOf("month").format("YYYY-MM-DD");
            this.filters.fechaFin = Moment().format("YYYY-MM-DD");
            this.getData();
        }
    },
};
</script>

<style>
.scroller {
    max-height: 500px;
    overflow-y: auto;
}
    @media (min-width: 1264px) {  /* breakpoint lg de Vuetify */
        /* .custom-width {
            flex: 0 0 12.5%;  /* 1.5/12 = 12.5% 
            max-width: 12.5%;
        } */
        .custom-campo {
            flex: 0 0 20.00% !important;  /* 2.5/12 = 20.8333% */
            max-width: 20.00% !important;
        }
    }
    @media (min-width: 960px) and (max-width: 1263px) {
        .custom-campoMD {
            flex: 0 0 25% !important;
            max-width: 25% !important;
        }
    }
</style>

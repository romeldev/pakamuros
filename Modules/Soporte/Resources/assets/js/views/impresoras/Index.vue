<template>
    <v-card elevation="0">
        <v-card-title>
            <v-chip small label outlined>
                <v-icon left>mdi-printer-wireless</v-icon>
                Gestion de Impresoras
            </v-chip>
        </v-card-title>
        <v-card-text class="py-1">
            <CSlimDataTable :respHeaders="headers" :items="records"></CSlimDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
    },
    data: () => ({
        donwload: false,
        apiResource: "caja/gestion",
        headers: [],
        records: [],
        filters: {
            period: "between_dates",
            tipo_periodo: "fecha_admision",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            time_start: null,
            date_end: Moment().format("YYYY-MM-DD"),
            time_end: null,
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            serie: null,
            numero: null,
            RUC: null,
            hc: null,
            caja_id: null,
            turno_id: null,
            estado_id: null,
        },
    }),
    computed: {
        ...mapGetters({
            IdGestioncaja: "caja/opening/GET_ID_GESTION_CAJA",
            IdTurno: "caja/opening/GET_ID_TURNO",
            IdCaja: "caja/opening/GET_ID_CAJA",
            loading: "caja/opening/GET_LOADING",
        }),
    },
    created() {
        this.fetchApertura();
        this.headers = [
            { text: "N°Serie", value: "NroSerie" },
            { text: "N°Doc", value: "NroDocumento" },
            { text: "Total", value: "Total" },
            { text: "Raz.Soc.", value: "RazonSocial" },
            { text: "Turno", value: "cajaTurno_text" },
            { text: "Caja", value: "caja_text" },
            { text: "Cajero", value: "cajero_text" },
            { text: "Form.Pago", value: "formaPago_text" },
            { text: "Paciente", value: "paciente_text" },
            { text: "H.C.", value: "NroHistoriaClinica" },
            { text: "N°Cuenta", value: "IdCuentaAtencion" },
            { text: "F.Emision", value: "FechaCobranza" },
            { text: "Estado", value: "estadoComprobante_text" },
            { text: "Tipo", value: "tipoOrden_text" },
            { text: "Farmacia", value: "farmacia_text" },
            { text: "", value: "actions" },
        ];
    },
    methods: {
        ...mapActions({
            fetchApertura: "caja/opening/FETCH_APERTURA",
            clearApertura: "caja/opening/CLEAR_APERTURA",
        }),
        openDoc(data) {
            //window.open(`/caja/document/${data.IdComprobantePago}`, '_blank');
            let url = `/caja/document/print/${data.IdComprobantePago}`;
            this.$refs.docRef.open(url);
        },
        openOpeningForm() {
            this.$refs.openingRef.open();
        },
        openDocForm() {
            this.$refs.docFormRef.open();
        },
        openCreditNote(doc) {
            if (this.can('NotaCredito', 'Agregar') || doc.IdEstadoComprobante != 4) {
                this.$refs.creditNoteFormRef.open(doc);
            } else {
                this.$store.dispatch("SHOW_WARNING", {
                    message: "No tiene permisos para emitir notas de credito",
                });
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
            this.$refs.dataRef.getRecordsByFilter();
            this.openDoc(data);
        },
        handleComprobante(data) {
            this.$refs.dataRef.getRecordsByFilter();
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
    },
};
</script>

<style>
.scroller {
    max-height: 500px;
    overflow-y: auto;
}
</style>

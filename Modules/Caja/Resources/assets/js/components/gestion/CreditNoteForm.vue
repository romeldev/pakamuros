<template>
    <v-dialog v-model="showModal" width="960" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-file-document</v-icon>
                FORMULARIO NOTA CRÉDITO
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()" :loading="form.busy">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <template v-if="showForm">
                        <v-col cols="12" sm="12" md="6">
                            <v-row dense>
                                <v-col cols="6" sm="6">
                                    <v-text-field v-model="form.IdComprobantePago" outlined hide-details="auto" readonly
                                        :error-messages="form.errors.get('IdComprobantePago')" dense>
                                    </v-text-field>
                                </v-col>
                                <v-col cols="6" sm="6">
                                    <v-select v-model="form.IdTipoNota" outlined hide-details="auto"
                                        :items="opcionesTipoNota" label="Tipo Nota Crédito"
                                        :error-messages="form.errors.get('IdTipoNota')" dense>
                                    </v-select>
                                </v-col>
                                <v-col cols="12">
                                    <v-textarea v-model="form.motivoNota" outlined hide-details="auto" rows="6" dense
                                        label="Motivo de Nota Crédito" :error-messages="form.errors.get('motivoNota')">
                                    </v-textarea>
                                </v-col>
                                <v-col cols="12" class="text-right">
                                    <v-btn color="primary" @click="emitirNotaCredito()" :loading="form.busy">
                                        Emitir Nota Crédito
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-col>
                    </template>
                    <v-col cols="12" sm="12" :md="showForm ? 6 : 12">
                        <Document v-if="url" ref="refCDoc" :printable="haveCreditNote" :url="url"></Document>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Document from "./Document";
import { mapGetters, mapMutations, mapState } from "vuex";
export default {
    components: {
        Document,
    },
    data: () => ({
        opcionesTipoNota: [],
        factFmtOptions: [
            { value: "80", text: "80MM" },
            { value: "70", text: "50MM" },
            { value: "60", text: "50MM" },
        ],
        showModal: false,
        form: new Form({
            IdTipoNota: null,
            motivoNota: null,
            IdComprobantePago: null,
            IdGestionCaja: null,
        }),
        document: {},
    }),
    computed: {
        ...mapState({
            defPrintFmt: (state) => state.caja.config.defPrintFmt,
        }),
        ...mapGetters({
            idGestionCaja: "caja/opening/GET_ID_GESTION_CAJA",
        }),
        showForm() {
            return !this.document.IdDevolucion && this.idGestionCaja;
        },
        haveCreditNote() {
            return this.document.IdDevolucion ? true : false;
        },
        url() {
            let url;
            if (this.document.IdComprobantePago) {
                if (this.document.IdDevolucion) {
                    url = '/caja/document/nota-credito/' + this.document.IdDevolucion + '/' + this.defPrintFmt;
                } else {
                    var baseUrl = window.location.origin;
                    url = `${baseUrl}/caja/document/print/${this.document.IdComprobantePago}/${this.defPrintFmt}`;
                }
            }
            return url;
        }
    },
    created() {
        this.opcionesTipoNota = [
            { value: "06", text: "Devolución total" },
            { value: "01", text: "Anulación de la operación" },
        ];
    },
    methods: {
        ...mapMutations({
            setDefaultPrinterFormat: "caja/config/SET_DEF_PRINT_FMT",
        }),
        open(data) {
            this.showModal = true;
            this.$nextTick(() => {
                this.document = data;
                this.form.IdComprobantePago = data.IdComprobantePago;
            });
        },
        close() {
            this.form.reset();
            this.form.clear();
            this.document = {};
            this.showModal = false;
        },
        emitirNotaCredito() {
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "¿Está seguro de emitir la nota de crédito?",
                message: "Esta acción no se puede deshacer",
                callback: () => {
                    this.form.IdGestionCaja = this.idGestionCaja;
                    this.form
                        .post("/caja/document/registrar-notacredito")
                        .then(({ data }) => {
                            this.$store.dispatch("SHOW_SUCCESS", "Nota de crédito emitida correctamente");
                            this.document = data;
                            this.$emit("event:succes", data);
                        })
                        .catch((error) => {
                            this.$store.dispatch("SHOW_ERROR", error);
                        });
                },
            });
        },
        print() {
            let printName = this.$store.getters["caja/opening/GET_IMPRESORA_DEFAULT"];
            let url = this.url;
            this.$store.dispatch('printserver/open', { url, printName })
            this.$emit("printed");
        },
    },
};
</script>

<style scoped>
.v-btn--fab.v-size--small.v-btn--absolute.v-btn--top {
    top: 5px;
    right: 1px;
}
</style>

<template>
    <div class="row">
        <template v-if="haveCreditNote">
            <div class="col-9">
                <v-tabs v-model="tab" center-active>
                    <v-tab>FORMATO (80MM)</v-tab>
                    <v-tab>FORMATO (50MM)</v-tab>
                    <v-tab v-show="false">FORMATO (50MM)</v-tab>
                </v-tabs>
            </div>
            <div class="col-3">
                <v-btn outlined color="primary" @click="print()">
                    <v-icon>mdi-printer</v-icon>IMPRIMIR
                </v-btn>
            </div>
        </template>
        <template v-if="showForm">
            <div class="col-md-6">
                <div class="row mt-4">
                    <div class="col-12">
                        <v-select v-model="form.IdTipoNota" outlined hide-details="auto" :items="opcionesTipoNota"
                            label="Tipo Nota Crédito"></v-select>
                    </div>
                    <div class="col-12">
                        <v-textarea v-model="form.motivoNota" outlined hide-details="auto" rows="6"
                            label="Motivo de Nota Crédito"></v-textarea>
                    </div>
                    <div class="col-12 text-right">
                        <v-btn color="primary" @click="emitirNotaCredito()" :loading="loading">
                            Emitir Nota Crédito
                        </v-btn>
                    </div>
                </div>
            </div>
        </template>
        <div :class="!showForm ? 'col-12' : 'col-md-6'">
            <Document ref="refCDoc" hidenHeader></Document>
        </div>
    </div>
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
        loading: false,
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
            defaultPrinterFormat: (state) => state.caja.config.defaultPrinterFormat,
        }),
        ...mapGetters({
            idGestionCaja: "caja/opening/GET_ID_GESTION_CAJA",
        }),
        showForm() {
            return !this.document.NotaCreditoUrl && this.idGestionCaja;
        },
        haveCreditNote() {
            return this.document.NotaCreditoUrl;
        },
        tab: {
            get() {
                return this.defaultPrinterFormat;
            },
            set(value) {
                this.setDefaultPrinterFormat(value);
            },
        },
        fmt() {
            console.log(this.tab);
            return this.tab == 0 ? "ticket" : "ticket_50";
        },
        url() {
            let url;
            if (this.document.IdComprobantePago) {
                if (this.document.NotaCreditoUrl) {
                    url = this.document.NotaCreditoUrl + `/${this.fmt}`;
                } else {
                    var baseUrl = window.location.origin;
                    url = `${baseUrl}/caja/document/print/${this.document.IdComprobantePago}/70`;
                }
            }
            return url;
        }
    },
    watch: {
        tab() {
            console.log(this.url);
            this.$refs.refCDoc?.open(this.url);
        },
    },
    created() {
        this.opcionesTipoNota = [
            { value: "06", text: "Devolución total" },
            { value: "01", text: "Anulación de la operación" },
        ];
    },
    methods: {
        ...mapMutations({
            setDefaultPrinterFormat: "caja/config/SET_DEFAULT_PRINTER_FORMAT",
        }),
        open(url) {
            this.$nextTick(() => {
                this.$refs.refCDoc.open(url);
            });
        },
        clear() {
            this.form.reset();
            this.form.clear();
        },
        buscarComprobante(document) {
            this.document = document;
            this.form.IdComprobantePago = document.IdComprobantePago;
            this.$nextTick(() => {
                let url;
                if (document.NotaCreditoUrl) {
                    url = document.NotaCreditoUrl + `/${this.fmt}`;
                } else {
                    url = `/caja/document/print/${document.IdComprobantePago}/70`;
                }
                this.$refs.refCDoc.open(url);
            });
        },
        emitirNotaCredito() {
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "¿Está seguro de emitir la nota de crédito?",
                message: "Esta acción no se puede deshacer",
                callback: () => {
                    this.loading = true;
                    this.form.IdGestionCaja = this.idGestionCaja;
                    this.form
                        .post("/caja/document/registrar-notacredito")
                        .then(({ data }) => {
                            this.$store.dispatch("SHOW_SUCCESS", "Nota de crédito emitida correctamente");
                            this.document = data;
                            this.$refs.refCDoc.open(data.NotaCreditoUrl);
                            this.$emit("event:succes", data);
                        })
                        .catch((error) => {
                            this.$store.dispatch("SHOW_ERROR", error);
                        })
                        .finally(() => {
                            this.loading = false;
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

<style></style>

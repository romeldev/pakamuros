<template>
    <div class="row">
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
import { mapGetters } from "vuex";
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
        ...mapGetters({
            idGestionCaja: "caja/opening/GET_ID_GESTION_CAJA",
        }),
        showForm() {
            return !this.document.NotaCreditoUrl && this.idGestionCaja;
        },
    },
    created() {
        this.opcionesTipoNota = [
            { value: "06", text: "Devolución total" },
            { value: "01", text: "Anulación de la operación" },
        ];
    },
    methods: {
        open(url) {
            this.$nextTick(() => {
                this.$refs.refCDoc.open(url);
            });
        },
        buscarComprobante(document) {
            this.document = document;
            this.form.IdComprobantePago = document.IdComprobantePago;
            this.$nextTick(() => {
                let url;
                if (document.NotaCreditoUrl) {
                    url = document.NotaCreditoUrl;
                }else{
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
    },
};
</script>

<style></style>

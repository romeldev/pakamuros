<template>
  <div class="row">
    <div class="col-md-6">
      <div class="row mt-4">
        <div class="col-12">
          <v-select
            v-model="form.IdTipoNota"
            outlined
            hide-details="auto"
            :items="opcionesTipoNota"
            label="Tipo Nota Crédito"
          ></v-select>
        </div>
        <div class="col-12">
          <v-textarea
            v-model="form.motivoNota"
            outlined
            hide-details="auto"
            rows="6"
            label="Motivo de Nota Crédito"
          ></v-textarea>
        </div>
        <div class="col-12 text-right">
          <v-btn color="primary" @click="emitirNotaCredito()">
            Emitir Nota Crédito
          </v-btn>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <Document ref="refCDoc" hidenHeader></Document>
    </div>
  </div>
</template>

<script>
import Document from "./Document";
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
    }),
    document: null,
  }),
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
        let url = `/caja/document/print/${document.IdComprobantePago}`;
        this.$refs.refCDoc.open(url);
      });
    },
    emitirNotaCredito() {
      this.$store.dispatch("SHOW_CONFIRM", {
        title: "¿Está seguro de emitir la nota de crédito?",
        message: "Esta acción no se puede deshacer",
        callback: () => {
          this.loading = true;
          this.form
            .post("/caja/document/registrar-notacredito")
            .then(({ data }) => {
              this.$store.dispatch("SHOW_SUCCESS", data);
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

<style>
</style>

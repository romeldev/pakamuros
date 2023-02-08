<template>
  <v-dialog
    v-model="showModal"
    :persistent="persistent"
    :fullscreen="fullscreen"
    :max-width="width"
  >
    <v-card>
      <v-card-title class="text-h5">SERVICIOS</v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="12" sm="8">
            <v-select
              v-model="form.tipoOpeId"
              :items="meta['tipos_operacion']"
              label="Tipo Operación"
              dense
              outlined
              hide-details
              :append-outer-icon="form.tipoOpeId == 2 ? 'mdi-magnify' : null"
              @click:append-outer="searchOrden"
            ></v-select>
          </v-col>
          <v-col cols="12" sm="4">
            <v-select
              v-model="form.ptoCargaId"
              :items="meta['puntos_carga']"
              label="Punto Carga"
              dense
              outlined
              hide-details
            ></v-select>
          </v-col>
        </v-row>
        <hr />
        <v-row>
          <v-col cols="12" md="4">
            <v-select
              v-model="form.tipoNroHcId"
              :items="meta['tipos_nro_hc']"
              label="Tipo Historia"
              dense
              outlined
              hide-details
              :disabled="form.tipoOpeId != 1"
            ></v-select>
          </v-col>
          <v-col cols="12" md="2">
            <v-text-field
              v-model="form.hc"
              label="N°H.C."
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="form.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.dni"
              label="DNI"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="form.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.cuentaAtencionId"
              label="N°Cuenta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
              :disabled="form.tipoOpeId != 1"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="form.orden"
              label="N°Orden"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.serie"
              label="N°Serie"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="form.correlativo"
              label="N°Documento"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="6">
            <v-select
              v-model="form.planId"
              :items="meta['tipos_plan']"
              label="Producto/Plan"
              dense
              outlined
              hide-details
              readonly
            ></v-select>
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field
              v-model="form.receta"
              label="N°Receta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchReceta(form.receta)"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12">
            <v-text-field
              v-model="form.razon_social"
              label="Razón Social ó Nombres y Apellidos"
              dense
              outlined
              hide-details
              clearable
              readonly
            ></v-text-field>
          </v-col>
          <v-col cols="4" md="4">
            <v-select
              v-model="form.IdTipoComprobante"
              :items="rawDocuments"
              label="Tipo Documento"
              dense
              outlined
              hide-details
            ></v-select>
          </v-col>
          <v-col cols="4" md="4">
            <v-text-field
              v-model="document.NroSerie"
              label="N°Serie"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="4" md="4">
            <v-text-field
              v-model="document.NroDocumento"
              label="N°Documento"
              dense
              outlined
              hide-details
              clearable
            ></v-text-field>
          </v-col>
          <v-col cols="12">
            <v-textarea
              v-model="form.observacion"
              label="Observación"
              rows="1"
              dense
              outlined
              hide-details
              clearable
            ></v-textarea>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12">
            <CSlimDataTable
              :items="form.detalles"
              :respHeaders="detallesHeader"
            ></CSlimDataTable>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" text @click="close()"> Cerrar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
export default {
  props: {
    title: { type: String, default: "" },
    width: { type: String, default: "200mm" },
    height: { type: String, default: "32rem" },
    fullscreen: { type: Boolean, default: false },
    persistent: { type: Boolean, default: true },
  },
  data: () => ({
    showModal: false,
    form: new Form({
      id: "",
      tipoNroHcId: 1,
      tipoOpeId: 1,
      ptoCargaId: 1,
      planId: 4,
      IdTipoComprobante: null,
      hc: null,
      dni: null,
      cuentaAtencionId: null,
      orden: null,
      serie: null,
      correlativo: null,
      correlativo: null,
      receta: null,
      razon_social: null,
      observacion: null,
      detalles: [],
    }),
    detallesHeader: [
      { text: "Código", value: "codigo" },
      { text: "Descripción", value: "descripcion" },
      { text: "Cantidad", value: "cantidad" },
      { text: "Precio", value: "precio" },
      { text: "Total", value: "total" },
    ],
  }),
  computed: {
    ...mapGetters({
      meta: "caja/config/GET_CRUD_COMPROBANTE",
      rawDocuments: "caja/opening/GET_DOCUMENTOS",
      idTipoComprobanteDefault: "caja/opening/GET_ID_TIPO_COMPROBANTE",
    }),
    document() {
      return this.form.IdTipoComprobante
        ? this.rawDocuments.find(
            (x) => x.IdTipoComprobante == this.form.IdTipoComprobante
          )
        : {};
    },
  },
  methods: {
    ...mapActions({
      fetchComprobanteCRUD: "caja/config/FETCH_COMPROBANTE_CRUD",
      fetchCommon: "caja/config/FETCH_TO_COMMON",
    }),
    open(data) {
      this.showModal = true;
      this.fetchComprobanteCRUD();
      this.form.IdTipoComprobante = this.idTipoComprobanteDefault;
      this.$nextTick(() => {});
    },
    close() {
      this.showModal = false;
      this.form.reset();
      this.form.clear();
    },
    searchOrden() {
      console.log(this.form.orden);
    },
    searchReceta(receta) {
      try {
        let values = { service: "getReceta", params: { idReceta: receta } };
        this.fetchCommon(values).then(({ data }) => {
          if (data.length > 0) {
            let check = data[0];
            if (check.DocumentoDespacho) {
            } else {
              this.$store.dispatch(
                "SHOW_ERROR",
                "ES UNA RECETA DE FARMACIA, TIENE QUE DIRIGIRSE A FARMACIA"
              );
            }
          }
        });
      } catch (error) {
        this.$store.dispatch("SHOW_ERROR", error);
      }
    },
  },
};
</script>

<style>
</style>

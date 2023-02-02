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
          <v-col cols="12" sm="6">
            <v-select
              v-model="form.tipoNroHcId"
              :items="meta['tipos_operacion']"
              label="Tipo Historia"
              dense
              outlined
              hide-details
              clearable
            ></v-select>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="4">
            <v-select
              v-model="form.tipoNroHcId"
              :items="meta['tipos_nro_hc']"
              label="Tipo Historia"
              dense
              outlined
              hide-details
              clearable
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
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.hc"
              label="DNI"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.hc"
              label="N°Cuenta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="4">
            <v-select
              v-model="form.tipoNroHcId"
              :items="meta['tipos_nro_hc']"
              label="N°Orden"
              dense
              outlined
              hide-details
              clearable
            ></v-select>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              v-model="form.hc"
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
              v-model="form.hc"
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
              v-model="form.tipoNroHcId"
              :items="meta['tipos_nro_hc']"
              label="Producto/Plan"
              dense
              outlined
              hide-details
              clearable
            ></v-select>
          </v-col>
          <v-col cols="12" md="6">
            <v-text-field
              v-model="form.hc"
              label="N°Receta"
              dense
              outlined
              hide-details
              clearable
              @keyup.enter="searchService"
            ></v-text-field>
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
      hc: null,
      orden: null,
      serie: null,
      correlativo: null,
      correlativo: null,
      planId: null,
    }),
  }),
  computed: {
    ...mapGetters({
      meta: "caja/config/GET_CRUD_COMPROBANTE",
    }),
  },
  methods: {
    ...mapActions({
      fetchComprobanteCRUD: "caja/config/FETCH_COMPROBANTE_CRUD",
    }),
    open(data) {
      this.showModal = true;
      this.fetchComprobanteCRUD();
      this.$nextTick(() => {});
    },
    close() {
      this.showModal = false;
      this.form.reset();
      this.form.clear();
    },
  },
};
</script>

<style>
</style>

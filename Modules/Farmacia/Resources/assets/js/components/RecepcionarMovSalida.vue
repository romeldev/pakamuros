<template>
  <v-dialog v-model="dialog" scrollable>
    <v-card>
      <v-btn
        elevation="0"
        style="height: 24px; width: 24px"
        @click="close()"
        color="error"
        title="Cerrar"
        fab
        dark
        right
        top
        absolute
        class="btn-close"
      >
        <v-icon small>mdi-close</v-icon>
      </v-btn>
      <v-card-title class="text-h5">
        RECEPCIONAR MOVIMIENTO DE SALIDA
      </v-card-title>
      <v-card-text>
        <v-row dense class="mt-2">
          <v-col cols="4">
            <v-text-field
              label="Año"
              hide-details="auto"
              dense
              outlined
              v-model="form.Year"
              :loading="form.busy"
              :error-messages="form.errors.get('Year')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="4">
            <v-text-field
              label="N° Documento"
              hide-details="auto"
              dense
              outlined
              v-model="form.NroDocumento"
              :loading="form.busy"
              @keydown.enter="search"
              :disabled="!isNull(form.MovNumero)"
              append-icon="mdi-magnify"
              :error-messages="form.errors.get('NroDocumento')"
            >
              <template #append>
                <v-icon v-if="isNull(form.MovNumero)">mdi-magnify</v-icon>
                <v-btn
                  v-else
                  icon
                  color="error"
                  @click="clear()"
                  tabindex="-1"
                >
                  <v-icon>mdi-close</v-icon>
                </v-btn>
              </template>
            </v-text-field>
          </v-col>
          <v-col cols="4">
            <v-text-field
              label="Fecha Recepción"
              hide-details="auto"
              type="datetime-local"
              dense
              outlined
              v-model="form.FechaRecepcion"
              :loading="form.busy"
              :error-messages="form.errors.get('FechaRecepcion')"
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-row dense>
          <v-col cols="6">
            <v-text-field
              label="Origen"
              hide-details="auto"
              dense
              outlined
              readonly
              v-model="form.AlmacenOrigen"
              :loading="form.busy"
              :error-messages="form.errors.get('AlmacenOrigen')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="6">
            <v-text-field
              label="Destino"
              hide-details="auto"
              dense
              outlined
              readonly
              v-model="form.AlmacenDestino"
              :loading="form.busy"
              :error-messages="form.errors.get('AlmacenDestino')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="12">
            <v-data-table
              dense
              :loading="form.busy"
              :headers="headers"
              :items="form.Detalles"
              item-key="id"
              :items-per-page="-1"
              hide-default-footer
            >
            </v-data-table>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="success" @click="save()" :loading="form.busy">
          Recepcionar
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { isNull } from "lodash";
import moment from "moment";
export default {
  data: () => ({
    dialog: false,
    api: "/farmacia/despachos",
    form: new Form({
      MovNumero: null,
      Year: new Date().getFullYear(),
      NroDocumento: null,
      //
      AlmacenOrigen: null,
      AlmacenDestino: null,
      FechaRecepcion: moment().format("YYYY-MM-DD HH:mm"),
      Detalles: [],
    }),
    headers: [
      { text: "Codigo", value: "Codigo" },
      { text: "Producto", value: "Nombre" },
      { text: "T.Salida", value: "TipoSalidaBienInsumo" },
      { text: "Lote", value: "Lote" },
      { text: "F.Vencimiento", value: "FechaVencimiento" },
      { text: "RegistroSanitario", value: "RegistroSanitario" },
      { text: "Cantidad", value: "Cantidad" },
      { text: "Precio", value: "Precio" },
      { text: "Total", value: "Total" },
    ],
  }),
  methods: {
    open() {
      this.dialog = true;
    },
    close() {
      this.form.reset();
      this.form.clear();
      this.dialog = false;
    },
    clear() {
      this.form.reset();
      this.form.clear();
      this.form.Year = new Date().getFullYear();
      this.form.FechaRecepcion = moment().format("YYYY-MM-DD HH:mm");
    },
    async search() {
      try {
        let { data } = await this.form.get(this.api, {
          params: {
            Year: this.form.Year,
            NroDocumento: this.form.NroDocumento,
          },
        });
        this.form.MovNumero = data.MovNumero;
        this.form.AlmacenDestino = data.AlmacenDestino;
        this.form.AlmacenOrigen = data.AlmacenOrigen;
        this.form.Detalles = data.Detalles;
      } catch (error) {
        this.$toast2("error", error);
      }
    },
    async save() {
      try {
        let { data } = await this.form.post(this.api);
        this.$toast2("success", "Recepción realizada correctamente");
        this.$emit("saved", data);
        this.close();
      } catch (error) {
        this.$toast2("error", error);
      }
    },
  },
};
</script>

<style lang="css" scoped>
.btn-close {
  z-index: 10000;
  top: 4px !important;
  right: 4px !important;
}
</style>

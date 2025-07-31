<template>
  <v-dialog v-model="dialog" fullscreen>
    <v-card scrollable>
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
        {{ title }}
        <v-col cols="auto">
          <v-text-field
            label="N° Cuenta"
            hide-details="auto"
            background-color="light-blue lighten-5"
            dense
            outlined
            v-model="form.IdCuenta"
            :loading="form.busy"
            @keydown.enter="searchCuenta"
            :disabled="!isNull(form.IdPaciente)"
            append-icon="mdi-magnify"
            :error-messages="form.errors.get('IdCuenta')"
          >
            <template #append>
              <v-icon v-if="isNull(form.IdPaciente)">mdi-magnify</v-icon>
              <v-btn v-else icon color="error" @click="clear()" tabindex="-1">
                <v-icon>mdi-close</v-icon>
              </v-btn>
            </template>
          </v-text-field>
        </v-col>
      </v-card-title>
      <v-card-text>
        <v-row dense class="mt-2">
          <v-col cols="2">
            <v-text-field
              label="N°Documento"
              hide-details="auto"
              dense
              outlined
              disabled
              v-model="form.NroDocumento"
              :loading="form.busy"
              :error-messages="form.errors.get('NroDocumento')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="2">
            <v-text-field
              label="N°Archivo"
              hide-details="auto"
              dense
              outlined
              disabled
              v-model="form.NroHistoriaClinica"
              :loading="form.busy"
              :error-messages="form.errors.get('NroHistoriaClinica')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="6">
            <v-text-field
              label="Apellidos y Nombres (Paciente)"
              hide-details="auto"
              dense
              outlined
              disabled
              v-model="form.Paciente"
              :loading="form.busy"
              :error-messages="form.errors.get('Paciente')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="2">
            <v-text-field
              label="N°Cama"
              hide-details="auto"
              dense
              outlined
              v-model="form.NroCama"
              :loading="form.busy"
              :error-messages="form.errors.get('NroCama')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="3">
            <v-autocomplete
              dense
              outlined
              :items="meta.Almacenes"
              label="Origen"
              v-model="form.IdAlmacenOrigen"
              hide-details="auto"
              :error="form.errors.has('IdAlmacenOrigen')"
              :error-messages="form.errors.get('IdAlmacenOrigen')"
            ></v-autocomplete>
          </v-col>
          <v-col cols="3">
            <v-autocomplete
              dense
              outlined
              :items="meta.Almacenes"
              label="Destino"
              v-model="form.IdAlmacenDestino"
              hide-details="auto"
              :error="form.errors.has('IdAlmacenDestino')"
              :error-messages="form.errors.get('IdAlmacenDestino')"
            ></v-autocomplete>
          </v-col>
          <v-col cols="3">
            <v-text-field
              label="Fecha Devolución"
              hide-details="auto"
              type="datetime-local"
              dense
              outlined
              v-model="form.FechaDevolucion"
              :loading="form.busy"
              :error-messages="form.errors.get('FechaDevolucion')"
            >
            </v-text-field>
          </v-col>
          <v-col cols="3">
            <v-select
              dense
              outlined
              :items="meta.Estados"
              :background-color="estadoColor"
              label="Estado"
              v-model="form.IdEstadoDevolucion"
              hide-details="auto"
              :error="form.errors.has('IdEstadoDevolucion')"
              :error-messages="form.errors.get('IdEstadoDevolucion')"
              disabled
            ></v-select>
          </v-col>
        </v-row>
        <!-- <v-row dense>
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
        </v-row> -->
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          v-if="!isNull(form.MovNumero)"
          color="success"
          @click="save()"
          :loading="form.busy"
        >
          Recepcionar
        </v-btn>
      </v-card-actions>
      <VentaDetallesPorCuenta
        ref="VentaDetallesPorCuenta"
        @click:select="handleVentaDetail"
      />
    </v-card>
  </v-dialog>
</template>

<script>
import moment from "moment";
import VentaDetallesPorCuenta from "./VentaDetallesPorCuenta.vue";
export default {
  components: {
    VentaDetallesPorCuenta,
  },
  data: () => ({
    dialog: false,
    title: "FORMULARIO HOJA DE DEVOLUCIÓN",
    api: "/farmacia/hoja-devolucion",
    form: new Form({
      IdEstadoDevolucion: 1,
      IdAlmacenOrigen: null,
      IdAlmacenDestino: null,
      FechaDevolucion: moment().format("YYYY-MM-DD HH:mm"),
      IdCuenta: null,
      IdPaciente: null,
      Paciente: null,
      NroDocumento: null,
      NroHistoriaClinica: null,
      NroCama: null,
      Detalles: [],
    }),
    meta: {
      Estados: [],
    },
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
  computed: {
    estadoColor() {
      return (
        this.meta.Estados.find(
          (estado) => estado.value === this.form.IdEstadoDevolucion
        )?.color || ""
      );
    },
  },
  mounted() {
    this.fetchResources();
  },
  methods: {
    openForm() {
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
    async searchCuenta() {
      try {
        if (!this.form.IdCuenta) {
          this.$toast2("warning", "Ingrese un número de cuenta");
          return;
        }
        let url = `${this.api}/cuenta/${this.form.IdCuenta}`;
        let { data } = await this.form.get(url);
        this.form.IdPaciente = data.Paciente.IdPaciente;
        this.form.Paciente = data.Paciente.ApellidosNombres;
        this.form.NroDocumento = data.Paciente.NroDocumento;
        this.form.NroHistoriaClinica = data.Paciente.NroHistoriaClinica;
        this.$refs.VentaDetallesPorCuenta.open(this.form.IdCuenta);
      } catch (error) {
        this.$toast2("error", error);
      }
    },
    async fetchResources() {
      try {
        let { data } = await this.$fetchCommon(
          "/farmacia/common",
          "HojaDevolucionMeta"
        );
        this.meta = data || {};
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
    handleVentaDetail(item){
        console.log("Venta Detail Selected:", item);
    }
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

<template>
  <v-dialog v-model="dialog" fullscreen scrollable>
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
        <v-row dense>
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
              <template v-slot:item.Motivo="{ item, index }">
                <v-autocomplete
                  dense
                  :readonly="!isNull(form.IdDevolucion)"
                  :items="meta.MotivosDevolucion"
                  v-model="item.IdMotivoDevolucion"
                  hide-details="auto"
                  :error="
                    form.errors.has(`Detalles.${index}.IdMotivoDevolucion`)
                  "
                  :error-messages="
                    form.errors.get(`Detalles.${index}.IdMotivoDevolucion`)
                  "
                ></v-autocomplete>
              </template>
            </v-data-table>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <slot name="actions">
          <v-btn
            @click="save()"
            color="primary"
            v-if="action === 'create'"
            :loading="form.busy"
          >
            Crear
          </v-btn>
          <v-btn
            @click="save()"
            color="error"
            v-if="action === 'delete'"
            :loading="form.busy"
          >
            Eliminar
          </v-btn>
          <v-btn
            @click="save()"
            color="success"
            v-if="action === 'edit'"
            :loading="form.busy"
          >
            Actualizar
          </v-btn>
        </slot>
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
import { isNull } from "lodash";
export default {
  components: {
    VentaDetallesPorCuenta,
  },
  data: () => ({
    dialog: false,
    title: "FORMULARIO HOJA DE DEVOLUCIÓN",
    api: "/farmacia/hoja-devolucion",
    action: "create",
    form: new Form({
      IdDevolucion: null,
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
      MotivosDevolucion: [],
    },
    headers: [
      { text: "N°Documento", value: "DocumentoNumero" },
      { text: "TipoFinan", value: "TipoFinanciamiento" },
      { text: "Codigo", value: "Codigo" },
      { text: "Producto", value: "Nombre" },
      { text: "T.Salida", value: "TipoSalidaBienInsumo" },
      { text: "Lote", value: "Lote" },
      { text: "F.Vencimiento", value: "FechaVencimiento" },
      { text: "RegistroSanitario", value: "RegistroSanitario" },
      { text: "Cantidad", value: "Cantidad" },
      { text: "Motivo Devolución", value: "Motivo" },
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
    openForm(action = "create", data) {
      this.action = action;
      this.dialog = true;
      if (data) {
        this.form.fillMatch(data);
        this.find(data.IdDevolucion);
        console.log("form", data);
      }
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
    async find(id) {
      this.form.busy = true;
      let { data } = await this.form.get(`${this.api}/${id}`);
      this.form.busy = false;
      this.form.fillMatch(data);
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
        if (
          this.action === "delete" &&
          !confirm("¿Está seguro de eliminar este registro?")
        )
          return;
        let url =
          this.action === "create" ? this.api : `${this.api}/${this.form.Id}`;
        if (this.action === "create") {
          let { data } = await this.form.post(url);
          this.$emit("event:success", data);
        } else if (this.action === "edit") {
          let { data } = await this.form.put(url);
          this.$emit("event:success", data);
        } else {
          let { data } = await this.form.delete(url);
          this.$emit("event:success", data);
        }
        this.$toast2("success", "Recepción realizada correctamente");
        this.close();
      } catch (error) {
        this.$toast2("error", error);
      }
    },
    handleVentaDetail(detail) {
      //   this.disable.Detalles = true;
      //   this.disable.DetallesHeaderAdd = false;
      this.form.Detalles.push(detail);
      //   this.calcTotal();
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

<template>
  <div>
    <v-btn
      icon
      class="hover-underline"
      @click="open()"
    >
      <v-icon size="26" color="#f0f8ff"> mdi-folder-multiple-image </v-icon>
    </v-btn>
    <v-dialog
      v-model="dialog"
      width="60rem"
      scrollable
      persistent
      :fullscreen="$vuetify.breakpoint.xsOnly"
    >
      <v-card :loading="form.busy">
        <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
          <v-spacer></v-spacer>
          <v-btn
            dark
            fab
            x-small
            absolute
            right
            color="error"
            style="right: 20px; top: 16px"
            @click="close()"
          >
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
          <v-timeline
            v-if="items && items.length > 0"
            align-top
            dense
            class="ml-n10"
          >
            <v-timeline-item
              v-for="(patient, key) in items"
              :key="key"
              small
              color="teal lighten-3"
            >
              <v-expansion-panels>
                <v-expansion-panel class="ml-n5">
                  <v-expansion-panel-header>
                    <v-row>
                      <v-col cols="12" sm="6">
                        <strong>{{ patient.name }}</strong>
                        ({{ patient.birth_date }})
                      </v-col>
                      <v-col cols="12" sm="6">
                        <strong>N° DOC: {{ patient.id }}</strong>
                        ({{ patient.sex == "M" ? "MASCULINO" : "FEMENINO" }})
                      </v-col>
                    </v-row>
                  </v-expansion-panel-header>
                  <v-expansion-panel-content>
                    <v-data-table
                      :items="convert_into_array(patient.studies)"
                      :headers="headers"
                      dense
                      show-select
                      v-model="studies_select"
                      :items-per-page="-1"
                      item-key="hash"
                      disable-sort
                      disable-filtering
                      disable-pagination
                      hide-default-footer
                      class="elevation-2 rounded"
                    >
                      <template v-slot:item.datetime="{ item }">
                        {{ item.datetime | moment("DD/MM/YYYY HH:mm A") }}
                      </template>
                      <template v-slot:item.file_paths="{ item }">
                        <template v-if="item.loaded">
                          <template v-if="Array.isArray(item.file_paths)">
                            <v-btn
                              icon
                              small
                              v-for="(file, i) in item.file_paths"
                              :key="i"
                              @click="openReport(file)"
                            >
                              <v-icon color="error">mdi-file-pdf-box</v-icon>
                            </v-btn>
                          </template>
                        </template>
                        <template v-else>
                          <VueIcon icon="gif-servidor" left></VueIcon>
                          <div v-show="false">{{ load_reports(item) }}</div>
                        </template>
                      </template>
                    </v-data-table>
                  </v-expansion-panel-content>
                </v-expansion-panel>
              </v-expansion-panels>
            </v-timeline-item>
          </v-timeline>
          <v-alert v-else type="error" class="mt-6">
            No hay datos de historial disponibles.
          </v-alert>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            v-if="studies_select.length > 0"
            color="primary"
            @click="openImages()"
          >
            <v-icon left>mdi-eye</v-icon>Visualizar Imagenes</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import { mapActions } from "vuex";
export default {
  data: () => ({
    dialog: false,
    busy: false,
    icon: "mdi-folder-multiple-image",
    title: "HISTORIAL DE IMAGENOLOGÍA",
    search: "",
    records: [],
    footerProps: {
      "disable-items-per-page": true,
      "items-per-page-options": [-1],
    },
    headersDet: [
      { text: "Código", value: "Codigo", sortable: false, width: "5rem" },
      { text: "Nombre Producto", value: "Nombre", sortable: false },
      {
        text: "Tipo Salida",
        value: "TipoSalidaBienInsumo",
        sortable: false,
        width: "5rem",
      },
      { text: "Lote", value: "Lote", sortable: false, width: "5rem" },
      {
        text: "Fecha Vencimiento",
        value: "FechaVencimiento",
        sortable: false,
        width: "7rem",
      },
      {
        text: "Registro Sanitario",
        value: "RegistroSanitario",
        sortable: false,
        width: "5rem",
      },
      { text: "Saldo", value: "SaldoFarm", sortable: false, width: "5rem" },
      { text: "Cant.", value: "Cantidad", sortable: false, width: "5rem" },
      { text: "Precio", value: "Precio", sortable: false, width: "5rem" },
      { text: "Total", value: "Total", sortable: false, width: "5rem" },
      { text: "", value: "actions", sortable: false, width: "2rem" },
    ],
  }),
  computed: {
    _headers() {
      return [
        { text: "N° Doc.", value: "DocumentoNumero", sortable: true },
        { text: "Fecha Doc.", value: "FechaDocumento", sortable: true },
        { text: "T.Financ.", value: "TipoFinanciamiento", sortable: true },
        { text: "Farmacia", value: "AlmacenOrigen", sortable: true },
        { text: "Total", value: "Total", sortable: false, width: "5rem" },
        { text: "", value: "actions", sortable: false, width: "2rem" },
      ];
    },
  },
  methods: {
    ...mapActions({
      fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
    }),
    open(cuenta) {
      this.dialog = true;
      this.findMovVentaDetallesPorCuenta(cuenta);
    },
    close() {
      this.search = "";
      this.records = [];
      this.dialog = false;
    },
    async findMovVentaDetallesPorCuenta(cuenta) {
      try {
        this.busy = true;
        let params = { service: "findMovVentaDetallesPorCuenta" };
        params.params = { IdCuenta: cuenta };
        let { data } = await this.fetchCommon(params);
        this.handleVentasWithDetails(data);
      } catch (error) {
        this.$toast2("error", error);
      } finally {
        this.busy = false;
      }
    },
    handleVentasWithDetails(details) {
      let groups = details.groupBy("DocumentoNumero");
      let groupKeys = Object.keys(groups);
      this.records = [];
      for (let key of groupKeys) {
        let head = {
          DocumentoNumero: key,
          FechaDocumento: groups[key][0].FechaDocumento,
          TipoFinanciamiento: groups[key][0].TipoFinanciamiento,
          AlmacenOrigen: groups[key][0].AlmacenOrigen,
          Detalles: [],
          Total: 0,
        };
        for (let item of groups[key]) {
          let Cantidad = item.Cantidad - item.CantidadDevuelta;
          if (Cantidad <= 0) continue;
          let Total = Cantidad * item.Precio;
          head.Total += Total;
          Total = parseFloat(Total).toFixed(2);
          let CantidadMax = Cantidad;
          let DocumentoNumero = item.DocumentoNumero;
          let FechaDocumento = item.FechaDocumento;
          let AlmacenOrigen = item.AlmacenOrigen;
          let IdAlmacenOrigen = item.IdAlmacenOrigen;
          head.Detalles.push({
            ...item,
            Cantidad,
            Total,
            CantidadMax,
            DocumentoNumero,
            FechaDocumento,
            AlmacenOrigen,
            IdAlmacenOrigen,
          });
        }
        head.Total = parseFloat(head.Total).toFixed(2);
        this.records.push(head);
      }
    },
    add(item, docNum, detKey) {
      let groupKey = this.records.findIndex((x) => x.DocumentoNumero == docNum);
      //rm from records
      if (this.isNull(detKey)) {
        item.Detalles.forEach((row, idx) => {
          this.$emit("click:select", row);
          this.$toast2("success", `Producto ${row.Nombre} agregado`);
        });
        item.Detalles = [];
      } else {
        let temp = this.records[groupKey].Detalles;
        temp.splice(detKey, 1);
        this.records[groupKey].Detalles = temp;
        this.$emit("click:select", item);
        this.$toast2("success", `Producto ${item.Nombre} agregado`);
      }
      if (this.records[groupKey].Detalles.length == 0) {
        this.records.splice(groupKey, 1);
      }
    },
  },
};
</script>
<style scoped>
.btn-close {
  /* position: fixed; */
  z-index: 10000;
  top: 0px !important;
  right: 0px !important;
}
</style>

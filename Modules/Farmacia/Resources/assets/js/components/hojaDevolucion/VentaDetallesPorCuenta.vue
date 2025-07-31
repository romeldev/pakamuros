<template>
  <v-dialog v-model="dialog" persistent>
    <v-card elevation="0" outlined scrollable>
      <v-card-title>
        <v-btn
          elevation="0"
          small
          @click="close()"
          color="error"
          title="Cerrar"
          fab
          right
          top
          absolute
          class="btn-close"
        >
          <v-icon color="white">mdi-close</v-icon>
        </v-btn>
        <h6>DETALLES DE VENTA POR CUENTA</h6>
      </v-card-title>
      <v-card-text>
        <template v-if="busy">
          <v-skeleton-loader type="list-item-three-line" />
        </template>
        <template v-else>
          <v-timeline
            v-if="records && records.length > 0"
            align-top
            dense
            class="ml-n10"
          >
            <v-timeline-item
              v-for="(item, key) in records"
              :key="key"
              small
              color="teal lighten-3"
            >
              <v-expansion-panels>
                <v-expansion-panel class="ml-n5">
                  <v-expansion-panel-header>
                    <v-row dense>
                      <v-col cols="12" sm="10">
                        <strong>Doc:</strong>
                        {{ item.DocumentoNumero }}
                        <strong>F.Doc:</strong>
                        {{ item.FechaDocumento }}
                        <strong>T.Finan:</strong>
                        {{ item.TipoFinanciamiento }}
                        <br />
                        <strong>Almacen:</strong>
                        {{ item.AlmacenOrigen }}
                      </v-col>
                      <v-col cols="12" sm="2" class="text-right">
                        <strong>Total:</strong>
                        {{ item.Total }}
                      </v-col>
                    </v-row>
                  </v-expansion-panel-header>
                  <v-expansion-panel-content>
                    <v-data-table
                      :search="search"
                      :items="convert_into_array(item.Detalles)"
                      :headers="headersDet"
                      dense
                      show-select
                      v-model="studies_select"
                      :items-per-page="-1"
                      item-key="Key"
                      disable-sort
                      disable-pagination
                      hide-default-footer
                      class="elevation-2 rounded"
                    >
                      <template v-slot:top>
                        <v-text-field
                          v-model="search"
                          label="NOMBRE DEL MEDICAMENTO"
                          outlined
                          dense
                          hide-details
                        ></v-text-field>
                      </template>
                      <template v-slot:item.Nombre="{ item, index }">
                        <span>
                          <strong class="primary--text"
                            >({{ item.Item ?? index + 1 }})
                          </strong>
                          {{ item.Nombre }}
                        </span>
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
        </template>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapActions } from "vuex";
export default {
  data: () => ({
    dialog: false,
    busy: false,
    search: "",
    records: [],
    studies_select: [],
    footerProps: {
      "disable-items-per-page": true,
      "items-per-page-options": [-1],
    },
    headersDet: [
      { text: "Código", value: "Codigo", width: "5rem" },
      { text: "Nombre Producto", value: "Nombre" },
      { text: "Tipo Salida", value: "TipoSalidaBienInsumo", width: "5rem" },
      { text: "Lote", value: "Lote", width: "5rem" },
      { text: "Fecha Vencimiento", value: "FechaVencimiento", width: "7rem" },
      { text: "Registro Sanitario", value: "RegistroSanitario", width: "5rem" },
      { text: "Saldo", value: "SaldoFarm", width: "5rem" },
      { text: "Cant.", value: "Cantidad", width: "5rem" },
      { text: "Precio", value: "Precio", width: "5rem" },
      { text: "Total", value: "Total", width: "5rem" },
    ],
  }),
  computed: {},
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
    convert_into_array(data) {
      return Object.keys(data)
        .map((key) => {
          let temp = data[key];
          temp.hash = key;
          return temp;
        })
        .sort((a, b) => {
          return new Date(b.datetime) - new Date(a.datetime);
        });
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

<template>
  <v-dialog v-model="dialog" max-width="75rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <v-simple-table>
              <template v-slot:default>
                <tbody>
                  <tr>
                    <td class="text-left">CENTRO DE COSTO</td>
                    <td>{{ item.inventario.almacen.centro_costo.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">ALMACEN</td>
                    <td>{{ item.inventario.almacen.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">INVENTARIO</td>
                    <td>{{ item.inventario_id }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">AÑO EJECUCIÓN</td>
                    <td>{{ item.ano_eje }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">PECOSA</td>
                    <td>{{ item.pecosa }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">FECHA CREACIÓN</td>
                    <td>{{ item.fecha_creacion_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">EMPLEADO</td>
                    <td>{{ item.empleado_text }}</td>
                  </tr>
                </tbody>
              </template>
            </v-simple-table>
          </div>
          <div class="col-md-6 col-lg-6">
            <v-data-table
              dense
              :headers="RespHeaders"
              :items="detalle.detalles"
              :loading="loading"
              loading-text="Cargando..."
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.precio="{ item }">
                <div>S/.{{ parseFloat(item.precio).toFixed(2) }}</div>
              </template>
            </v-data-table>
          </div>
        </div>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import ModalItemListManual from "../../components/ModalItemListManual.vue";
import ModalItemSearch from "../../components/ModalPecosaSearch.vue";
export default {
  components: {
    ModalItemSearch,
    ModalItemListManual,
    //FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({
    formTitle: "DETALLES DE INGRESO",
    url_root: "almacen/inventario/ingresos",
    dialog: false,
    action: "CREATE",
    item: null,
    loading: false,
    hideDetails: true,
    date: null,
    menu: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    centroCostoInventories: new Array(),
    detalle: new Form({
      input_type: "pecosa",
      id: null,
      inventario_id: null,
      centro_costo: null,
      ano_eje: new Date().toISOString().substr(0, 4),
      pecosa: null,
      detalles: [],
    }),
    action: {},
  }),
  computed: {
    RespHeaders() {
      let is_create = this.actions === "CREATE";
      let header = [
        { text: `Bien`, value: "NOMBRE_BIEN", sortable: false },
        {
          text: `${is_create ? "Solicitado" : "Solicitado"}`,
          value: "cantidad_sol",
          sortable: false,
        },
        {
          text: `Atendido`,
          value: "cantidad",
          sortable: false,
        },
        {
          text: `Precio`,
          value: "precio",
          sortable: false,
        },
      ];
      return header;
    },
  },
  mounted() {},
  methods: {
    async openForm(data) {
      this.detalle.clear();
      this.detalle.reset();
      this.action = data.action;
      this.item = data.item;
      if (data.item) {
        this.detalle.innerAssignForm(this.item);
        this.detalle.input_type = this.item.pecosa ? "pecosa" : "manual";
        this.loadDetails();
      }
      this.dialog = true;
    },
    async loadDetails() {
      this.loading = true;
      await axios
        .get(`/${this.url_root}/detalle`, { params: this.detalle.data() })
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    closeForm() {
      this.detalle.reset();
      this.dialog = false;
    },
  },
};
</script>

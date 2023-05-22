<template>
  <v-card>
    <v-card-title class="justify-end py-1 blue-grey lighten-4">
      <v-toolbar-title>MOVIMIENTO DE CONTENEDORES</v-toolbar-title>
      <v-divider class="mx-4" inset vertical></v-divider>
      <v-spacer></v-spacer>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mx-2"
        v-if="can(clave, 'Consultar')"
        :loading="loading"
        x-small
        :to="{ name: 'ox-reportes-mov-cont' }"
      >
        <i class="far fa-file-pdf"></i> &nbsp; Reporte
      </v-btn>
      <v-btn
        depressed
        x-small
        color="primary"
        v-if="can(clave, 'Agregar')"
        class="float-right text-xs mr-2"
        :loading="loading"
        @click="openMovimientoForm()"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </v-card-title>
    <v-card-title class="justify-end">
      <v-row>
        <v-col cols="auto" class="py-0">
          <div class="input-group">
            <div style="width: 200px !important">
              <v-select
                outlined
                dense
                hide-details
                label="Tip. Busqueda"
                v-model="search.tipo"
                :items="searchTipesItems"
                item-value="value"
                item-text="text"
                persistent-hint
              ></v-select>
            </div>
            <v-text-field
              class="my-0 py-0"
              style="width: 18rem !important"
              v-model="search.param"
              label="Parametro busqueda"
              outlined
              dense
              hide-details
              v-on:keyup.enter="loadItems"
            ></v-text-field>
            <v-btn
              depressed
              class="btn btn-outline-secondary form-control ml-1"
              color="primary"
              :loading="loading"
              @click="loadItems"
            >
              Buscar
            </v-btn>
            <v-btn
              depressed
              class="btn btn-outline-secondary mb-2 form-control"
              color="secundary"
              :loading="loading"
              @click="limpiar()"
            >
              Limpiar
            </v-btn>
          </div>
        </v-col>
      </v-row>
    </v-card-title>
    <v-card-text class="pb-0">
      <v-data-table
        :headers="headers"
        :items="entriesItems"
        :loading="loading"
        loading-text="Cargando..."
        dense
        disable-pagination
        :hide-default-footer="true"
        :item-class="rowClass"
      >
        <template v-slot:item.emp_rec="{ item }">
          <v-chip color="error" x-small v-if="item.emp_rec === null">
            <b>NO RECEPCIONADO</b></v-chip
          >
          <div v-if="item.emp_rec !== null">
            {{ item.emp_rec }}
          </div>
        </template>
        <template v-slot:item.actions="{ item }">
          <v-menu bottom offset-y>
            <template v-slot:activator="{ on, attrs }">
              <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary">
                Acciones
                <v-icon right dark>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list dense>
              <v-list-item
                v-if="can(clave, 'Consultar')"
                @click="showContainerDetails(item)"
              >
                <v-list-item-title class="success--text">
                  <v-icon color="success" left dark> mdi-eye-outline </v-icon>
                  Detalle contenedores</v-list-item-title
                >
              </v-list-item>
            </v-list>
            <v-list
              dense
              v-if="
                can(clave, 'Modificar') && item.id_empleado_recepciona === null
              "
            >
              <v-list-item @click="showContainerDetails(item, 'RECEPCIONAR')">
                <v-list-item-title class="primary--text">
                  <v-icon color="primary" left dark>
                    mdi-check-circle-outline
                  </v-icon>
                  Recepcionar</v-list-item-title
                >
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </v-data-table>
      <v-row>
        <v-col cols="4" sm="3">
          <v-select
            v-model="search.pageSize"
            :items="pageSizes"
            label="Elementos por página"
            @change="handlePageSizeChange"
          ></v-select>
        </v-col>

        <v-col cols="12" sm="9">
          <v-pagination
            v-model="search.page"
            :length="search.totalPages"
            total-visible="7"
            next-icon="mdi-menu-right"
            prev-icon="mdi-menu-left"
            @input="handlePageChange"
            class="align-content-end"
          ></v-pagination>
        </v-col>
      </v-row>
    </v-card-text>
    <movimiento-contenedor-form
      :dialog.sync="showForm.movimiento"
      :action.sync="actionsForm.movimiento"
      :item.sync="itemSelected"
    >
    </movimiento-contenedor-form>
    <movimiento-detalles
      :dialog.sync="showForm.movimientoDetalles"
      :action.sync="actionsForm.movimientoDetalles"
      :movimiento="itemSelected"
    ></movimiento-detalles>
  </v-card>
</template>

<script>
import MovimientoContenedorForm from "./MovimientoContenedorForm.vue";
import MovimientoDetalles from "./MovimientoDetalles.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "CLAVESUBMODULO" },
  },
  components: {
    MovimientoContenedorForm,
    MovimientoDetalles,
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      movimiento: false,
      movimientoDetalles: false,
    },
    search: {
      tipo: "",
      param: "",
      estadoBusSelec: "0",
      page: 1,
      totalPages: 0,
      pageSize: 9,
    },
    actionsForm: {
      movimiento: "CREATE",
      movimientoDetalles: "WATCH",
    },
    itemSelected: {
      contenedores: [],
    },
  }),
  watch: {
    "actionsForm.movimiento": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          this.loadItems();
        }
      },
      deep: true,
    },
    "actionsForm.movimientoDetalles": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          this.loadItems();
        }
      },
      deep: true,
    },
  },
  created() {
    //Verifica si tiene acceso a este submodulo mediante la clave
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  mounted() {
    this.initialForm();
    this.headers = [
      { text: "Motivo", value: "motivo", sortable: false },
      { text: "Raz. Social", value: "razon_social", sortable: false },
      { text: "S. Origen", value: "servicio_origen", sortable: false },
      { text: "S. Destino", value: "servicio_destino", sortable: false },
      { text: "Registra", value: "emp_reg", sortable: false },
      { text: "Transporta", value: "emp_transp", sortable: false },
      { text: "Recepciona", value: "emp_rec", sortable: false },
      { text: "Fecha Traslado", value: "fecha_hora_traslado", sortable: false },
      { text: "Fecha Reg.", value: "fecha_reg", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.searchTipesItems = [
      { value: "ape_nom", text: "Apellidos y Nombres" },
      { value: "emp_reg", text: "Registrado por" },
    ];
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
    this.loadItems();
  },
  methods: {
    rowClass(item) {
      const rowClass = "my-row-class";
      return rowClass;
    },
    initialForm() {
      this.search.page = 1;
      this.search.totalPages = 0;
      this.entriesItems = [];
    },
    handlePageChange(value) {
      this.search.page = value;
      this.loadItems();
    },
    handlePageSizeChange(size) {
      this.search.pageSize = size;
      this.search.page = 1;
      this.loadItems();
    },
    limpiar() {
      Object.assign(this.search, {
        tipo: "",
        param: "",
        estadoBusSelec: "0",
        page: 1,
        totalPages: 0,
        pageSize: 9,
      });
      this.loadItems();
    },
    openMovimientoForm(action = "CREATE") {
      this.showForm.movimiento = true;
      this.actionsForm.movimiento = action;
    },
    loadItems() {
      //PAGINATED ITEMS OF PRESCRIPCIONES
      this.loading = true;
      this.entriesItems = [];
      axios
        .post("/api/oxigeno/movimiento-contenedor", this.search)
        .then(({ data }) => {
          this.entriesItems = data.resultado.data;
          this.search.totalPages = data.resultado.last_page;
          //this.$store.dispatch("asignQueryParams", this.search);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    showContainerDetails(item, action = "WATCH") {
      this.showForm.movimientoDetalles = true;
      this.actionsForm.movimientoDetalles = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style scoped>
.v-data-table td {
  font-size: 12px;
}
.v-application > .my-row-class {
  color: blue;
}
</style>

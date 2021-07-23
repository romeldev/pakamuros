<template>
  <v-card>
    <v-card-title class="justify-end py-1 blue-grey lighten-4">
      <v-toolbar-title>MOVIMIENTO DE CONTENEDORES</v-toolbar-title>
      <v-divider class="mx-4" inset vertical></v-divider>
      <v-spacer></v-spacer>
      <v-btn
        depressed
        x-small
        color="primary"
        class="float-right text-xs mr-2"
        :loading="loading"
        @click="openMovimientoForm()"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </v-card-title>
    <v-card-text class="pb-0">
      <v-data-table
        :headers="headers"
        :items="entriesItems"
        :loading="loading"
        loading-text="Cargando..."
        dense
        class="elevation-1"
        disable-pagination
        :hide-default-footer="true"
      >
        <template v-slot:top>
          <v-toolbar flat>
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
                      item-value="id"
                      item-text="value"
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
          </v-toolbar>
        </template>
        <template v-slot:item.estado="{ item }">
          <v-chip :color="item.estado === 'Abierto' ? 'green' : ''" x-small>
            <b>{{ item.estado }}</b></v-chip
          >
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
                v-if="can(clave, 'Modificar') && item.id_estado == 1"
                @click="accionOne(item)"
              >
                <v-list-item-title class="blue--text">
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Primera Acción</v-list-item-title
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
    <movimiento-form
      :dialog.sync="showForm.movimiento"
      :action.sync="actionForm.movimiento"
      :item.sync="itemSelected"
    >
    </movimiento-form>
  </v-card>
</template>

<script>
export default {
  props: {
    clave: { type: String, required: false, default: "CLAVESUBMODULO" },
  },
  components: {
    MovimientoForm: () => import("./MovimientoForm.vue"),
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      movimiento: false,
    },
    search: {
      tipo: "",
      param: "",
      estadoBusSelec: "0",
      page: 1,
      totalPages: 0,
      pageSize: 9,
    },
    actionForm: {
      movimiento: false,
    },
    itemSelected: null,
  }),
  created() {
    //Verifica si tiene acceso a este submodulo mediante la clave
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  mounted() {
    this.initialForm();
    this.headers = [
      { text: "Grupo", value: "nro_grupo", sortable: false },
      { text: "Paciente", value: "paciente", sortable: false },
      { text: "Motivo", value: "motivo", sortable: false },
      { text: "S. Origen", value: "servicio_origen", sortable: false },
      { text: "S. Destino", value: "servicio_destino", sortable: false },
      { text: "Registra", value: "emp_reg", sortable: false },
      { text: "Registra", value: "emp_reg", sortable: false },
      { text: "Transporta", value: "emp_transp", sortable: false },
      { text: "Recibe", value: "emp_recibe", sortable: false },
      { text: "Fecha Traslado", value: "fecha_traslado", sortable: false },
      { text: "Fecha Reg.", value: "fecha_reg", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.searchTipesItems = [{ value: "TIPO1", text: "Tipo 01" }];
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
    this.loadItems();
  },
  methods: {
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
      console.log("ingrese funcion limpiar");
    },
    openMovimientoForm(action = "CREATE") {
      this.showForm.movimiento = true;
      this.actionForm.movimiento = action;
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
  },
};
</script>

<style>
</style>

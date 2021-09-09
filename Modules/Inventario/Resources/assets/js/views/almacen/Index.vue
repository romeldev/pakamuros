<template>
  <v-card>
    <v-card-title class="justify-end">
      <v-btn
        depressed
        color="primary"
        x-small
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openAlmacenForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </v-card-title>
    <v-card-text class="pb-0">
      <v-data-table
        dense
        :headers="headers"
        :items="entriesItems"
        :loading="loading"
        loading-text="Cargando..."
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
                      dense
                      solo
                      hide-details
                      single-line
                      outlined
                      label="Tip. Busqueda"
                      v-model="search.tipo"
                      :items="searchTipesItems"
                      item-value="id"
                      item-text="value"
                      persistent-hint
                    ></v-select>
                  </div>
                  <v-text-field
                    class="form-control my-0 py-0"
                    style="width: 18rem !important"
                    v-model="search.param"
                    label="Parametro busqueda de almacenes"
                    single-line
                    hide-details
                    v-on:keyup.enter="loadItems"
                  ></v-text-field>
                  <v-btn
                    depressed
                    class="btn btn-outline-secondary form-control"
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
                  <v-btn
                    depressed
                    color="primary"
                    x-small
                    class="float-right text-xs mr-2"
                    v-if="can(clave, 'Agregar')"
                    :loading="loading"
                    @click="openAlmacenForm('CREATE')"
                  >
                    <i class="fa fa-plus"></i> &nbsp; REGISTRAR
                  </v-btn>
                </div>
              </v-col>
            </v-row>
            <v-spacer></v-spacer>
          </v-toolbar>
        </template>
        <template v-slot:item.estado="{ item }">
          <v-chip :color="item.estado ? 'green' : ''" x-small>
            <b>{{ item.estado ? "Activo" : "Inactivo" }}</b></v-chip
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
                v-if="can(clave, 'Modificar')"
                @click="openAlmacenForm('UPDATE', item)"
              >
                <v-list-item-title class="blue--text">
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Editar</v-list-item-title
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
    <form-almacen
      :dialog.sync="showForm.almacen"
      :actions.sync="actionForm.almacen"
      :item="itemSelected"
    ></form-almacen>
  </v-card>
</template>

<script>
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    FormAlmacen: () => import("./FormAlmacen.vue"),
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      almacen: false,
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
      almacen: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.almacen": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          this.loadItems();
          this.actionForm.almacen = "CREATE";
        }
      },
    },
  },
  created() {
    this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    this.initialForm();
    this.headers = [
      { text: "Almacen", value: "nombre", sortable: false },
      { text: "Centro costo", value: "centro_costo", sortable: false },
      { text: "Fecha Reg.", value: "fecha_reg", sortable: false },
      { text: "Fecha Act.", value: "fecha_act", sortable: false },
      { text: "Estado", value: "estado", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.searchTipesItems = [
      { id: "inv_almacenes.nombre", value: "Almacen" },
      { id: "ui.nombre", value: "Ubicación" },
    ];
    this.search = await this.$store.dispatch("loadQueryParams", this.search);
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
      this.search = {
        tipo: "",
        param: "",
        estadoBusSelec: "0",
        page: 1,
        totalPages: 0,
        pageSize: 9,
      };
      this.loadItems();
    },
    loadItems() {
      //PAGINATED ITEMS OF PRESCRIPCIONES
      this.loading = true;
      this.entriesItems = [];
      axios
        .post("/api/inventario/almacen/index", {
          page: this.search.page,
          pagesize: this.search.pageSize,
          search: this.search,
        })
        .then(({ data }) => {
          this.entriesItems = data.resultado.data;
          this.search.totalPages = data.resultado.last_page;
          this.$store.dispatch("asignQueryParams", this.search);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    openAlmacenForm(action, item = null) {
      this.showForm.almacen = true;
      this.actionForm.almacen = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style>
</style>

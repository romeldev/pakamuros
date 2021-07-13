<template>
  <v-card>
    <v-card-text class="pb-0">
      <v-data-table
        :headers="headers"
        :items="entriesItems"
        :loading="loading"
        loading-text="Cargando..."
        class="elevation-0"
      >
        <template v-slot:top>
          <v-toolbar flat>
            <v-toolbar-title>USUARIOS ACTIVOS</v-toolbar-title>
            <v-divider class="mx-4" inset vertical></v-divider>
            <v-row>
              <v-col cols="auto" class="py-0">
                <div class="input-group">
                  <div style="width: 200px !important">
                    <v-select
                      dense
                      solo
                      hide-details
                      single-line
                      class="form-control"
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
                    label="Parametro busqueda"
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
                </div>
              </v-col>
            </v-row>
            <v-spacer></v-spacer>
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
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  props: {
    clave: { type: String, required: false, default: "Empleado" },
  },
  components: {
    //PrescripcionForm: () => import("./PrescripcionForm.vue"),
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      production: false,
      prescripcionDetalles: false,
      contabilizarProd: false,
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
      production: false,
      prescripcionDetalles: false,
      contabilizarProd: false,
    },
    itemSelected: null,
  }),
  created() {
    Echo.join(`laboratorio`)
      .here((users) => {
        this.entriesItems = users;
      })
      .joining((user) => {
        this.entriesItems.unshift(user);
      })
      .leaving((user) => {
        foundIndex = this.entriesItems.findIndex(
          (x) => x.IdEmpleado === user.IdEmpleado
        );
        if (foundIndex >= 0) {
          this.entriesItems.splice(foundIndex, 1);
        }
      });

    //Verifica si tiene acceso a este submodulo mediante la clave
    this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  mounted() {
    this.initialForm();
    this.headers = [
      { text: "Id", value: "IdEmpleado", sortable: false },
      {
        text: "Apellidos y Nombres",
        value: "ApellidoPaterno",
        sortable: false,
      },
      { text: "DNI", value: "DNI", sortable: false },
      { text: "Usuario", value: "Usuario", sortable: false },
      { text: "Fecha Conexión", value: "fecha", sortable: false },
    ];
    this.searchTipesItems = [];
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
    //this.loadItems();
  },
  beforeDestroy() {
    Echo.leave("laboratorio");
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
    loadItems() {
      //PAGINATED ITEMS OF PRESCRIPCIONES
      this.loading = true;
      this.entriesItems = [];
      axios
        .post("/api/ejemplo", this.search)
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

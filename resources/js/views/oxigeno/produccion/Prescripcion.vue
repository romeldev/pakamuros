<template>
  <v-card>
    <v-card-text class="pb-0">
      <v-data-table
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
            <v-toolbar-title>Producción por red</v-toolbar-title>
            <v-divider class="mx-4" inset vertical></v-divider>
            <v-row>
              <v-col cols="9" class="py-0">
                <div class="input-group">
                  <span
                    class="input-group-text"
                    id="inputGroup-sizing-default"
                    style="width: 220px !important"
                    >Tipo Busqueda de paciente:</span
                  >
                  <div style="width: 200px !important">
                    <v-select
                      dense
                      solo
                      hide-details
                      single-line
                      class="form-control"
                      label="Tip. Busq. Paciente"
                      v-model="tipBusSelecOrd"
                      :items="tiposBusquedasOrd"
                      item-value="id"
                      item-text="value"
                      persistent-hint
                    ></v-select>
                  </div>
                  <v-text-field
                    class="form-control my-0 py-0"
                    style="width: 170px !important"
                    v-model="searchValue"
                    label="Parametro busqueda de paciente"
                    single-line
                    hide-details
                    v-on:keyup.enter="searchOrdenes"
                  ></v-text-field>
                  <div style="width: 130px !important">
                    <v-select
                      dense
                      solo
                      :dark="estadoBusSelecOrd === 'Incompleto'"
                      hide-details
                      single-line
                      :class="
                        estadoBusSelecOrd === 'Incompleto'
                          ? 'form-control error'
                          : 'form-control'
                      "
                      label="Estados"
                      v-model="estadoBusSelecOrd"
                      :items="estadosBusquedasOrd"
                      item-value="id"
                      item-text="value"
                      persistent-hint
                    ></v-select>
                  </div>
                  <v-btn
                    depressed
                    class="btn btn-outline-secondary"
                    color="primary"
                    :loading="loading"
                    @click="searchOrdenes"
                  >
                    Buscar
                  </v-btn>
                </div>
              </v-col>
              <v-col
                cols="3"
                class="py-0 d-flex justify-space-between"
                align-self="end"
              >
                <v-btn
                  depressed
                  class="btn btn-outline-secondary mb-2"
                  color="secundary"
                  :loading="loading"
                  @click="limpiar()"
                >
                  Limpiar
                </v-btn>
                <v-btn
                  color="green darken-1"
                  dark
                  v-if="can('OrdenesPatologia', 'Agregar')"
                  class="mb-2"
                  @click="$router.push({ name: 'laboratorio.orden.registro' })"
                >
                  Registrar
                </v-btn>
              </v-col>
            </v-row>
            <v-spacer></v-spacer>
            <v-btn
              depressed
              color="primary"
              class="float-right text-xs mx-2"
              v-if="can(clave, 'Agregar')"
              :loading="loading"
              @click="closeLote()"
            >
              <i class="fa fa-plus"></i> &nbsp; Contabilizar Prod.
            </v-btn>
            <v-btn
              depressed
              color="success"
              class="float-right text-xs"
              v-if="can(clave, 'Agregar')"
              :loading="loading"
              @click="openProductionForm()"
            >
              <i class="fa fa-plus"></i> &nbsp; Registrar
            </v-btn>
          </v-toolbar>
          <prescripcion-form
            :dialog.sync="show.productionForm"
            :actions.sync="actionsPrescForm"
            :prescripcion.sync="PrescSelected"
          ></prescripcion-form>
        </template>
        <template v-slot:item.cantidad="{ item }">
          <span>{{ `${item.cantidad} ` }}m<sup>3</sup></span>
        </template>
        <template v-slot:item.estado="{ item }">
          <v-chip :color="item.estado === 'Abierto' ? 'green' : ''" x-small>
            <b>{{ item.estado }}</b></v-chip
          >
        </template>
        <template v-slot:item.fecha_apertura="{ item }">
          <span>{{ `${item.fecha_apertura} ${item.hora_apertura}` }}</span>
        </template>
        <template v-slot:item.fecha_cierre="{ item }">
          <span>{{
            `${item.fecha_cierre ? item.fecha_cierre : ""} ${
              item.hora_cierre ? item.hora_cierre : ""
            }`
          }}</span>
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
                @click="updateConsumo(item)"
              >
                <v-list-item-title class="blue--text">
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Actualizar consumo</v-list-item-title
                >
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </v-data-table>
      <v-row>
        <v-col cols="4" sm="3">
          <v-select
            v-model="pageSize"
            :items="pageSizes"
            label="Elementos por página"
            @change="handlePageSizeChange"
          ></v-select>
        </v-col>

        <v-col cols="12" sm="9">
          <v-pagination
            v-model="page"
            :length="totalPages"
            total-visible="7"
            next-icon="mdi-menu-right"
            prev-icon="mdi-menu-left"
            @input="handlePageChange"
            class="align-content-end"
          ></v-pagination>
        </v-col>
      </v-row>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  props: { clave: { type: String, required: false, default: "OXPR" } },
  components: {
    PrescripcionForm: () => import("./PrescripcionForm.vue"),
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    pageSize: 9,
    pageSizes: [3, 6, 9],
    loading: false,
    entriesItems: [],
    headers: [],
    show: {
      productionForm: false,
    },
    actionsPrescForm: "NONE",
    PrescSelected: null,
  }),
  watch: {
    actionsPrescForm(val) {
      if (val === "SUCCESS") {
        this.loadPrescripciones();
      }
    },
  },
  mounted() {
    this.loadPrescripciones();
    this.headers = [
      { text: "N° Cuenta", value: "id_atencion", sortable: false },
      { text: "Lote", value: "lote", sortable: false },
      { text: "Receta", value: "receta", sortable: false },
      { text: "Paciente", value: "Paciente", sortable: false },
      { text: "Consumo", value: "cantidad", sortable: false },
      { text: "Apertura", value: "fecha_apertura", sortable: false },
      { text: "Cierre", value: "fecha_cierre", sortable: false },
      { text: "Estado", value: "estado", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
  },
  methods: {
    initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.entriesItems = [];
    },
    handlePageChange(value) {
      this.page = value;
      this.loadPrescripciones();
    },
    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      this.loadPrescripciones();
    },
    loadPrescripciones() {
      this.loading = true;
      this.items = [];
      axios
        .post("/api/oxigeno/prescripciones/index", {
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          this.entriesItems = data.resultado.data;
          this.totalPages = data.resultado.last_page;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    closeLote() {
      this.loading = true;
      let id = this.$store.getters.GET_USER_ID;
      axios
        .post("/api/oxigeno/prescripciones/lote/cerrar", {
          id_empleado: id,
        })
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.loadPrescripciones();
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    updateConsumo(item) {
      this.PrescSelected = item;
      this.openProductionForm("UPDATE");
    },
    openProductionForm(Action = "CREATE") {
      this.show.productionForm = true;
      this.actionsPrescForm = Action;
    },
  },
};
</script>

<style>
</style>

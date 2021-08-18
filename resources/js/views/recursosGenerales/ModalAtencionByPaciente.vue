<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent max-width="80rem">
      <v-card>
        <v-card-title>
          <slot name="title"><h6>Buscar paciente</h6></slot>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-row>
            <v-col cols="3" class="py-0">
              <v-select
                dense
                outlined
                label="Tip. Busq. Paciente"
                v-model="tipBusSelecPac"
                :items="tiposBusquedasPac"
                item-value="id"
                item-text="nombre"
                persistent-hint
                return-object
                class="pr-4"
              ></v-select>
            </v-col>
            <v-col cols="5" class="py-0">
              <v-text-field
                dense
                ref="paciente_input_buscar"
                :error-messages="errors.IdPaciente"
                :rules="reglaNull"
                v-model="paramBusPac"
                v-on:keyup.enter="search(true)"
              ></v-text-field>
            </v-col>
            <v-col cols="2" class="py-0">
              <v-btn
                color="primary"
                block
                dark
                class="align-content-end"
                @click="search(true)"
              >
                <span class="fa fa-search"></span>
              </v-btn>
            </v-col>
            <v-col cols="2" class="py-0">
              <v-btn color="" block class="align-content-end" @click="clean()">
                LIMPIAR
              </v-btn>
            </v-col>
          </v-row>
          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            loading-text="Consultando pacientes..."
            class="elevation-1"
            disable-pagination
            :hide-default-footer="true"
          >
            <template v-slot:item.Estado="{ item }">
              <slot :estadoItem="item"
                ><v-chip
                  label
                  x-small
                  :color="item.Estado === 'Anulado' ? 'error' : ''"
                  v-text="item.Estado"
                >
                </v-chip
              ></slot>
            </template>
            <template v-slot:item.actions="{ item }">
              <v-btn
                color="primary"
                fab
                :disabled="item.Estado === 'Anulado'"
                x-small
                @click="addItem(item)"
              >
                <v-icon>mdi-plus</v-icon>
              </v-btn>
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
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>
<script>
export default {
  props: {
    showModal: { type: Boolean, default: false, required: true },
    urlSearchPac: {
      type: String,
      default: "/api/oxigeno/buscar/atenciones-covid",
      required: false,
    },
    return: { type: Object / Array, required: true },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading: false,
    pageSize: 6,
    pageSizes: [3, 6, 9],
    items: [],
    headers: [],
    footerProps: [],
    tipBusSelecPac: {},
    tiposBusquedasPac: [],
    paramBusPac: "",
    reglaNull: [],
    errors: [],
  }),
  watch: {
    showModal(val) {
      if (val == true) {
        this.paramBusPac = "";
        this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };
      }
    },
  },
  mounted() {
    // Combo
    this.tiposBusquedasPac = [
      { id: "IdAtencion", nombre: "N° Cuenta" },
      { id: "NroHistoriaClinica", nombre: "Historia Clínica" },
      { id: "NroDocumento", nombre: "N° Documento" },
      { id: "ApeNom", nombre: "Apellidos y nombres" },
    ];
    // Opcion seleccionada del combo
    this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };
    // Tabla
    this.headers = [
      { text: "N° Cuenta", value: "IdAtencion", sortable: false },
      { text: "N° Documento", value: "NroDocumento", sortable: false },
      {
        text: "Apellidos y Nombres",
        value: "ApellidosNombres",
        sortable: false,
      },
      { text: "N° Historia", value: "NroHistoriaClinica" },
      { text: "Servicio", value: "Servicio", sortable: false },
      { text: "Estado", value: "Estado", sortable: false },
      { text: "Fecha", value: "Fecha", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.footerProps = {
      "disable-items-per-page": true,
    };
  },
  methods: {
    initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.items = [];
    },
    search(restart = false) {
      if (restart == true) {
        this.page = 1;
      }
      this.loading = true;
      this.items = [];
      axios
        .post(this.urlSearchPac, {
          tipo: this.tipBusSelecPac.id,
          parametro: this.paramBusPac,
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          this.items = data.resultado.data;
          this.totalPages = data.resultado.last_page;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
            // console.log(error.request);
          } else {
            // console.log("Error", error.message);
          }
          // console.log(error.config);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    handlePageChange(value) {
      this.page = value;
      this.search();
    },

    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      this.search();
    },
    addItem(item) {
      this.$emit("update:return", item);
      this.close();
    },
    close() {
      this.$emit("update:showModal", false);
      this.initialForm();
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
    clean() {
      this.page = 1;
      this.paramBusPac = "";
      this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };
    },
  },
};
</script>

<style>
</style>

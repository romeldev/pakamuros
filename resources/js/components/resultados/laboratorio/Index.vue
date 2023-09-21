<template>
  <v-card>
    <v-card-title>
      <v-row>
        <v-col cols="12" class="py-0">
          <div class="input-group">
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 180px !important"
              >Especialidad:</span
            >
            <div>
              <v-autocomplete
                dense
                solo
                hide-details
                single-line
                class="form-control"
                label="Seleccione la procedencia"
                v-model="procedenciaId"
                :items="procedencias"
                item-value="IdDepartamento"
                item-text="Nombre"
                persistent-hint
                clearable
                @change="buscarServicoPorIdProcedencia()"
              ></v-autocomplete>
            </div>
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 180px !important"
              >Servicio:</span
            >
            <div>
              <v-autocomplete
                dense
                solo
                hide-details
                single-line
                class="form-control"
                auto-select-first
                label="Seleccione el servicio"
                v-model="servicioId"
                :items="servicios"
                item-value="IdServicio"
                item-text="Nombre"
                clearable
              >
              </v-autocomplete>
            </div>
          </div>
        </v-col>
        <v-col cols="12" class="pb-0">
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
              style="width: 200px !important"
              v-model="searchValue"
              label="Parámetro búsqueda de paciente"
              single-line
              hide-details
              v-on:keyup.enter="searchOrdenes"
            ></v-text-field>
            <v-btn
              depressed
              class="btn btn-outline-secondary"
              color="primary"
              :loading="loading"
              @click="searchOrdenes"
            >
              Buscar
            </v-btn>
            <v-btn
              depressed
              class="btn btn-outline-secondary"
              color="secundary"
              :loading="loading"
              @click="limpiar()"
            >
              Limpiar busqueda
            </v-btn>
          </div>
        </v-col>
      </v-row>
    </v-card-title>
    <v-card-text class="pb-0">
      <v-data-table
        :headers="headers"
        :items="items"
        :loading="loading"
        loading-text="Consultando Ordenes de laboratorio..."
        class="elevation-1"
        disable-pagination
        :hide-default-footer="true"
      >
        <template v-slot:item.Estado="{ item }">
          <v-chip
            class="ma-2 py-0 my-0"
            :color="getColor(item)"
            label
            x-small
            dark
            text-color="black"
          >
            {{ item.Estado }}
          </v-chip>
          <v-chip
            class="ma-2 py-0 my-0"
            :color="monthDiff(item.FechaCreacion) > 2 ? 'error' : 'green accent-3'"
            label
            x-small
            dark
            text-color="black"
          >
            {{ monthDiff(item.FechaCreacion) > 2 ? "NO VIGENTE" : "VIGENTE" }}
          </v-chip>
        </template>
        <template v-slot:item.DescripcionServicio="{ item }">
          <v-icon
            v-if="isEmergencia(item)"
            color="error"
            left
            dark
            title="Emergencia"
          >
            mdi-alert-decagram-outline
          </v-icon>
          {{ item.DescripcionServicio.toUpperCase() }}
        </template>
        <template v-slot:item.DescripcionProcedencia="{ item }">
          {{ item.DescripcionProcedencia.toUpperCase() }}
        </template>
        <template v-slot:item.actions="{ item }">
          <v-btn
            color="red"
            fab
            x-small
            dark
            @click="downloadInformePaciente(item)"
            v-if="item.Estado != 'Ingresado'"
          >
            <v-icon>mdi-file-document-box-outline</v-icon>
          </v-btn>
        </template> </v-data-table
      ><v-row>
        <v-col cols="4" sm="3">
          <v-select
            v-model="pageSize"
            :items="pageSizes"
            label="Items per Page"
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
          ></v-pagination>
        </v-col>
      </v-row>
    </v-card-text>
    <v-card-actions> </v-card-actions>
  </v-card>
</template>

<script>
export default {
  data: () => ({
    searchValue: "",
    loadingBuscar: false,
    isSearch: false,
    page: 1,
    totalPages: 0,
    loading: false,
    pageSize: 9,
    pageSizes: [3, 6, 9],
    items: [],
    diagnosticSelected: "",
    headers: [],
    procedencias: [],
    servicios: [],
    servicioId: 249,
    procedenciaId: 1,
    tiposBusquedasOrd: [
      { id: "CodigoReferencia", value: "N° referencia" },
      { id: "NroDocumento", value: "N° Doc. Pac" },
      { id: "ApellidosNombres", value: "Apell. y Nomb." },
    ],
    tipBusSelecOrd: "ApellidosNombres",
  }),
  watch: {
    servicioId(val) {
      if (val === undefined) {
        this.servicioId = null;
      } else {
        this.buscarProcedenciasporIdServicio();
      }
    },
    procedenciaId(val) {
      if (val === null) {
        this.getServicios();
      }
    },
  },
  mounted() {
    this.headers = [
      //{ text: "Tip. Referen.", value: "TipoReferencia" },
      //{ text: "Cod. Referen.", value: "CodigoReferencia" },
      { text: "ESTADO", value: "Estado",width: "5rem" },
      { text: "N° DOC.", value: "NroDocumento" },
      { text: "APELL. Y NOMB.", value: "ApellidosNombres" },
      { text: "SEXO", value: "Sexo" },
      { text: "EDAD", value: "Edad" },
      { text: "PROCEDENCIA", value: "DescripcionProcedencia" },
      { text: "SERVICIO", value: "DescripcionServicio" },
      // { text: "MEDIC. TRATAN.", value: "DescripcionMedicoTratante" },
      { text: "FECHA", value: "FechaCreacion" },
      { text: "RESULTADO", value: "actions", sortable: false },
    ];
    this.loadItems();
    this.getProcedencias();
    this.buscarServicoPorIdProcedencia();
  },
  methods: {
    initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.items = [];
      this.getServicios();
    },
    handlePageChange(value) {
      this.page = value;
      if (this.isSearch === false) {
        this.loadItems();
      } else {
        this.searchOrdenes();
      }
    },
    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      if (this.isSearch === false) {
        this.loadItems();
      } else {
        this.searchOrdenes();
      }
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
    getColor({ Estado }) {
      switch (Estado) {
        case "Ingresado":
          return "blue";
          break;
        case "Procesando":
          return "amber";
          break;
        case "Completado":
          return "green accent-3";
          break;
        default:
          return "amber";
          break;
      }
    },
    buscarProcedenciasporIdServicio() {
      axios
        .post(`/api/procedencias/listar-por-id-servicio`, {
          IdServicio: this.servicioId,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            this.procedenciaId = data.procedencia[0].IdDepartamento;
          } else {
            this.swalMessage(data.message);
          }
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
        });
    },
    loadItems() {
      this.loading = true;
      this.isSearch = false;
      axios
        .post(`/api/laboratorio/orden`, {
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            this.items = data.ordenes.data;
            this.totalPages = data.ordenes.last_page;
          } else {
            this.swalMessage(data.message);
          }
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
          this.isSearch = false;
          this.loading = false;
        });
    },
    searchOrdenes() {
      this.loading = true;
      this.isSearch = true;
      this.items = [];
      axios
        .post(`/api/resultados/laboratorio/buscar`, {
          tipo: this.tipBusSelecOrd,
          parametro: this.searchValue,
          page: this.page,
          pagesize: this.pageSize,
          idProcedencia: this.procedenciaId,
          idServicio: this.servicioId,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            this.items = data.ordenes.data;
            this.totalPages = data.ordenes.last_page;
          } else {
            this.swalMessage(data.message);
          }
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
    getServicios() {
      axios
        .post(`/api/servicios/listar`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.servicios = data.servicios;
          } else {
            this.swalMessage(data.message);
          }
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
        });
    },
    getProcedencias() {
      axios
        .post(`/api/resultados/procedencias/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.procedencias = data.procedencias;
          } else {
            this.swalMessage(data.message);
          }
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
        });
    },
    buscarServicoPorIdProcedencia() {
      if (this.procedenciaId === undefined) {
        this.servicios = [];
        this.procedenciaId = null;
        this.servicioId = null;
      } else {
        axios
          .post(`/api/resultados/servicios/listar-por-procedencia-select`, {
            IdDepartamento: this.procedenciaId,
          })
          .then(({ data }) => {
            if (data.message == "OK") {
              this.servicios = data.servicios;
            } else {
              this.swalMessage(data.message);
            }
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
          });
      }
    },
    limpiar() {
      this.isSearch = false;
      this.page = 1;
      this.searchValue = "";
      this.loadItems();
    },
    isEmergencia({ tipo_servicio }) {
      if (tipo_servicio != null) {
        switch (tipo_servicio.IdTipoServicio) {
          case 2:
            return true;
            break;
          case 4:
            return true;
            break;
          default:
            return false;
            break;
        }
      } else {
        return false;
      }
    },
    clearableProcedencia() {
      this.procedenciaId = null;
    },
    clearableServicio() {
      this.servicioId = null;
    },
    monthDiff(d1) {
      d1 = d1.split(" ");
      d1 = d1[0];
      d1 = d1.split("-");
      d1 = new Date(`${d1[1]}-${d1[0]}-${d1[2]}`);
      let d2 = new Date();
      var months;
      months = (d2.getFullYear() - d1.getFullYear()) * 12;
      months -= d1.getMonth();
      months += d2.getMonth();
      return months <= 0 ? 0 : months;
    },
    downloadInformePaciente(item) {
      window.open(
        `/laboratorio/orden/resultado/revisar/${item.IdOrdenLaboratorio}`,
        "_blank"
      );
    },
  },
};
</script>

<style></style>

<template>
  <v-card elevation="0">
    <v-card-title class="py-2">
      <v-btn small color="primary" class="mr-2" @click="openFormOrden()"
        ><v-icon left> mdi-file-outline </v-icon>AGREGAR</v-btn
      >
      <v-btn small color="primary" class="mr-2" @click="openFormOrden('edit')"
        ><v-icon left> mdi-lead-pencil </v-icon>MODIFICAR</v-btn
      >
      <v-btn small color="primary" class="mr-2" @click="openFormOrden('search')"
        ><v-icon left> mdi-magnify </v-icon>CONSULTAR</v-btn
      >
    </v-card-title>
    <v-card-text style="height: 31vh" class="py-1">
      <v-row>
        <v-col cols="4" class="px-1 pt-1 mt-1">
          <v-card elevation="0" style="height: 30vh">
            <fieldset>
              <legend>BÚSQUEDA</legend>
              <v-row>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="filter.nro_his_cli"
                    label="N° H.C."
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="filter.nro_movim"
                    label="N° Movim."
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="filter.nro_cuenta"
                    label="N° Cuenta"
                  ></v-text-field>
                </v-col>
                <v-col class="px-1 pt-1 mt-1">
                  <v-text-field
                    dense
                    hide-details
                    v-model="filter.paciente"
                    label="Paciente"
                  ></v-text-field>
                </v-col>
              </v-row>
              <v-row>
                <fieldset>
                  <legend style="font-size: 11px !important">
                    Fechas de movimiento
                  </legend>
                  <v-row>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        :disabled="search.filtrar_cpt"
                        type="datetime"
                        placeholder="día/mes/año hora:min"
                        v-model="search.fecha_movim_inicio"
                        label="Fecha Inicio"
                      ></v-text-field>
                    </v-col>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        type="datetime"
                        :disabled="search.filtrar_cpt"
                        placeholder="día/mes/año hora:min"
                        v-model="search.fecha_movim_fin"
                        label="Fecha Fin"
                      ></v-text-field>
                    </v-col>
                    <v-col class="text-right">
                      <v-btn
                        small
                        color="primary"
                        @click="searchFactOrdenServicio()"
                      >
                        BUSCAR
                      </v-btn>
                    </v-col>
                  </v-row>
                </fieldset>
              </v-row>
              <v-row>
                <fieldset class="mb-1">
                  <legend style="font-size: 11px !important">
                    <input
                      type="checkbox"
                      id="cbox_cpt"
                      v-model="search.filtrar_cpt"
                      value="first_checkbox"
                      class="blue--color"
                    />
                    Filtrar por fechas realizar CPT
                  </legend>
                  <v-row>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        :disabled="!search.filtrar_cpt"
                        placeholder="día/mes/año"
                        v-model="search.fecha_cpt_inicio"
                        label="Fecha Inicio"
                        type="datetime"
                      ></v-text-field>
                    </v-col>
                    <v-col class="px-1 py-1 my-1">
                      <v-text-field
                        dense
                        hide-details
                        asp-format="{0:dd-MM-yyyy}"
                        :disabled="!search.filtrar_cpt"
                        v-model="search.fecha_cpt_fin"
                        placeholder="día/mes/año"
                        label="Fecha Fin"
                        type="datetime"
                      ></v-text-field>
                    </v-col>
                    <v-col class="text-right">
                      <v-btn small> LIMPIAR </v-btn>
                    </v-col>
                  </v-row>
                </fieldset>
              </v-row>
            </fieldset>
          </v-card>
        </v-col>
        <v-col cols="3" class="px-1 pt-1 mt-1">
          <v-card elevation="0" style="height: 30vh">
            <fieldset>
              <legend>BOLETAS PENDIENTES</legend>
              <div class="scroll">
                <v-simple-table dense>
                  <template v-slot:default>
                    <thead>
                      <tr>
                        <th>Boleta</th>
                        <th>Total</th>
                        <th>Fecha</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(comprobante, i_c) in comprobantes"
                        :key="i_c"
                        @click="
                          selectIndex(
                            comprobante.IdComprobantePago,
                            'comprobante'
                          )
                        "
                        :class="
                          comprobante.IdComprobantePago === indexSelected &&
                          typeSelected === 'comprobante'
                            ? 'blue--text'
                            : ''
                        "
                      >
                        <td>{{ comprobante.Boleta }}</td>
                        <td>{{ comprobante.Total }}</td>
                        <td>{{ dateTimeFormat(comprobante.FechaCobranza) }}</td>
                      </tr>
                    </tbody>
                  </template>
                </v-simple-table>
              </div>
            </fieldset>
          </v-card>
        </v-col>
      </v-row>
    </v-card-text>
    <v-card-text class="py-1">
      <v-row>
        <v-col cols="12" class="px-1 pt-1 mt-1">
          <v-card elevation="0" style="height: 30vh">
            <fieldset height="35vh">
              <legend>LISTADO DE ORDENES</legend>
              <v-simple-table dense>
                <template v-slot:default>
                  <thead>
                    <tr>
                      <th>N° Movimiento</th>
                      <th>N° Cuenta</th>
                      <th>N° H.C.</th>
                      <th>Paciente</th>
                      <th>Estado Orden</th>
                      <th>F.Registro</th>
                      <th>Ordena Prueba</th>
                      <th>FechaHoraRealizaCPT</th>
                      <th>FechaNacimiento</th>
                      <th>IdTipoSexo</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(factOrden, i) in factOrdenesServicios"
                      :key="i"
                      @click="selectIndex(factOrden.IdMovimiento, 'factOden')"
                      :class="
                        factOrden.IdMovimiento === indexSelected &&
                        typeSelected === 'factOden'
                          ? 'blue--text'
                          : ''
                      "
                    >
                      <td>{{ factOrden.IdMovimiento }}</td>
                      <td>{{ factOrden.IdCuentaAtencion }}</td>
                      <td>{{ factOrden.nroHistoriaClinica }}</td>
                      <td>{{ factOrden.Paciente }}</td>
                      <td>
                        <v-chip
                          class="ma-2 py-0 my-0"
                          :color="
                            factOrden.EstadoOrden == 'Anulado' ? 'error' : ''
                          "
                          label
                          x-small
                          dark
                          text-color="white"
                          v-text="factOrden.EstadoOrden"
                        >
                        </v-chip>
                      </td>
                      <td>{{ dateTimeFormat(factOrden.FechaCreacion) }}</td>
                      <td>{{ factOrden.ordenaPrueba }}</td>
                      <td>
                        {{ dateTimeFormat(factOrden.FechaHoraRealizaCpt) }}
                      </td>
                      <td>{{ dateTimeFormat(factOrden.FechaNacimiento) }}</td>
                      <td>{{ factOrden.idTipoSexo }}</td>
                    </tr>
                  </tbody>
                </template>
              </v-simple-table>
            </fieldset>
          </v-card>
        </v-col>
      </v-row>
    </v-card-text>
    <v-card-text class="py-1">
      <v-row>
        <fieldset height="35vh">
          <legend>DETALLE DE LA ORDEN</legend>
          <v-row>
            <v-col class="px-1 pt-1 mt-1" cols="auto">
              <v-text-field
                dense
                hide-details
                v-model="filter.nro_his_cli"
                label="N° H.C."
              ></v-text-field>
            </v-col>
            <v-col class="px-1 pt-1 mt-1" cols="auto">
              <v-text-field
                dense
                hide-details
                v-model="filter.nro_movim"
                label="N° Movim."
              ></v-text-field>
            </v-col>
            <v-col class="px-1 pt-1 mt-1" cols="auto">
              <v-text-field
                dense
                hide-details
                v-model="filter.nro_cuenta"
                label="N° Cuenta"
              ></v-text-field>
            </v-col>
            <v-col class="px-1 pt-1 mt-1" cols="auto">
              <v-text-field
                dense
                hide-details
                v-model="filter.paciente"
                label="Paciente"
              ></v-text-field>
            </v-col>
          </v-row>
        </fieldset>
      </v-row>
    </v-card-text>
    <form-orden
      :showModal.sync="showFormOrden"
      :action.sync="actionFormOrden"
      :ordenId="ordernId"
      :return.sync="returnFormOrden"
    ></form-orden>
  </v-card>
</template>

<script>
export default {
  name: "patologia",
  components: {
    FormOrden: () => import("./FormOrden.vue"),
  },
  data: () => ({
    loading: false,
    showFormOrden: false,
    actionFormOrden: "new",
    returnFormOrden: {},
    ordernId: 0,
    filter: {
      nro_his_cli: "",
      nro_movim: "",
      nro_cuenta: "",
      paciente: "",
    },
    search: {
      fecha_movim_inicio: "",
      fecha_movim_fin: "",
      filtrar_cpt: false,
      fecha_cpt_inicio: "",
      fecha_cpt_fin: "",
    },
    entries: [],
    comprobantes: [],
    indexSelected: null,
    typeSelected: null,
  }),
  watch: {
    "filter.filtrar_cpt": {
      handler: function (val, oldVal) {},
    },
  },
  computed: {
    factOrdenesServicios() {
      return this.entries.filter((entry) => {
        const {
          nroHistoriaClinica,
          IdMovimiento,
          IdCuentaAtencion,
          Paciente,
        } = entry;
        let estado = true;
        if (this.filter.nro_his_cli.length > 0) {
          if (!(nroHistoriaClinica == this.filter.nro_his_cli)) {
            return false;
          }
        }
        if (this.filter.nro_movim.length) {
          if (!(IdMovimiento == this.filter.nro_movim)) {
            return false;
          }
        }
        if (this.filter.nro_cuenta.length) {
          if (!(IdCuentaAtencion == this.filter.nro_cuenta)) {
            return false;
          }
        }
        if (this.filter.paciente.length) {
          if (!(Paciente == this.filter.paciente.toUpperCase())) {
            return false;
          }
        }
        return estado;
      });
    },
  },
  created() {},
  mounted() {
    let currentDate = new Date()
      .toLocaleString("en-GB", { timeZone: "America/Lima" })
      .substr(0, 10);
    this.search.fecha_movim_inicio = `${currentDate} 07:00`;
    this.search.fecha_movim_fin = `${currentDate} 19:00`;
    this.search.fecha_cpt_inicio = currentDate;
    this.search.fecha_cpt_fin = currentDate;
  },
  methods: {
    openFormOrden(action = "new") {
      this.actionFormOrden = action;
      this.showFormOrden = true;
    },
    searchFactOrdenServicio() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/buscar-orden-servicio-fechas`,
          {
            param: this.search,
          }
        )
        .then(({ data }) => {
          this.entries = data.resultado;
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
      this.searchFactOrdenServicioComprobante();
    },
    searchFactOrdenServicioComprobante() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/buscar-orden-servicio-fechas-comprobante`,
          {
            param: this.search,
          }
        )
        .then(({ data }) => {
          this.comprobantes = data.resultado;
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
    selectIndex(idElement, type) {
      this.indexSelected = idElement;
      this.typeSelected = type;
    },
    dateTimeFormat(dateTime) {
      return Moment(dateTime).format("YYYY-MM-DD hh:mm a");
    },
  },
};
</script>
<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 1px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
  height: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
tr > td {
  font-size: 11px !important;
}
tr > th {
  font-size: 11px !important;
}
div.scroll {
  margin: 4px, 4px;
  padding: 4px;
  height: 25vh;
  overflow-x: hidden;
  overflow-y: auto;
  text-align: justify;
}
</style>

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
    <v-card-text class="py-1">
      <v-row>
        <v-col cols="7" class="pb-0 pt-1">
          <v-card elevation="0">
            <fieldset>
              <legend>BÚSQUEDA</legend>
              <v-row>
                <v-col class="pb-0 pt-1 pl-1 pr-1">
                  <div class="input-group">
                    <span class="input-group-text input-x-small" id="input-date"
                      >N° H.C.:
                    </span>
                    <input
                      type="number"
                      class="form-control input-x-small"
                      placeholder="N° H.C."
                      v-model="filter.nro_his_cli"
                    />
                  </div>
                </v-col>
                <v-col class="pb-0 pt-1 pl-0 pr-1">
                  <div class="input-group">
                    <span class="input-group-text input-x-small" id="input-date"
                      >N° Mov.:
                    </span>
                    <input
                      type="number"
                      class="form-control input-x-small"
                      placeholder="Movimiento"
                      v-model="filter.nro_movim"
                    />
                  </div>
                </v-col>
                <v-col class="pb-0 pt-1 pl-0 pr-1">
                  <div class="input-group">
                    <span class="input-group-text input-x-small" id="input-date"
                      >N° Cuenta:
                    </span>
                    <input
                      type="number"
                      class="form-control input-x-small"
                      placeholder="Cuenta"
                      v-model="filter.nro_cuenta"
                    />
                  </div>
                </v-col>
                <v-col class="pb-0 pt-1 pl-0 pr-1">
                  <div class="input-group">
                    <span class="input-group-text input-x-small" id="input-date"
                      >Paciente:
                    </span>
                    <input
                      type="text"
                      class="form-control input-x-small"
                      placeholder="Paciente"
                      v-model="filter.paciente"
                    />
                  </div>
                </v-col>
              </v-row>
              <v-row>
                <fieldset>
                  <legend style="font-size: 11px !important">
                    Fechas de movimiento
                  </legend>
                  <v-row>
                    <v-col class="pb-0 pt-1 pl-1 pr-1">
                      <div class="input-group">
                        <span
                          class="input-group-text input-x-small"
                          id="input-date"
                          >Fecha Inicio:
                        </span>
                        <input
                          type="datetime"
                          class="form-control input-x-small"
                          :disabled="search.filtrar_cpt"
                          placeholder="día/mes/año hora:min"
                          v-model="search.fecha_movim_inicio"
                        />
                      </div>
                    </v-col>
                    <v-col class="pb-0 pt-1 pl-0 pr-1">
                      <div class="input-group">
                        <span
                          class="input-group-text input-x-small"
                          id="input-date"
                          >Fecha Fin:
                        </span>
                        <input
                          type="datetime"
                          class="form-control input-x-small"
                          :disabled="search.filtrar_cpt"
                          placeholder="día/mes/año hora:min"
                          v-model="search.fecha_movim_fin"
                        />
                      </div>
                    </v-col>
                    <v-col class="text-right pb-0 pt-1">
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
                    <v-col class="pb-0 pt-1 pl-1 pr-1">
                      <div class="input-group">
                        <span
                          class="input-group-text input-x-small"
                          id="input-date"
                          >Fecha Inicio:
                        </span>
                        <input
                          class="form-control input-x-small"
                          :disabled="!search.filtrar_cpt"
                          placeholder="día/mes/año"
                          v-model="search.fecha_cpt_inicio"
                          label="Fecha Inicio"
                        />
                      </div>
                    </v-col>
                    <v-col class="pb-1 pt-1 pl-0 pr-1">
                      <div class="input-group">
                        <span
                          class="input-group-text input-x-small"
                          id="input-date"
                          >Fecha Inicio:
                        </span>
                        <input
                          class="form-control input-x-small"
                          :disabled="!search.filtrar_cpt"
                          v-model="search.fecha_cpt_fin"
                          placeholder="día/mes/año"
                          label="Fecha Inicio"
                        />
                      </div>
                    </v-col>
                    <v-col class="text-right pb-1 pt-1 pl-0 pr-1">
                      <v-btn small> LIMPIAR </v-btn>
                    </v-col>
                  </v-row>
                </fieldset>
              </v-row>
            </fieldset>
          </v-card>
        </v-col>
        <v-col cols="3" class="px-1 pt-1 mt-1">
          <v-card elevation="0">
            <div class="scroll">
              <table class="table">
                <thead>
                  <tr>
                    <th colspan="3">Boletas Pendientes</th>
                  </tr>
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
                    @click="boletaSelected = comprobante"
                    :class="
                      comprobante.IdComprobantePago ===
                      boletaSelected.IdComprobantePago
                        ? 'blue--text'
                        : ''
                    "
                  >
                    <td>{{ comprobante.Boleta }}</td>
                    <td>{{ comprobante.Total }}</td>
                    <td>{{ dateTimeFormat(comprobante.FechaCobranza) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </v-card>
        </v-col>
      </v-row>
    </v-card-text>
    <v-card-text class="py-1">
      <v-row>
        <v-col cols="12" class="pt-1 mt-1">
          <v-card elevation="0">
            <fieldset height="35vh">
              <legend>LISTADO DE ORDENES</legend>
              <div class="scroll">
                <table class="table">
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
                      @click="ordenSelected = factOrden"
                      :class="
                        factOrden.IdMovimiento === ordenSelected.IdMovimiento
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
                </table>
              </div>
            </fieldset>
          </v-card>
        </v-col>
      </v-row>
    </v-card-text>
    <v-card-text class="py-1">
      <v-row>
        <v-col cols="12" class="pt-1 mt-1">
          <fieldset>
            <legend>DETALLE DE LA ORDEN</legend>
            <v-row>
              <v-col class="pl-1 pr-1 pb-0 pt-1" cols="auto">
                <div class="input-group">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 150px !important"
                    id="input-date"
                    >Nombre y apellidos:
                  </span>
                  <input
                    type="text"
                    class="form-control input-x-small"
                    placeholder="Paciente"
                    aria-label="Paciente"
                    style="width: 15rem !important"
                    disabled
                    aria-describedby="Paciente"
                    v-model="ordenSelected.Paciente"
                  />
                </div>
              </v-col>
              <v-col class="pl-0 pr-1 pb-0 pt-1" cols="auto">
                <div class="input-group">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 100px !important"
                    id="input-date"
                    >Id Paciente:
                  </span>
                  <input
                    type="number"
                    class="form-control input-x-small"
                    placeholder="Id Paciente"
                    aria-label="Paciente"
                    style="width: 100px !important"
                    aria-describedby="Paciente"
                    disabled
                    v-model="ordenSelected.IdPaciente"
                  />
                </div>
              </v-col>
              <v-col class="pl-0 pr-1 pb-0 pt-1" cols="auto">
                <div class="input-group">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 150px !important"
                    id="input-date"
                    >Historia Clinica:
                  </span>
                  <input
                    type="number"
                    class="form-control input-x-small"
                    placeholder="Historia Clinica"
                    aria-label="Paciente"
                    style="width: 100px !important"
                    disabled
                    aria-describedby="Paciente"
                    v-model="ordenSelected.nroHistoriaClinica"
                  />
                </div>
              </v-col>
              <v-col class="pl-0 pr-1 pb-0 pt-1" cols="auto">
                <v-btn
                  color="primary"
                  x-small
                  class="mr-2"
                  @click="openFormOrden()"
                >
                  <v-icon left> mdi-file-outline </v-icon>IMPRIMIR</v-btn
                >
              </v-col>
            </v-row>
            <v-row>
              <v-col class="pl-1 pr-1 pt-1 pb-0" cols="auto">
                <label class="mb-0 black--text"
                  ><strong>Total: </strong>S/.
                  {{ montosTotalesDetFact.amount }}</label
                >
              </v-col>
              <v-col class="pl-1 pr-1 pt-1 pb-0" cols="auto">
                <label class="mb-0 black--text"
                  ><strong>Items Registrados: </strong
                  >{{ montosTotalesDetFact.registrados }}</label
                >
              </v-col>
              <v-col class="pl-1 pr-1 pt-1 pb-0" cols="auto">
                <label class="mb-0 black--text"
                  ><strong>Items Con Resultados: </strong
                  >{{ montosTotalesDetFact.completos }}</label
                >
              </v-col>
            </v-row>
            <v-row>
              <v-col class="pt-0 mt-0">
                <div class="scroll">
                  <table class="table">
                    <thead>
                      <tr>
                        <th width="5%">Imprime</th>
                        <th width="5%">N°</th>
                        <th width="5%">C. Prueba</th>
                        <th>Nombre Prueba</th>
                        <th width="5%">Cantidad</th>
                        <th width="5%">Precio</th>
                        <th width="5%">Total</th>
                        <th width="5%">Resultado</th>
                        <th width="10%">Resultado Automatico</th>
                        <th width="20%">Obs. Receta</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(detFactOrden, i_dfo) in detalleFacOrden"
                        :key="i_dfo"
                      >
                        <td>
                          <input
                            type="checkbox"
                            disabled
                            checked
                            class="blue--color"
                          />
                        </td>
                        <td>{{ i_dfo + 1 }}</td>
                        <td>{{ detFactOrden.Codigo }}</td>
                        <td>{{ detFactOrden.Nombre }}</td>
                        <td>{{ detFactOrden.Cantidad }}</td>
                        <td>{{ detFactOrden.Precio }}</td>
                        <td>{{ detFactOrden.Total }}</td>
                        <td>
                          {{
                            detFactOrden.resultado_items.ValorTexto
                              ? "SI"
                              : "NO"
                          }}
                        </td>
                        <td>
                          <input
                            type="checkbox"
                            disabled
                            :checked="
                              detFactOrden.ResultadoAutomatico == 0
                                ? false
                                : true
                            "
                            class="blue--color"
                          />
                        </td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </v-col>
            </v-row>
          </fieldset>
        </v-col>
      </v-row>
    </v-card-text>
    <form-orden
      :showModal.sync="showFormOrden"
      :action.sync="actionFormOrden"
      :ordenSelected="ordenSelected"
      :boletaSelected="boletaSelected"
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
    showFormOrden: true,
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
    detalleFacOrden: [],
    ordenSelected: {},
    boletaSelected: {},
    detFactOrdenSelected: {},
  }),
  watch: {
    "filter.filtrar_cpt": {
      handler: function (val, oldVal) {},
    },
    ordenSelected(val) {
      if (val) {
        this.searchDetalleFactOrden();
      }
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
    montosTotalesDetFact() {
      let amount = 0;
      let compl = 0;
      this.detalleFacOrden.forEach((v) => {
        amount += parseFloat(v.Total);
        if (v.resultado_items.ValorTexto) {
          compl++;
        }
      });
      return {
        amount: amount,
        registrados: this.detalleFacOrden.length,
        completos: compl,
      };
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
    searchDetalleFactOrden() {
      axios
        .post(`/api/laboratorio/anato-patologica/buscar-detalle-orden`, {
          param: {
            id_orden: this.ordenSelected.IdOrden,
            id_movimiento: this.ordenSelected.IdMovimiento,
          },
        })
        .then(({ data }) => {
          this.detalleFacOrden = data.resultado;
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
    async searchBuscaResultadoOrden(element) {
      axios
        .post(`/api/laboratorio/anato-patologica/buscar-resultado-orden`, {
          param: {
            id_orden: this.ordenSelected.IdOrden,
            id_analisis: element.Codigo,
          },
        })
        .then(({ data }) => {
          console.log(data);
          //this.detalleFacOrden = data.resultado;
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
        .finally(() => {});
    },
    selectOrdenFact(element) {
      this.ordenSelected;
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
  font-size: 0.7rem !important;
}
tr > th {
  font-size: 0.7rem !important;
}
div.scroll {
  margin: 4px, 4px;
  padding: 4px;
  height: 20vh;
  overflow-x: hidden;
  overflow-y: auto;
  text-align: justify;
}
.input-x-small {
  height: 1.5rem !important;
  font-size: 0.8rem !important;
}
.table th,
.table td {
  padding: 0rem;
}
</style>

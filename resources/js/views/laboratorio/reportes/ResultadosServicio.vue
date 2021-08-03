<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>Reportes de Examenes de Inmunologia</h3>
        <hr />
        <form @submit.prevent="generarReporte">
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">FILTRAR POR ÁREA</legend>
            <v-row>
              <v-col cols="auto">
                <div class="form-group">
                  <div class="input-group">
                    <span
                      class="input-group-text"
                      id="inputGroup-sizing-default"
                      style="width: 180px !important"
                      >Área:</span
                    >
                    <div>
                      <v-select
                        dense
                        solo
                        hide-details
                        single-line
                        class="form-control"
                        auto-select-first
                        label="Seleccione el area"
                        v-model="parametros.IdAreaLaboratorio"
                        :items="areasLaboratorio"
                        item-value="IdAreaLaboratorio"
                        item-text="Nombre"
                      >
                      </v-select>
                    </div>
                  </div>
                </div>
              </v-col>
            </v-row>
          </fieldset>
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">
              FILTRAR POR SERVICIOS
            </legend>
            <v-row>
              <v-col cols="auto">
                <div class="form-group">
                  <div class="input-group">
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
                        v-model="parametros.servicioId"
                        :items="servicios"
                        item-value="IdServicio"
                        item-text="Nombre"
                        clearable
                      >
                      </v-autocomplete>
                    </div>
                  </div>
                </div>
              </v-col>
            </v-row>
          </fieldset>
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">
              <input
                type="checkbox"
                id="cbox_cpt"
                v-model="parametros.filtrarPaciente"
                value="first_checkbox"
                class="blue--color"
              />
              FILTRAR POR PACIENTE Y ESTADO DE LA ORDEN
            </legend>
            <v-row>
              <v-col cols="9">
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
                      :disabled="!parametros.filtrarPaciente"
                      class="form-control"
                      label="Tip. Busq. Paciente"
                      v-model="parametros.tipBusSelecOrd"
                      :items="tiposBusquedasOrd"
                      item-value="id"
                      item-text="value"
                      persistent-hint
                    ></v-select>
                  </div>
                  <v-text-field
                    class="form-control my-0 py-0"
                    style="width: 170px !important"
                    :disabled="!parametros.filtrarPaciente"
                    v-model="parametros.searchValue"
                    label="Parametro busqueda de paciente"
                    single-line
                    hide-details
                    v-on:keyup.enter="generarReporte"
                  ></v-text-field>
                  <div style="width: 200px !important">
                    <v-select
                      dense
                      solo
                      :dark="parametros.estadoBusSelecOrd === 'Incompleto'"
                      hide-details
                      single-line
                      :class="
                        parametros.estadoBusSelecOrd === 'Incompleto'
                          ? 'form-control error'
                          : 'form-control'
                      "
                      label="Estados"
                      v-model="parametros.estadoBusSelecOrd"
                      :items="estadosBusquedasOrd"
                      :disabled="!parametros.filtrarPaciente"
                      item-value="id"
                      item-text="value"
                      persistent-hint
                    ></v-select>
                  </div>
                </div>
              </v-col>
            </v-row>
          </fieldset>
          <v-divider></v-divider>
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">
              FILTRAR POR FECHAS
            </legend>
            <v-row>
              <v-col cols="auto">
                <div class="form-group">
                  <div class="input-group">
                    <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                      >Fecha inicio:
                    </span>
                    <v-text-field
                      class="form-control my-0 py-0"
                      name="txtFecha"
                      type="date"
                      :disabled="!parametros.filtrarFechas"
                      v-model="parametros.fechaMenor"
                    ></v-text-field>
                  </div>
                </div>
              </v-col>
              <v-col cols="auto">
                <div class="form-group">
                  <div class="input-group">
                    <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                      >Fecha fin:
                    </span>
                    <v-text-field
                      class="form-control my-0 py-0"
                      name="txtFecha"
                      type="date"
                      :disabled="!parametros.filtrarFechas"
                      v-model="parametros.fechaMayor"
                    ></v-text-field>
                  </div>
                </div>
              </v-col>
            </v-row>
          </fieldset>


          <v-row>
            <v-col
              cols="6"
              class="d-flex justify-space-between"
              align-self="end"
            >
              <v-btn
                depressed
                class="btn btn-outline-secondary mb-2"
                block
                color="secundary"
                :loading="loading"
                @click="limpiar()"
              >
                Limpiar
              </v-btn>
            </v-col>
            <v-col
              cols="6"
              class="d-flex justify-space-between"
              align-self="end"
            >
              <v-btn
                depressed
                class="btn btn-outline-secondary mb-2"
                block
                color="primary"
                type="submit"
                :loading="loading"
                @click="generarReporte()"
              >
                Generar reporte
              </v-btn>
            </v-col>
          </v-row>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ReportTestGroup",
  data: () => ({
    loading: false,
    cajas: null,
    reportes: null,
    servicios: [],
    areasLaboratorio: [],
    tiposBusquedasOrd: [
      { id: "ApellidosNombres", value: "Apell. y Nomb." },
      { id: "ol.NroHistoriaClinica", value: "N° Historia Clinica" },
      { id: "NroDocumento", value: "Doc. Identidad" },
      { id: "IdOrdenLaboratorio", value: "N° Orden Laboratorio" },
      { id: "id_atencion", value: "N° Cuenta" },
    ],
    estadosBusquedasOrd: [
      { id: "Todos", value: "Todos" },
      { id: "Ingresado", value: "Ingresados" },
      { id: "Procesando", value: "Procesando" },
      { id: "Completado", value: "Completados" },
      { id: "Incompleto", value: "Incompletos" },
    ],
    parametros: {
      IdAreaLaboratorio: "3",
      filtrarServicio: true,
      servicioId: 249,
      filtrarPaciente: false,
      tipBusSelecOrd: "ApellidosNombres",
      estadoBusSelecOrd: "Todos",
      searchValue: "",
      filtrarFechas: true,
      fechaMenor: new Date().toISOString().substr(0, 10),
      fechaMayor: new Date().toISOString().substr(0, 10),
    },
    errors: null,
  }),
  watch: {
    "parametros.servicioId": {
      handler: function (val, oldVal) {
        if (val === undefined) {
          this.servicioId = null;
        }
      },
    },
  },
  mounted() {
    this.getServicios();
    this.getAreasLaboratorio();
  },
  methods: {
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
    getAreasLaboratorio() {
      axios.post("/api/laboratorio/areas/listar-select").then(({ data }) => {
        this.areasLaboratorio = data.resultado;
      });
    },
    generarReporte() {
      let p = this.parametros;
      let query = "?";
      query = query + `filtrarFechas=${p.filtrarFechas}&`;
      query = query + `servicioId=${p.servicioId}&`;
      query = query + `id_area=${p.IdAreaLaboratorio}&`;
      if (p.filtrarFechas) {
        if (p.fechaMenor === null || p.fechaMayor === null) {
          Toast.fire({
            icon: "error",
            title: "Las fechas son obligatorias",
          });
          return;
        }
        query = query + `fechaMenor=${p.fechaMenor}&`;
        query = query + `fechaMayor=${p.fechaMayor}&`;
      }
      if (p.searchValue.length > 0) {
        query = query + `filtarValue=true&`;
        query = query + `tipo=${p.tipBusSelecOrd}&`;
        query = query + `estado=${p.estadoBusSelecOrd}&`;
        query = query + `parametro=${p.searchValue}&`;
      } else {
        query = query + `filtarValue=false&`;
      }
      /*if (p.searchValue.length === 0 && !p.filtrarFechas) {
        Toast.fire({
          icon: "error",
          title: "Debe ingresar parametros de busqueda",
        });
        return;
      }*/
      window.open(
        `/laboratorio/reports/orden/resultados/area-servicio/custom-reports/${query}`,
        "_blank"
      );
    },
    swalMessage(msg, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: msg,
        icon: icon,
        confirmButtonText: "OK",
      });
    },
    limpiar() {
      (this.parametros.filtrarServicio = true),
        (this.parametros.servicioId = 249),
        (this.parametros.filtrarPaciente = false),
        (this.parametros.tipBusSelecOrd = "ApellidosNombres"),
        (this.parametros.estadoBusSelecOrd = "Todos"),
        (this.parametros.searchValue = ""),
        (this.parametros.filtrarFechas = true),
        (this.parametros.fechaMenor = new Date().toISOString().substr(0, 10)),
        (this.parametros.fechaMayor = new Date().toISOString().substr(0, 10));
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
</style>


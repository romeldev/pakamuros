<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>Reportes de Examenes de Inmunologia</h3>
        <hr />
        <form @submit.prevent="generarReporte">
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">
              FILTRAR POR SERVICIOS
            </legend>
            <v-row>
              <v-col cols="auto">
                <v-autocomplete
                  dense
                  hide-details
                  outlined
                  auto-select-first
                  label="Servicio de Origen"
                  v-model="parametros.id_servicio_origen"
                  :items="servicios"
                  item-value="IdServicio"
                  item-text="Nombre"
                  clearable
                >
                </v-autocomplete>
              </v-col>
              <v-col cols="auto">
                <v-autocomplete
                  dense
                  hide-details
                  outlined
                  auto-select-first
                  label="Servicio de Destino"
                  v-model="parametros.id_servicio_destino"
                  :items="servicios"
                  item-value="IdServicio"
                  item-text="Nombre"
                  clearable
                >
                </v-autocomplete>
              </v-col>
            </v-row>
          </fieldset>
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">
              FILTRAR POR RAZON SOCIAL
              <small
                >(NOMBRE COMPLETO PACIENTE INTERNO, NOMBRE COMPLETO PACIENTE
                EXTERNO O DEPENDENCIA)</small
              >
            </legend>
            <v-row>
              <v-col cols="6">
                <v-text-field
                  v-model="parametros.razon_social"
                  label="Apellido y Nombre"
                  outlined
                  dense
                  hide-details
                  clearable
                  v-on:keyup.enter="generarReporte"
                ></v-text-field>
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
                <v-text-field
                  outlined
                  dense
                  hide-details
                  name="txtFecha"
                  label="Fecha Inicio"
                  type="date"
                  v-model="parametros.fecha_inicial"
                ></v-text-field>
              </v-col>
              <v-col cols="auto">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  label="Fecha Fin"
                  name="txtFecha"
                  type="date"
                  v-model="parametros.fecha_final"
                ></v-text-field>
              </v-col>
            </v-row>
          </fieldset>
          <v-divider></v-divider>
          <v-row>
            <v-col cols="auto">
              <div class="form-group">
                <div class="input-group">
                  <span
                    class="input-group-text"
                    style="width: 150px !important"
                    id="input-date"
                    >Formato:
                  </span>
                  <v-autocomplete
                    dense
                    solo
                    single-line
                    class="form-control"
                    v-model="parametros.formato"
                    :items="entriesFormatos"
                    item-value="id"
                    item-text="name"
                  >
                  </v-autocomplete>
                </div>
              </div>
            </v-col>
          </v-row>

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
    parametros: {
      id_servicio_origen: null,
      id_servicio_destino: null,
      formato: "pdf",
      razon_social: null,
      fecha_inicial: new Date().toISOString().substr(0, 10),
      fecha_final: new Date().toISOString().substr(0, 10),
    },
    entriesFormatos: [
      { id: "pdf", name: "PDF" },
      { id: "excel", name: "Excel" },
    ],
    errors: [],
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
    generarReporte() {
      window.open(
        `/oxigeno/movimiento-contenedor/report?${QueryString.stringify(
          this.parametros
        )}`,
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
      Object.assign(this.parametros, {
        id_servicio_origen: null,
        id_servicio_destino: null,
        razon_social: null,
        fecha_inicial: new Date().toISOString().substr(0, 10),
        fecha_final: new Date().toISOString().substr(0, 10),
      });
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


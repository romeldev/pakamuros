<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>CONSOLIDADO MENSUAL EXAMENES POR PACIENTE</h3>
        <hr />
        <form @submit.prevent="generarReporte">
          <fieldset class="my-3">
            <legend
              style="
                display: flex !important;
                justify-content: space-around !important;
              "
            >
              <div class="form-check form-check-inline">
                <input
                  type="radio"
                  class="form-check-input"
                  id="check_nro_cuenta"
                  name="procedencia"
                  v-model="parametros.tp_bus"
                  value="NROCUENTA"
                />
                <label class="form-check-label" for="check_nro_cuenta">
                  ORDEN POR N° DE CUENTA
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input
                  type="radio"
                  id="check_paciente"
                  class="form-check-input"
                  name="procedencia"
                  v-model="parametros.tp_bus"
                  value="PACIENTE"
                />
                <label class="form-check-label" for="check_paciente">
                  ORDENES POR PACIENTE
                </label>
              </div>
            </legend>
            <v-row
              v-if="parametros.tipo_paciente === 'INTERNO'"
              justify="space-between"
            >
              <v-col cols="auto" class="py-1">
                <v-text-field
                  type="number"
                  dense
                  min="0"
                  outlined
                  label="N° Cuenta"
                  style="width: 10rem !important"
                  v-model="parametros.id_atencion"
                  v-on:keyup.enter="buscarAtencion()"
                  append-outer-icon="mdi-magnify"
                  @click:append-outer="show.modalAtencion = true"
                  :error-messages="errors.id_atencion"
                >
                </v-text-field>
              </v-col>
              <v-col cols="auto" class="py-1 px-1">
                <v-text-field
                  dense
                  disabled
                  style="width: 17rem !important"
                  v-bind:value="atencion.ApellidosNombres"
                  label="Paciente"
                >
                </v-text-field>
              </v-col>
              <v-col cols="auto" class="py-1">
                <v-text-field
                  dense
                  disabled
                  v-bind:value="atencion.Servicio"
                  placeholder="Servicio"
                  label="Servicio"
                ></v-text-field>
              </v-col>
            </v-row>
            <v-row>
              <v-col cols="12" class="py-5">
              <v-select
                v-model="parametros.fecha"
                :items="enabledMonths"
                hide-details
                dense
                required
                label="SELECCIONE MES DE REPORTE"
                no-data-text="SELECIONE PRIMERO UN PACIENTE"
              >
              </v-select>
              </v-col>
            </v-row>
          </fieldset>
          <v-divider></v-divider>
          <v-row justify="center">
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

        <modal-atencion-by-paciente
          :return.sync="atencion"
          urlSearchPac="/api/laboratorio/reporte/filtro-examenes-paciente"
          :showModal.sync="show.modalAtencion"
        >
          <h6 slot="title">BUSCAR PACIENTES CON ORDENES DE LABORATORIO</h6>
          <v-chip
            slot-scope="{ estadoItem }"
            label
            x-small
            :color="
              estadoItem.Estado === 'Ingresado'
                ? 'primary'
                : estadoItem.Estado === 'Procesando'
                ? 'warning'
                : 'success'
            "
            v-text="estadoItem.Estado"
          >
          </v-chip>
        </modal-atencion-by-paciente>
      </div>
    <v-alert border="top" colored-border type="info" elevation="2">
      LA OPCIÓN <strong>(ORDEN POR N° DE CUENTA)</strong> GENERARA LA ORDEN DE
      LABORATORIO QUE COINCIDE CON EL NUMERO DE CUENTA Y NOMBRE DEL PACIENTE,
      MIENTRAS QUE LA OPCIÓN <strong>(ORDENES POR PACIENTE)</strong> GENERARA UN
      ARCHIVO CON TODAS LAS ORDENES REGISTRADAS A NOMBRE DE DEL PACIENTE
    </v-alert>
    </div>
  </div>
</template>

<script>
import ModalAtencionByPaciente from "../../recursosGenerales/ModalAtencionByPaciente.vue";

export default {
  name: "ReportConsolidadoMensualPaciente",
  components: {
    ModalAtencionByPaciente,
  },
  data: () => ({
    loading: false,
    areasLaboratorio: [],
    parametros: {
      id_atencion: "",
      tp_bus: "NROCUENTA",
      tipo_paciente: "INTERNO",
      apellidos_nombres: "",
      IdPaciente: null,
      fecha: null,
    },
    show: {
      modalAtencion: false,
      modalPaciente: false,
    },
    atencion: {
      IdAtencion: "",
      ApellidosNombres: "",
      Servicio: "",
    },
    enabledMonths: [],
    errors: [],
  }),
  watch: {
    atencion(val) {
      this.parametros.id_atencion = val.IdAtencion;
      this.parametros.IdPaciente = val.IdPaciente;
      this.parametros.apellidos_nombres = val.ApellidosNombres;
      this.mesesPorOrdenesPaciente();
    },
  },
  mounted() {},
  methods: {
    mesesPorOrdenesPaciente() {
      this.loading = true;
      axios
        .post("/api/laboratorio/reporte/meses-ordenes-paciente", this.atencion)
        .then(({ data }) => {
          this.enabledMonths = data.months;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    buscarAtencion() {
      this.loading = true;
      this.items = [];
      axios
        .post("/api/oxigeno/buscar/atenciones-covid", {
          tipo: "IdAtencion",
          parametro: this.parametros.id_atencion,
        })
        .then(({ data }) => {
          if (data.resultado.data.length > 0) {
            this.atencion = data.resultado.data[0];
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
    generarReporte() {
      let p = this.parametros;
      if (this.parametros.tp_bus === "PACIENTE") {
        this.parametros.id_atencion = null;
      }
      if (p.id_atencion === null || p.id_atencion.length === 0) {
        if (p.apellidos_nombres === null || p.apellidos_nombres.length === 0) {
          Toast.fire({
            icon: "error",
            title: "Debe seleccionar un paciente",
          });
          return;
        }
      }
      if (p.fecha == null) {
          Toast.fire({
            icon: "error",
            title: "Debe selecionar el mes a consolidar",
          });
          return;
        }
      window.open(
        `/laboratorio/reports/consolidado-mensual-by-paciente?${QueryString.stringify(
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


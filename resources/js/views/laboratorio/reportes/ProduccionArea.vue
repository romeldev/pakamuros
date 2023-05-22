<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>REPORTE DE PRODUCCIÓN POR ÁREA</h3>
        <hr />
        <form @submit.prevent="generarReporte">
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
          <v-divider></v-divider>
          <fieldset class="mb-1">
            <legend style="font-size: 11px !important">FILTRAR POR MES</legend>
            <v-row justify="center">
              <v-date-picker
                v-model="parametros.fecha"
                full-width
                color="green lighten-1"
                type="month"
                class="mt-4"
                min="2021-04"
                :max="new Date().toISOString().substr(0, 7)"
              ></v-date-picker>
            </v-row>
          </fieldset>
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
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ReportAreaProduction",
  data: () => ({
    loading: false,
    areasLaboratorio: [],
    parametros: {
      IdAreaLaboratorio: "3",
      fecha: new Date().toISOString().substr(0, 7),
    },
    errors: null,
  }),
  watch: {},
  mounted() {
    this.getAreasLaboratorio();
  },
  methods: {
    getAreasLaboratorio() {
      axios.post("/api/laboratorio/areas/listar-select").then(({ data }) => {
        this.areasLaboratorio = data.resultado;
      });
    },
    generarReporte() {
      let p = this.parametros;
      let query = "?";
      query = query + `idArea=${p.IdAreaLaboratorio}&`;
      query = query + `fecha=${p.fecha}&`;
      window.open(
        `/laboratorio/orden/informe/custom-reports${query}`,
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


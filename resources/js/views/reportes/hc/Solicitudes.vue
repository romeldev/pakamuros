<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>Reporte de citas solicitadas</h3>
        <hr />
        <form @submit.prevent="generarReporte">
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
                    style="width: 200px !important"
                    id="input-edad"
                    >Hora inicio:
                  </span>
                  <v-text-field
                    type="time"
                    class="form-control my-0 py-0"
                    v-model="parametros.tiempoMenor"
                  ></v-text-field>
                </div>
              </div>
            </v-col>
          </v-row>
          <v-divider></v-divider>
          <v-row>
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
                    v-model="parametros.fechaMayor"
                  ></v-text-field>
                </div>
              </div>
            </v-col>
            <v-col cols="auto">
              <div class="form-group">
                <div class="input-group">
                  <span
                    class="input-group-text"
                    style="width: 200px !important"
                    id="input-edad"
                    >Hora fin:
                  </span>
                  <v-text-field
                    type="time"
                    class="form-control my-0 py-0"
                    v-model="parametros.tiempoMayor"
                  ></v-text-field>
                </div>
              </div>
            </v-col>
          </v-row>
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
          <button type="submit" class="btn btn-block btn-primary text-white">
            Generar reporte
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data: () => ({
    loading: true,
    cajas: null,
    reportes: null,
    parametros: {
      fechaMenor: new Date().toISOString().substr(0, 10),
      tiempoMenor: null,
      fechaMayor: new Date().toISOString().substr(0, 10),
      tiempoMayor: null,
      formato: 'pdf'
    },
    entriesFormatos: [
        {id:'pdf',name:'PDF'},
        {id:'excel',name:'Excel'},
    ],
    errors: null,
  }),
  watch: {},
  mounted() {},
  methods: {
    generarReporte() {
      let p = this.parametros;
      let query = "?";
      if (p.fechaMenor === null || p.fechaMayor === null) {
        this.toastError("Las fechas son obligatorias");
        return;
      }
      query = query + `formato=${p.formato}&`;
      query = query + `fechaMenor=${p.fechaMenor}&`;
      query = query + `fechaMayor=${p.fechaMayor}&`;
      query = query + `tiempoMenor=${p.tiempoMenor}&`;
      query = query + `tiempoMayor=${p.tiempoMayor}`;
      window.open(`/reports/hc/solicitadas/${query}`, "_blank");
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

<style></style>

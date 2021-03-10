<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3>Reporte diario por caja</h3>
        <hr />
        <form @submit.prevent="buscarReportes">
          <div class="form-group">
            <label for="txtFecha">Seleccione fecha de apertura de caja</label>
            <input type="date" class="form-control" name="txtFecha" v-model="txtFecha" />
          </div>

          <div class="form-group">
            <label for="txtIdCaja">Seleccione caja</label>
            <select class="form-control" name="txtIdCaja" v-model="cajaSelected">
              <option v-for="(caja, i) in cajas" :key="i" :value="caja.IdCaja">
                {{ caja.Descripcion }}
              </option>
            </select>
          </div>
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
    txtFecha: new Date().toISOString().substr(0, 10),
    cajaSelected: null,
  }),
  watch: {
    cajas(val) {
      if (this.cajas.length > 0) {
        this.cajaSelected = this.cajaSelected = this.cajas[0].IdCaja;
      }
    },
  },
  created() {
    this.$store.dispatch("can", "GestionCaja");
    this.initialize();
  },
  methods: {
    initialize() {
      this.loading = true;
      axios.post("/api/caja/cajas").then(({ data }) => {
        if (data.message === "OK") {
          this.cajas = data.cajas;
        }
        this.loading = false;
      });
    },
    buscarReportes() {
      window.open(
        `/caja/reporte_diario_caja/${this.cajaSelected}/${this.txtFecha}`,
        "_blank"
      );
    },
  },
};
</script>

<style></style>

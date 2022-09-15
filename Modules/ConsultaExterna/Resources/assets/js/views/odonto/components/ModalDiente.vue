<template>
  <div class="text-center">
    <v-dialog v-model="show" width="50rem">
      <v-card>
        <v-card-title class="headline">
          ESTADO DEL DIENTE
          <strong>{{ `(${diente.cuadrante}${diente.posicion})` }}</strong>
        </v-card-title>
        <v-card-text>
          <div class="row">
            <div class="col-md-6 col-lg-6">
              <div class="diente-container">
                <div class="diente-with">
                  <DienteSup
                    v-if="posicion === 'sup'"
                    :id="`${diente.cuadrante}${diente.posicion}`"
                    :raiz="diente.tipo_raiz"
                    :oclusal="diente.tipo_oclusal"
                    @seccionClick="seccionSelected"
                    class="svg-hover"
                  ></DienteSup>
                  <DienteInf
                    v-else
                    :id="`${diente.cuadrante}${diente.posicion}`"
                    :raiz="diente.tipo_raiz"
                    :oclusal="diente.tipo_oclusal"
                    @seccionClick="seccionSelected"
                    class="svg-hover"
                  ></DienteInf>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6">
              <v-autocomplete
                v-model="condicion"
                :items="meta.condiciones"
                label="Condicion"
                hide-details
                dense
                outlined
              ></v-autocomplete>
              <strong>{{ seccion }}</strong>
            </div>
          </div>
        </v-card-text>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
export default {
  props: {
    diente: { type: Object, default: () => {} },
  },
  components: {
    DienteSup,
    DienteInf,
  },
  data: () => ({
    meta: [],
    posicion: "sup",
    condicion: null,
    seccion: null,
    show: false,
  }),
  created() {
    this.getMeta();
  },
  methods: {
    openModal(data) {
      this.show = true;
      this.posicion = data;
      console.log(data);
    },
    seccionSelected(data) {
      this.seccion = data;
      console.log(data);
    },
    async getMeta() {
      if (this.meta.length != 0) return;
      try {
        const params = { service: "getMetaDiente" };
        const { data } = await axios.get(`/ce/common`, {
          params,
        });
        this.meta = data;
      } catch (error) {
        this.$toast(params.service, "danger");
      }
    },
  },
};
</script>


<style scoped>
.odonto-container {
  justify-content: center;
  display: flex;
}

.diente-container {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.diente-with {
  width: 10rem !important;
}
</style>


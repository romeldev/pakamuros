<template>
  <div class="text-center">
    <v-dialog v-model="show" width="50rem">
      <v-card>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <div class="diente-container">
              <strong>{{ `${diente.cuadrante}${diente.posicion}` }}</strong>
              <div class="diente-with">
                <DienteSup
                  :id="`${diente.cuadrante}${diente.posicion}`"
                  :raiz="diente.tipo_raiz"
                  :oclusal="diente.tipo_oclusal"
                  @seccionClick="selectDiente"
                  class="svg-hover"
                ></DienteSup>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6"></div>
        </div>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
export default {
  props: { diente: { type: Object, default: () => {} } },
  components: {
    DienteSup,
    DienteInf,
  },
  data: () => ({
    meta: [],
    show: false,
  }),
  methods: {
    openModal(data) {
      this.show = true;
      this.item = data.item;
      console.log(data);
    },
    selectDiente(data) {
        console.log(data);
      //this.$emit("emitClick", data);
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


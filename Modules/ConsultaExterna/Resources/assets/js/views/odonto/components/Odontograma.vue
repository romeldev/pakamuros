<template>
  <div>
    <div class="odonto-container text-center" v-if="isAdulto">
      <div
        v-for="i in dientes ? dientes.sup : []"
        class="diente-with magnify"
        :key="`${i.cuadrante}${i.posicion}`"
        @click="selectDiente(i, 'sup')"
      >
        <div class="diente-container">
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
          <diente-sup
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            class="svg-hover"
          ></diente-sup>
        </div>
      </div>
    </div>
    <div class="odonto-container text-center" v-if="isInfante">
      <div
        v-for="i in dientes ? dientes.sup_infante : []"
        class="diente-with magnify"
        :key="`${i.cuadrante}${i.posicion}`"
        @click="selectDiente(i, 'sup')"
      >
        <div class="diente-container">
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
          <diente-sup
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            class="svg-hover"
          ></diente-sup>
        </div>
      </div>
    </div>
    <div class="odonto-container text-center" v-if="isInfante">
      <div
        v-for="i in dientes ? dientes.inf_infante : []"
        class="diente-with magnify"
        :key="`${i.cuadrante}${i.posicion}`"
        @click="selectDiente(i, 'inf')"
      >
        <div class="diente-container">
          <diente-inf
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            class="svg-hover"
          ></diente-inf>
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
        </div>
      </div>
    </div>
    <div class="odonto-container text-center" v-if="isAdulto">
      <div
        v-for="i in dientes ? dientes.inf : []"
        class="diente-with magnify"
        :key="`${i.cuadrante}${i.posicion}`"
        @click="selectDiente(i, 'inf')"
      >
        <div class="diente-container">
          <diente-inf
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            class="svg-hover"
          ></diente-inf>
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
        </div>
      </div>
    </div>
    <ModalDiente :diente.sync="dienteSelected" ref="refDiente" />
  </div>
</template>
<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
import ModalDiente from "./ModalDiente.vue";
export default {
  props: {
    dientes: { type: Object },
    tipo: { type: String, default: "adulto" },
  },
  components: { DienteSup, DienteInf, ModalDiente },
  data: () => ({
    dienteSelected: {},
  }),
  computed: {
    isAdulto() {
      return this.tipo === "adulto" || this.tipo === "ambos";
    },
    isInfante() {
      return this.tipo === "infante" || this.tipo === "ambos";
    },
  },
  methods: {
    removeItem(index) {
      this.form.diagnosticos.splice(index, 1);
    },
    selectDiente(diente, posicion = "sup") {
      this.dienteSelected = diente;
      this.$refs.refDiente.openModal(posicion);
    },
  },
};
</script>

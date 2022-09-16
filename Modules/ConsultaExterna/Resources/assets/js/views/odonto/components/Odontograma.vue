<template>
  <div>
    <div class="odonto-container text-center" v-if="isAdulto">
      <div
        v-for="i in dientes ? dientes.sup : []"
        class="diente-with magnify"
        :key="`${i.cuadrante}${i.posicion}`"
        @click="selectDiente(i, i.condiciones, 'sup')"
      >
        <div class="diente-container">
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
          <diente-sup
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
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
        @click="selectDiente(i, i.condiciones, 'sup')"
      >
        <div class="diente-container">
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
          <diente-sup
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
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
        @click="selectDiente(i, i.condiciones, 'inf')"
      >
        <div class="diente-container">
          <diente-inf
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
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
        @click="selectDiente(i, i.condiciones, 'inf')"
      >
        <div class="diente-container">
          <diente-inf
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></diente-inf>
          <strong>{{ `${i.cuadrante}${i.posicion}` }}</strong>
        </div>
      </div>
    </div>
    <ModalDiente ref="refDiente" />
  </div>
</template>
<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
import ModalDiente from "./ModalDiente.vue";
import { mapState, mapMutations } from "vuex";
export default {
  props: {
    tipo: { type: String, default: "adulto" },
  },
  components: { DienteSup, DienteInf, ModalDiente },
  data: () => ({}),
  computed: {
    ...mapState({
      dientes: (state) => state.odontoMod.odontograma,
    }),
    isAdulto() {
      return this.tipo === "adulto" || this.tipo === "ambos";
    },
    isInfante() {
      return this.tipo === "infante" || this.tipo === "ambos";
    },
  },
  methods: {
    ...mapMutations({
      setCuadrante: "odontoMod/SET_CUADRANTE",
    }),
    selectDiente(diente, condiciones, posicion = "sup") {
      this.$refs.refDiente.openModal({ posicion: posicion, diente: diente, condiciones: condiciones });
    },
  },
};
</script>

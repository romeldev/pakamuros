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
          <strong class="info-text-xs" :class="[i.getClassText]">{{
            i.getCondText
          }}</strong>
          <strong class="info-text-xs">{{
            `${i.cuadrante}${i.posicion}`
          }}</strong>
          <Diente
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></Diente>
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
          <strong class="info-text-xs" :class="[i.getClassText]">{{
            i.getCondText
          }}</strong>
          <strong class="info-text-xs">{{
            `${i.cuadrante}${i.posicion}`
          }}</strong>
          <Diente
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></Diente>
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
          <Diente
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
            transform="scale(1 -1)"
          ></Diente>
          <strong class="info-text-xs">{{
            `${i.cuadrante}${i.posicion}`
          }}</strong>
          <strong class="info-text-xs" :class="[i.getClassText]">{{
            i.getCondText
          }}</strong>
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
          <Diente
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
            transform="scale(1 -1)"
          ></Diente>
          <strong class="info-text-xs">{{
            `${i.cuadrante}${i.posicion}`
          }}</strong>
          <strong class="info-text-xs" :class="[i.getClassText]">{{
            i.getCondText
          }}</strong>
        </div>
      </div>
    </div>
    <ModalDiente ref="refDiente" />
  </div>
</template>
<script>
import Diente from "./catalogo/Diente.vue";
import ModalDiente from "./ModalDiente.vue";
import { mapState } from "vuex";
export default {
  props: {
    tipo: { type: String, default: "adulto" },
  },
  components: { Diente, ModalDiente },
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
    selectDiente(diente, condiciones, posicion = "sup") {
      this.$refs.refDiente.openModal({
        posicion: posicion,
        diente: diente,
        condiciones: condiciones,
      });
    },
  },
};
</script>

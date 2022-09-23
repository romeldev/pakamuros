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
          <component
            :is="i.getComponentName"
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></component>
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
          <component
            :is="i.getComponentName"
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></component>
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
          <component
            :is="i.getComponentName"
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></component>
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
          <component
            :is="i.getComponentName"
            :id="`${i.cuadrante}${i.posicion}`"
            :raiz="i.tipo_raiz"
            :oclusal="i.tipo_oclusal"
            :condiciones="i.condiciones"
            class="svg-hover"
          ></component>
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
import DienteSupDer from "./catalogo/dientes/DienteSupDer.vue";
import DienteSupIzq from "./catalogo/dientes/DienteSupIzq.vue";
import DienteInfDer from "./catalogo/dientes/DienteInfDer.vue";
import DienteInfIzq from "./catalogo/dientes/DienteInfIzq.vue";
import ModalDiente from "./ModalDiente.vue";
import { mapState, mapMutations } from "vuex";
export default {
  props: {
    tipo: { type: String, default: "ambos" },
  },
  components: {
    ModalDiente,
    DienteSupDer,
    DienteSupIzq,
    DienteInfDer,
    DienteInfIzq,
  },
  data: () => ({
    metaService: "getMetaCRUDOdonto",
    form: new Form({}),
  }),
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
  created() {
    this.getMeta();
  },
  methods: {
    ...mapMutations({
      setOdontograma: "odontoMod/SET_ODONTOGRAMA",
    }),
    selectDiente(diente, condiciones, posicion = "sup") {
      this.$refs.refDiente.openModal({
        posicion: posicion,
        diente: diente,
        condiciones: condiciones,
      });
    },
    async getMeta() {
      if (!this.metaService) return;
      try {
        const params = { service: this.metaService };
        const { data } = await this.form.get(`/ce/common`, {
          params,
        });
        this.setOdontograma(data.odontograma);
      } catch (error) {
        this.$toast(params.service, "danger");
      }
    },
  },
};
</script>

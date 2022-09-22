<template>
  <svg viewBox="0 0 53 140">
    <!--START RAIZ-->
    <raiz-uno
      v-if="'raiz_tipo_1' == raiz.clave"
      transform="scale(1 -1) translate(0 -130)"
    ></raiz-uno>
    <raiz-dos
      v-else-if="'raiz_tipo_2' == raiz.clave"
      transform="scale(1 -1) translate(0 -130)"
    ></raiz-dos>
    <!--END RAIZ-->
    <polygon
      points="10,40 50,40 40,50 20,50"
      @click="$emit('seccionClick', 'cara_sup')"
      class="svg-diente"
      :class="[needle(condiciones.get('cara_sup')).getClasses]"
    />
    <polygon
      points="50,40 50,80 40,70 40,50"
      @click="$emit('seccionClick', 'cara_der')"
      class="svg-diente"
      :class="[needle(condiciones.get('cara_der')).getClasses]"
    />
    <polygon
      points="50,80 10,80 20,70 40,70"
      @click="$emit('seccionClick', 'cara_inf')"
      class="svg-diente"
      :class="[needle(condiciones.get('cara_inf')).getClasses]"
    />
    <polygon
      points="10,80 20,70 20,50 10,40"
      @click="$emit('seccionClick', 'cara_izq')"
      class="svg-diente"
      :class="[needle(condiciones.get('cara_izq')).getClasses]"
    />
    <!-- Start Oclusales -->
    <oclu-tipo-uno-a
      v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-uno-a>
    <oclu-tipo-uno-b
      v-if="oclusal.clave == 'oclusal_tipo_1v1p'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-uno-b>
    <oclu-tipo-cuatro
      v-else-if="oclusal.clave == 'oclusal_tipo_4'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-cuatro>
    <oclu-tipo-cinco-a
      v-else-if="oclusal.clave == 'oclusal_tipo_5_2v3p'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-cinco-a>
    <oclu-tipo-cinco-b
      v-else-if="oclusal.clave == 'oclusal_tipo_5_1d_2v2P'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-cinco-b>
    <oclu-tipo-cinco-c
      v-else-if="oclusal.clave == 'oclusal_tipo_5_2v2P_1m'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
      transform=" translate(0 -20)"
    ></oclu-tipo-cinco-c>
    <!-- CONDICIONES -->
    <Corona
      transform=" translate(0 -20)"
      v-if="condiciones.has('corona')"
      :class="[needle(condiciones.get('corona')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></Corona>
    <Diastema
      transform=" translate(0 -20)"
      v-if="condiciones.has('diastema')"
      :class="[needle(condiciones.get('diastema')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></Diastema>
  </svg>
</template>

<script>
import RaizUno from "./raices/RaizUno";
import RaizDos from "./raices/RaizDos.vue";
import OcluTipoUnoA from "./oclusales/TipoUnodUnom.vue";
import OcluTipoUnoB from "./oclusales/TipoUnovUnop.vue";
import OcluTipoCuatro from "./oclusales/TipoCuatro.vue";
import OcluTipoCincoA from "./oclusales/TipoCincoA.vue";
import OcluTipoCincoB from "./oclusales/TipoCincoB.vue";
import OcluTipoCincoC from "./oclusales/TipoCincoC.vue";
import Corona from './condiciones/corona.vue';
import Diastema from './condiciones/diastema.vue';
export default {
  name: "Diente",
  props: {
    raiz: { type: Object },
    oclusal: { type: Object },
    condiciones: { type: Map, default: () => new Map() },
  },
  components: {
    RaizUno,
    RaizDos,
    OcluTipoUnoA,
    OcluTipoUnoB,
    OcluTipoCuatro,
    OcluTipoCincoA,
    OcluTipoCincoB,
    OcluTipoCincoC,
    Corona,
    Diastema,
  },
};
</script>

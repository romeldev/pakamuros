<template>
  <svg height="100" width="50">
    <!--START RAIZ-->
    <raiz-uno v-if="'raiz_tipo_1' == raiz.clave" transform="scale(1 -1) translate(0 -110)"></raiz-uno>
    <raiz-dos v-else-if="'raiz_tipo_2' == raiz.clave" transform="scale(1 -1) translate(0 -110)"></raiz-dos>
    <!--END RAIZ-->
    <polygon
      points="10,10 50,10 40,20 20,20"
      estado="0"
      value="1"
      class="diente"
    />
    <polygon
      points="50,10 50,50 40,40 40,20"
      estado="0"
      value="2"
      class="diente"
    />
    <polygon
      points="50,50 10,50 20,40 40,40"
      estado="0"
      value="3"
      class="diente"
    />
    <polygon
      points="10,50 20,40 20,20 10,10"
      estado="0"
      value="4"
      class="diente"
    />
    <!-- Start Oclusales -->
    <oclu-tipo-uno-a v-if="oclusal.clave == 'oclusal_tipo_1d1m'" transform=" translate(0 -50)"></oclu-tipo-uno-a>
    <oclu-tipo-uno-b v-if="oclusal.clave == 'oclusal_tipo_1v1p'" transform=" translate(0 -50)"></oclu-tipo-uno-b>
    <!-- End Oclusales -->
  </svg>
</template>

<script>
import RaizUno from "./raices/RaizUno";
import RaizDos from './raices/RaizDos.vue';
import OcluTipoUnoA from "./oclusales/TipoUnodUnom.vue"
import OcluTipoUnoB from "./oclusales/TipoUnovUnop.vue"
export default {
  name: "Diente",
  props: {
    raiz: { type: Object },
    oclusal: { type: Object },
  },
  components: { RaizUno, RaizDos, OcluTipoUnoA, OcluTipoUnoB},
};
</script>

<style>
</style>

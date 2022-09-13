<template>
  <svg height="100" width="50">
    <!--START RAIZ-->
    <raiz-tres v-if="'raiz_tipo_3' == raiz.clave"></raiz-tres>
    <raiz-uno v-else-if="'raiz_tipo_1' == raiz.clave"></raiz-uno>
    <raiz-dos-a v-else-if="'raiz_tipo_2_a' == raiz.clave"></raiz-dos-a>
    <raiz-dos-b v-else-if="'raiz_tipo_2_b' == raiz.clave"></raiz-dos-b>
    <!--END RAIZ-->
    <polygon
      points="10,60 50,60 40,70 20,70"
      estado="0"
      value="1"
      class="diente"
    />
    <polygon
      points="50,60 50,100 40,90 40,70"
      estado="0"
      value="2"
      class="diente"
    />
    <polygon
      points="50,100 10,100 20,90 40,90"
      estado="0"
      value="3"
      class="diente"
    />
    <polygon
      points="10,100 20,90 20,70 10,60"
      estado="0"
      value="4"
      class="diente"
    />
    <!-- Start Oclusales -->
    <oclu-tipo-uno-a
      v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
    ></oclu-tipo-uno-a>
    <oclu-tipo-uno-b
      v-else-if="oclusal.clave == 'oclusal_tipo_1v1p'"
    ></oclu-tipo-uno-b>
    <oclu-tipo-tres
      v-else-if="oclusal.clave == 'oclusal_tipo_2v1p'"
    ></oclu-tipo-tres>
    <oclu-tipo-cuatro
      v-else-if="oclusal.clave == 'oclusal_tipo_4'"
    ></oclu-tipo-cuatro>
    <!-- End Oclusales -->
  </svg>
</template>

<script>
import RaizUno from "./raices/RaizUno";
import RaizDosA from "./raices/RaizDosA";
import RaizDosB from "./raices/RaizDosB";
import RaizTres from "./raices/RaizTres";
import OcluTipoUnoA from "./oclusales/TipoUnodUnom.vue";
import OcluTipoUnoB from "./oclusales/TipoUnovUnop.vue";
import OcluTipoTres from "./oclusales/TipoTres.vue";
import OcluTipoCuatro from "./oclusales/TipoCuatro.vue";
export default {
  name: "Diente",
  props: {
    raiz: { type: Object },
    oclusal: { type: Object },
  },
  components: {
    RaizUno,
    RaizTres,
    RaizDosA,
    RaizDosB,
    OcluTipoUnoA,
    OcluTipoUnoB,
    OcluTipoTres,
    OcluTipoCuatro,
  },
};
</script>

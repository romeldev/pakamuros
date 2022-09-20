<template>
  <svg viewBox="0 0 50 140">
    <!--START RAIZ-->
    <raiz-tres v-if="'raiz_tipo_3' == raiz.clave"></raiz-tres>
    <raiz-uno v-else-if="'raiz_tipo_1' == raiz.clave"></raiz-uno>
    <raiz-dos-a v-else-if="'raiz_tipo_2_a' == raiz.clave"></raiz-dos-a>
    <raiz-dos-b v-else-if="'raiz_tipo_2_b' == raiz.clave"></raiz-dos-b>
    <!--END RAIZ-->
    <polygon
      points="10,60 20,70 40,70 50,60"
      @click="$emit('seccionClick', 'cara_sup')"
      class="svg-diente"
      :class="[needle(condiciones.cara_sup).getClasses]"
    />
    <polygon
      points="50,60 50,100 40,90 40,70"
      @click="$emit('seccionClick', 'cara_der')"
      class="svg-diente"
      :class="[needle(condiciones.cara_der).getClasses]"
    />
    <polygon
      points="50,100 10,100 20,90 40,90"
      @click="$emit('seccionClick', 'cara_inf')"
      class="svg-diente"
      :class="[needle(condiciones.cara_inf).getClasses]"
    />
    <polygon
      points="10,60 10,100 20,90 20,70"
      @click="$emit('seccionClick', 'cara_izq')"
      class="svg-diente"
      :class="[needle(condiciones.cara_izq).getClasses]"
    />
    <!-- Start Oclusales -->
    <oclu-tipo-uno-a
      @seccionClick="$emit('seccionClick', $event)"
      v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
      :condiciones="condiciones"
    ></oclu-tipo-uno-a>
    <oclu-tipo-uno-b
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_1v1p'"
      :condiciones="condiciones"
    ></oclu-tipo-uno-b>
    <oclu-tipo-tres
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_2v1p'"
      :condiciones="condiciones"
    ></oclu-tipo-tres>
    <oclu-tipo-cuatro
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_4'"
      :condiciones="condiciones"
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
    condiciones: { type: Object, default: () => new Object() },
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
  methods: {
    getClass(condiciones) {
      return condiciones.map((condicion) => {
        return condicion.clave;
      });
    },
  },
};
</script>

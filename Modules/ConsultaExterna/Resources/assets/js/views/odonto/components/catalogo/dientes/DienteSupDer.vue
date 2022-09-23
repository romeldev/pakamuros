<template>
  <svg viewBox="0 0 53 140">
    <!--START RAIZ-->
    <RaizUno v-if="'raiz_tipo_1' == raiz.clave"></RaizUno>
    <RaizDos v-else-if="'raiz_tipo_2' == raiz.clave"></RaizDos>
    <RaizTres v-else-if="'raiz_tipo_3' == raiz.clave"></RaizTres>
    <RaizDosA v-else-if="'raiz_tipo_2_a' == raiz.clave"></RaizDosA>
    <RaizDosB v-else-if="'raiz_tipo_2_b' == raiz.clave"></RaizDosB>
    <!--END RAIZ-->
    <g @click="$emit('seccionClick', 'cara_ves')">
      <polygon
        points="10,60 20,70 40,70 50,60"
        value="cara_ves"
        class="svg-diente"
        :class="[needle(condiciones.get('cara_ves')).getClasses]"
      />
      <text x="28" y="67" class="svg-text-sm">V</text>
    </g>
    <g @click="$emit('seccionClick', 'cara_med')">
      <polygon
        points="50,60 50,100 40,90 40,70"
        value="cara_med"
        class="svg-diente"
        :class="[needle(condiciones.get('cara_med')).getClasses]"
      />
      <text x="43" y="80" class="svg-text-sm">M</text>
    </g>
    <g @click="$emit('seccionClick', 'cara_int')">
      <polygon
        points="50,100 10,100 20,90 40,90"
        value="cara_int"
        class="svg-diente"
        :class="[needle(condiciones.get('cara_int')).getClasses]"
      />
      <text x="29" y="97" class="svg-text-sm">P</text>
    </g>
    <g @click="$emit('seccionClick', 'cara_dis')">
      <polygon
        points="10,60 10,100 20,90 20,70"
        value="cara_dis"
        class="svg-diente"
        :class="[needle(condiciones.get('cara_dis')).getClasses]"
      />
      <text x="13" y="80" class="svg-text-sm">D</text>
    </g>
    <!-- Start Oclusales-->
    <OcluTipoUnoA
      @seccionClick="$emit('seccionClick', $event)"
      v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
      :condiciones="condiciones"
    ></OcluTipoUnoA>
    <OcluTipoUnoB
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_1v1p'"
      :condiciones="condiciones"
    ></OcluTipoUnoB>
    <OcluTipoTres
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_2v1p'"
      :condiciones="condiciones"
    ></OcluTipoTres>
    <OcluTipoCuatro
      @seccionClick="$emit('seccionClick', $event)"
      v-else-if="oclusal.clave == 'oclusal_tipo_4'"
      :condiciones="condiciones"
    ></OcluTipoCuatro>
    <OcluTipoCincoA
      v-else-if="oclusal.clave == 'oclusal_tipo_5_2v3p'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
    ></OcluTipoCincoA>
    <OcluTipoCincoB
      v-else-if="oclusal.clave == 'oclusal_tipo_5_1d_2v2P'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
    ></OcluTipoCincoB>
    <OcluTipoCincoC
      v-else-if="oclusal.clave == 'oclusal_tipo_5_2v2P_1m'"
      :condiciones="condiciones"
      @seccionClick="$emit('seccionClick', $event)"
    ></OcluTipoCincoC>
    <!-- CONDICIONES -->
    <Corona
      v-if="condiciones.has('corona')"
      :class="[needle(condiciones.get('corona')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></Corona>
    <Diastema
      v-if="condiciones.has('diastema')"
      :class="[needle(condiciones.get('diastema')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></Diastema>
    <Fusion
      v-if="condiciones.has('fusion')"
      :class="[needle(condiciones.get('fusion')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></Fusion>
    <PiezaAusente
      v-if="condiciones.has('pieza_dentaria_ausente')"
      :class="[needle(condiciones.get('pieza_dentaria_ausente')).getClasses]"
      @seccionClick="$emit('seccionClick', $event)"
    ></PiezaAusente>
  </svg>
</template>

<script>
import RaizUno from "../raices/RaizUno";
import RaizDos from "../raices/RaizDos.vue";
import RaizDosA from "../raices/RaizDosA";
import RaizDosB from "../raices/RaizDosB";
import RaizTres from "../raices/RaizTres";
import OcluTipoUnoA from "../oclusales/TipoUnodUnom.vue";
import OcluTipoUnoB from "../oclusales/TipoUnovUnop.vue";
import OcluTipoTres from "../oclusales/TipoTres.vue";
import OcluTipoCuatro from "../oclusales/TipoCuatro.vue";
import OcluTipoCincoA from "../oclusales/TipoCincoA.vue";
import OcluTipoCincoB from "../oclusales/TipoCincoB.vue";
import OcluTipoCincoC from "../oclusales/TipoCincoC.vue";
import Corona from "../condiciones/corona.vue";
import Diastema from "../condiciones/diastema.vue";
import Fusion from "../condiciones/fusion.vue";
import PiezaAusente from "../condiciones/piezaAusente.vue";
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
    RaizDosA,
    RaizDosB,
    RaizTres,
    OcluTipoUnoA,
    OcluTipoUnoB,
    OcluTipoTres,
    OcluTipoCuatro,
    OcluTipoCincoA,
    OcluTipoCincoB,
    OcluTipoCincoC,
    Corona,
    Diastema,
    Fusion,
    PiezaAusente,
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

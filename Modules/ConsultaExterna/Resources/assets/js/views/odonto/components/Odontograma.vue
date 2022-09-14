<template>
  <div>
    <table v-if="isAdulto">
      <tr>
        <td
          v-for="i in dientes ? dientes.sup : []"
          :key="`${i.cuadrante}${i.posicion}`"
          class="text-center magnify"
        >
          <tr>
            <td>
              <v-text-field
                :label="`${i.cuadrante}${i.posicion}`"
                dense
                hide-details
                outlined
              ></v-text-field>
            </td>
          </tr>
          <tr>
            <td>
              <diente-sup
                :key="`${i.cuadrante}${i.posicion}`"
                :id="`${i.cuadrante}${i.posicion}`"
                :raiz="i.tipo_raiz"
                :oclusal="i.tipo_oclusal"
              ></diente-sup>
            </td>
          </tr>
        </td>
      </tr>
    </table>
    <table v-if="isInfante">
      <tr>
        <td
          v-for="i in dientes ? dientes.sup_infante : []"
          :key="`${i.cuadrante}${i.posicion}`"
          class="text-center magnify"
        >
          <tr>
            <td>
              <v-text-field
                :label="`${i.cuadrante}${i.posicion}`"
                dense
                hide-details
                outlined
              ></v-text-field>
            </td>
          </tr>
          <tr>
            <td>
              <diente-sup
                :key="`${i.cuadrante}${i.posicion}`"
                :id="`${i.cuadrante}${i.posicion}`"
                :raiz="i.tipo_raiz"
                :oclusal="i.tipo_oclusal"
              ></diente-sup>
            </td>
          </tr>
        </td>
      </tr>
    </table>
    <table v-if="isInfante">
      <tr>
        <td
          v-for="i in dientes ? dientes.inf_infante : []"
          :key="`${i.cuadrante}${i.posicion}`"
          class="text-center magnify"
        >
          <tr>
            <td>
              <diente-inf
                :key="`${i.cuadrante}${i.posicion}`"
                :id="`${i.cuadrante}${i.posicion}`"
                :raiz="i.tipo_raiz"
                :oclusal="i.tipo_oclusal"
              ></diente-inf>
            </td>
          </tr>
          <tr>
            <td>
              <v-text-field
                :label="`${i.cuadrante}${i.posicion}`"
                dense
                hide-details
                outlined
              ></v-text-field>
            </td>
          </tr>
        </td>
      </tr>
    </table>
    <table v-if="isAdulto">
      <tr>
        <td
          v-for="i in dientes ? dientes.inf : []"
          :key="`${i.cuadrante}${i.posicion}`"
          class="text-center magnify"
        >
          <tr>
            <td>
              <diente-inf
                :key="`${i.cuadrante}${i.posicion}`"
                :id="`${i.cuadrante}${i.posicion}`"
                :raiz="i.tipo_raiz"
                :oclusal="i.tipo_oclusal"
              ></diente-inf>
            </td>
          </tr>
          <tr>
            <td>
              <v-text-field
                :label="`${i.cuadrante}${i.posicion}`"
                dense
                hide-details
                outlined
              ></v-text-field>
            </td>
          </tr>
        </td>
      </tr>
    </table>
  </div>
</template>
<script>
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
export default {
  props: {
    dientes: { type: Object },
    tipo: { type: String, default: "adulto" },
  },
  components: { DienteSup, DienteInf },
  data: () => ({}),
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
  },
};
</script>

<style scoped>
/deep/ .desabilitado {
  fill: black;
  stroke: black;
  stroke-width: 1px;
  opacity: 0.3;
}
/deep/ .marcadoAzul {
  fill: none;
  stroke: blue;
  stroke-width: 7px;
}
/deep/ .marcadoVerde {
  fill: green;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoMorado {
  fill: #cc66cc;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoMarron {
  fill: #cc6600;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoAmarillo {
  fill: yellow;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoRojo {
  fill: red;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoNaranja {
  fill: orange;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .marcadoTomate {
  fill: tomato;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .diente {
  fill: white;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .raiz {
  fill: white;
  stroke: black;
  stroke-width: 1px;
}
/deep/ .raiz_dotted {
  fill: white;
  stroke: black;
  stroke-width: 1px;
  stroke-dasharray: 5, 5;
}
/deep/ .ausente {
  fill: none;
  opacity: 0;
}
/deep/ .corona {
  fill: none;
  opacity: 0;
}
/deep/ .endodoncia {
  fill: none;
  opacity: 0;
}
/deep/ .implante {
  fill: none;
  opacity: 0;
}
/deep/ polygon:hover {
  fill: red;
}

.magnify:hover {
    transform: scale(2);
    transition: 0.5s;
}

.cuadrnate-container {
  flex-flow: column wrap;
}
</style>

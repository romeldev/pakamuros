<template>
  <div class="row">
    <div class="col-md-6">
      <v-select
        v-bind:value="expCariesId"
        @input="$emit('update:expCariesId', $event)"
        :items="meta['nivel_exp_caries']"
        label="Experiencia de caries"
        hide-details="auto"
        :error="errors.has(`riesgo_caries_${tipo}.exp_caries_id`)"
        :error-messages="errors.get(`riesgo_caries_${tipo}.exp_caries_id`)"
        dense
        clearable
        outlined
      ></v-select>
    </div>
    <div class="col-md-6">
      <v-select
        v-bind:value="consAzucarId"
        v-on:input="$emit('update:consAzucarId', $event)"
        :items="meta['nivel_cons_azucar']"
        label="Consumo de Azúcares"
        hide-details="auto"
        :error="errors.has(`riesgo_caries_${tipo}.cons_azucar_id`)"
        :error-messages="errors.get(`riesgo_caries_${tipo}.cons_azucar_id`)"
        dense
        clearable
        outlined
      ></v-select>
    </div>
    <div class="col-md-6">
      <v-select
        v-bind:value="estadoHigieneId"
        v-on:input="$emit('update:estadoHigieneId', $event)"
        :items="meta['nivel_estado_hig']"
        label="Estado de Higiene(IHO-s)"
        hide-details="auto"
        :error="errors.has(`riesgo_caries_${tipo}.estado_higiene_id`)"
        :error-messages="errors.get(`riesgo_caries_${tipo}.estado_higiene_id`)"
        dense
        clearable
        outlined
      ></v-select>
    </div>
    <div class="col-md-6">
      <v-select
        v-bind:value="nivelRiesgoId"
        v-on:input="$emit('update:nivelRiesgoId', $event)"
        :items="meta['nivel_riesgo_caries']"
        label="Riesgo de Caries"
        hide-details="auto"
        :error="errors.has(`riesgo_caries_${tipo}.nivel_riesgo_id`)"
        :error-messages="errors.get(`riesgo_caries_${tipo}.nivel_riesgo_id`)"
        dense
        clearable
        outlined
      ></v-select>
    </div>
    <div class="col-12">
      <table width="100%">
        <tbody>
          <tr>
            <td rowspan="7" width="30%">
              <div class="svg-view">
                <svg viewBox="0 0 260 160">
                  <g id="svgdienteone">
                    <path
                      d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z"
                      class="svg-fill-white"
                    />
                  </g>
                  <text x="35" y="155" class="svg-text-heavy">0</text>
                  <g id="svgdientetwo">
                    <path
                      transform="translate(63 0)"
                      class="svg-fill-gray"
                      d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z"
                    />
                    <path
                      class="svg-fill-white"
                      stroke-dasharray="2, 5"
                      transform="translate(63 0)"
                      d="M20,130 L65,130 Q70,130 70,125 C70,30 10,30 10,120 Q10,130 15,130 Z"
                    />
                  </g>
                  <text
                    x="35"
                    y="155"
                    class="svg-text-heavy"
                    transform="translate(63 0)"
                  >
                    1
                  </text>
                  <g id="svgdientethre">
                    <path
                      transform="translate(126 0)"
                      class="svg-diastema"
                      style="stroke-width: 2px; stroke-dasharray: 5, 5"
                      d="M60,40 C60,20 20,20 20,40"
                    ></path>
                    <path
                      transform="translate(126 0)"
                      class="svg-fill-gray"
                      d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z"
                    />
                    <path
                      stroke-dasharray="2, 5"
                      transform="translate(126 0)"
                      d="M20,130 L65,130 Q70,130 70,125 C70,30 10,30 10,120 Q10,130 15,130 Z"
                      class="svg-fill-gray"
                    />
                    <path
                      stroke-dasharray="2, 5"
                      transform="translate(126 0)"
                      d="M20,130 L65,130 Q70,130 70,125 C70,80 10,80 10,120 Q10,130 15,130 Z"
                      class="svg-fill-white"
                    />
                  </g>
                  <text
                    x="35"
                    y="155"
                    class="svg-text-heavy"
                    transform="translate(126 0)"
                  >
                    2
                  </text>
                  <g>
                    <use
                      xlink:href="#svgdientethre"
                      transform="translate(63 0)"
                    />
                    <path
                      transform="translate(189 0)"
                      class="svg-diastema"
                      d="M60,40 C60,20 20,20 20,40"
                    ></path>
                    <path
                      class="svg-fill-gray"
                      stroke-dasharray="2, 5"
                      transform="translate(189 0)"
                      d="M20,130 L65,130 Q70,130 70,125 C70,80 10,80 10,120 Q10,130 15,130 Z"
                    />
                  </g>
                  <text
                    x="35"
                    y="155"
                    class="svg-text-heavy"
                    transform="translate(189 0)"
                  >
                    3
                  </text>
                </svg>
              </div>
            </td>
            <td rowspan="2" class="border-box text-center">PLACA BLANCA *</td>
            <td colspan="2" class="border-box text-center">PIEZAS</td>
            <td rowspan="2" class="border-box text-center">
              PLACA CALCIFICADA **
            </td>
          </tr>
          <tr>
            <td>D</td>
            <td>P</td>
          </tr>
          <tr>
            <template v-for="(group, keyG) in indiceHigOralSimpl.divide()">
              <td :key="keyG" colspan="2">
                <table>
                  <template v-for="(item, key) in group">
                    <tr :key="key">
                      <template v-if="item.tipo_pieza == 'D'">
                        <td>
                          <v-text-field
                            dense
                            flat
                            v-model="item.resultado"
                            hide-details="auto"
                            :error="
                              errors.has(
                                `riesgo_caries_${tipo}.indice_hig_oral.${key}.resultado`
                              )
                            "
                            :error-messages="
                              errors.get(
                                `riesgo_caries_${tipo}.indice_hig_oral.${key}.resultado`
                              )
                            "
                            type="text"
                            pattern="[0-3]*"
                          />
                        </td>
                        <td class="no-index">{{ item.pieza }}</td>
                      </template>
                      <template v-if="item.tipo_pieza == 'P'">
                        <td class="no-index">{{ item.pieza }}</td>
                        <td>
                          <v-text-field
                            dense
                            flat
                            v-model="item.resultado"
                            hide-details="auto"
                            :error="
                              errors.has(
                                `riesgo_caries_${tipo}.indice_hig_oral.${
                                  key + 6
                                }.resultado`
                              )
                            "
                            :error-messages="
                              errors.get(
                                `riesgo_caries_${tipo}.indice_hig_oral.${
                                  key + 6
                                }.resultado`
                              )
                            "
                            type="text"
                            pattern="[0-3]*"
                          />
                        </td>
                      </template>
                    </tr>
                  </template>
                </table>
              </td>
            </template>
          </tr>
        </tbody>
      </table>
      <table width="100%">
        <tr>
          <td width="30%" colspan="2">INDICE DE PB Y PC</td>
          <td>
            <v-text-field
              dense
              flat
              v-bind:value="indicepb"
              v-on:input="$emit('update:indicepb', $event)"
              hide-details="auto"
              :error="errors.has(`riesgo_caries_${tipo}.indice_pb`)"
              :error-messages="errors.get(`riesgo_caries_${tipo}.indice_pb`)"
              type="text"
              pattern="[0-3]*"
              class="mr-4"
            />
          </td>
          <td colspan="2"></td>
          <td>
            <v-text-field
              class="ml-4"
              dense
              flat
              v-bind:value="indicepc"
              v-on:input="$emit('update:indicepc', $event)"
              hide-details="auto"
              :error="errors.has(`riesgo_caries_${tipo}.indice_pc`)"
              :error-messages="errors.get(`riesgo_caries_${tipo}.indice_pc`)"
              type="text"
              pattern="[0-3]*"
            />
          </td>
        </tr>
        <tr>
          <td width="15%">IHO-s</td>
          <td>
            <v-text-field
              dense
              flat
              v-bind:value="ihos"
              v-on:input="$emit('update:ihos', $event)"
              hide-details="auto"
              :error="errors.has(`riesgo_caries_${tipo}.iho_s`)"
              :error-messages="errors.get(`riesgo_caries_${tipo}.iho_s`)"
              type="text"
              pattern="[0-3]*"
            />
          </td>
          <td colspan="2">*Aplica a grupo de niño</td>
          <td colspan="2">**A partir de adolescente</td>
        </tr>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    errors: {},
    evaluacionId: { type: Number },
    consAzucarId: { type: Number },
    estadoHigieneId: { type: Number },
    expCariesId: { type: Number },
    nivelRiesgoId: { type: Number },
    indicepb: { type: Number / String },
    indicepc: { type: Number / String },
    ihos: { type: Number / String },
    indiceHigOral: { type: Array },
    tipo: { type: String, default: "ini" },
  },
  data: () => ({
    sync: false,
    meta: [],
  }),
  computed: {
    indiceHigOralSimpl: {
      get() {
        if (!this.meta["indice_hig_oral_ini"]) return [];
        if (this.indiceHigOral.length == 0) {
          if (this.tipo == "ini") {
            this.$emit(
              "update:indiceHigOral",
              this.meta["indice_hig_oral_ini"]
            );
          } else {
            this.$emit(
              "update:indiceHigOral",
              this.meta["indice_hig_oral_fin"]
            );
          }
        }
        return this.indiceHigOral;
      },
      set(value) {
        this.$emit("input", value);
      },
    },
  },
  created() {
    this.getMeta();
  },
  methods: {
    demo(value) {
      console.log(value);
    },
    async getMeta() {
      if (this.meta.length != 0) return;
      const params = { service: "getMetaCRUDRiesgoCaries" };
      try {
        const { data } = await axios.get(`/ce/common`, {
          params,
        });
        this.meta = data;
      } catch (error) {
        Toastr.error(params.service);
      }
    },
  },
};
</script>
<style scoped>
.no-index {
  z-index: -1000;
}

input:invalid {
  --colorA: #f24983;
  border: 1px solid red;
  animation: 0.3s linear 0s normal none infinite running shake;
  filter: drop-shadow(0 0 2px var(--colorA)) drop-shadow(0 0 5px var(--colorA))
    drop-shadow(0 0 10px var(--colorA));
}

@keyframes shake {
  25% {
    transform: translateX(4px);
  }

  50% {
    transform: translateX(-4px);
  }

  75% {
    transform: translateX(4px);
  }
}

.svg-view {
  width: 14rem !important;
}

svg * {
  stroke: black;
}
</style>

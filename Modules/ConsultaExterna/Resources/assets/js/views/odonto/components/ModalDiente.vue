<template>
  <div class="text-center">
    <v-dialog v-model="show" width="50rem">
      <v-card>
        <v-card-title class="headline">
          ESTADO DEL DIENTE
          <strong>{{ `(${form.cuadrante}${form.posicion})` }}</strong>
        </v-card-title>
        <v-card-text>
          <div class="row">
            <div class="col-md-6 col-lg-6">
              <div class="row">
                <div class="col-12">
                  <v-autocomplete
                    v-model="condicion"
                    :items="condicionesRaw"
                    label="Condicion"
                    hide-details
                    dense
                    outlined
                  ></v-autocomplete>
                </div>
                <div class="col-12" v-if="tieneEstado">
                  <div class="form-check">
                    <input
                      id="flexCheckChecked"
                      class="form-check-input"
                      type="checkbox"
                      checked
                      v-model="estado"
                    />
                    <label class="form-check-label" for="flexCheckChecked">
                      <strong for="flexCheckChecked">
                        {{ estado ? "BUEN ESTADO" : "MAL ESTADO" }}
                      </strong>
                    </label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="diente-container">
                    <div class="diente-with">
                      <strong class="info-text-lg">{{ getCondText }}</strong>
                      <component
                        :is="getComponentName"
                        :id="`${form.cuadrante}${form.posicion}`"
                        :raiz="form.tipo_raiz"
                        :oclusal="form.tipo_oclusal"
                        :condiciones="condiciones"
                        @seccionClick="seccionSelected"
                        class="svg-hover svg-odonto-container"
                      ></component>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6">
              <CSlimDataTable
                :respHeaders.sync="RespHeaders"
                :items="getCondArray"
                :perPage="10"
              ></CSlimDataTable>
            </div>
          </div>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="error" text @click="closeForm()">Cerrar</v-btn>
          <v-btn color="primary" text @click="saveForm()">Guardar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import { mapMutations, mapActions, mapState } from "vuex";
import DienteSupDer from "./catalogo/dientes/DienteSupDer.vue";
import DienteSupIzq from "./catalogo/dientes/DienteSupIzq.vue";
import DienteInfDer from "./catalogo/dientes/DienteInfDer.vue";
import DienteInfIzq from "./catalogo/dientes/DienteInfIzq.vue";
export default {
  components: {
    DienteSupDer,
    DienteSupIzq,
    DienteInfDer,
    DienteInfIzq,
  },
  data: () => ({
    meta: [],
    posicion: "sup",
    estado: true,
    condicion: 28,
    show: false,
    condiciones: new Map(),
    form: new Form({
      id: null,
      cuadrante: null,
      posicion: null,
      cuadrante_text: "",
      getCondText: null,
      tipo_raiz: new Object(),
      tipo_oclusal: new Object(),
      condiciones: new Object(),
    }),
    RespHeaders: [
      { text: "Sección", value: "seccion_clave" },
      { text: "Condición", value: "text" },
    ],
  }),
  computed: {
    ...mapState({
      condicionesRaw: (state) => state.ceStore.odonto.condiciones,
      seccionesRaw: (state) => state.ceStore.odonto.secciones,
    }),
    tieneEstado() {
      if (this.condicionesRaw) {
        let condicion = this.condicionesRaw.find(
          (item) => item.value === this.condicion
        );
        if (condicion) {
          return condicion.tiene_estado;
        }
      }
      return false;
    },
    getCondText() {
      let text = [];
      this.condiciones.forEach((cond) => {
        text.push(cond.texto);
      });
      //REMOVE DUPLICATES
      text = [...new Set(text)];
      return text.join(" ");
    },
    getComponentName() {
      let cuadrante = this.form.cuadrante_text.replace("_infante", "");
      switch (cuadrante) {
        case "sup_izq":
          return "DienteSupIzq";
        case "inf_der":
          return "DienteInfDer";
        case "inf_izq":
          return "DienteInfIzq";
        default:
          return "DienteSupDer";
      }
    },
    getCondArray() {
      let arr = [];
      this.condiciones.forEach((cond) => {
        arr.push(cond);
      });
      return arr;
    },
  },
  watch: {
    condicion(val) {
      this.estado = true;
    },
  },
  created() {
    //this.getMeta();
  },
  methods: {
    ...mapMutations({
      updateDiente: "ceStore/odonto/SET_CONDICIONES_DIENTE",
    }),
    ...mapActions({
      insertCondicion: "ceStore/odonto/INSERT_CONDICION_DIENTE",
    }),
    openModal(data) {
      this.show = true;
      this.posicion = data.posicion;
      if (data.diente) {
        let diente = Object.assign({}, data.diente);
        // let cond = Object.assign({}, diente.condiciones);
        this.form.fill(diente);
        this.condiciones = new Map(diente.condiciones);
      }
    },
    closeForm() {
      this.form.clear();
      this.form.reset();
      this.condiciones = new Map();
      this.show = false;
    },
    async seccionSelected(seccion) {
      if (!this.condicion) return;
      let metaCondicion = this.condicionesRaw.find(
        (item) => item.value === this.condicion
      );
      let metaSeccion = this.seccionesRaw.find(
        (item) => item.clave === seccion
      );
      if (metaSeccion) {
        metaCondicion.seccion_id = metaSeccion.id;
        metaCondicion.seccion_clave = metaSeccion.clave;
      }
      metaCondicion.estado = this.estado;
      //this.insertCondicion(seccion, metaCondicion);
      let alter = await this.insertCondicion({
        condiciones: this.condiciones,
        condicion: metaCondicion,
        seccion: seccion,
      });
      this.condiciones = new Map(alter);
    },
    insertCondicionOld(seccion, condicion) {
      condicion = new DienteCondicionClass(condicion);
      condicion.estado = this.estado;
      //if (condicion.tiene_estado && this.estado == null) return;
      if (condicion.no_seccion) {
        seccion = condicion.condicion_clave;
        condicion.seccion_clave = null;
      }
      let tieneSpecial = false;
      this.condiciones.forEach((value, key) => {
        if (value.especial) {
          tieneSpecial = true;
        }
      });
      if (!tieneSpecial || condicion.especial || condicion.mixed) {
        if (!this.condiciones.has(seccion)) {
          this.removeCondicionesNoEspeciales(condicion);
          this.condiciones.set(seccion, condicion);
        } else {
          if (condicion.id === this.condiciones.get(seccion).id) {
            this.removeCondicion(seccion);
          } else {
            this.removeCondicion(seccion);
            this.removeCondicionesNoEspeciales(condicion);
            this.condiciones.set(seccion, condicion);
          }
        }
        //asign new map
        this.condiciones = new Map(this.condiciones);
      }
    },
    removeCondicionesNoEspeciales(condicion) {
      if (condicion.especial) {
        this.condiciones.forEach((value, key) => {
          if (!value.especial || !value.mixed) {
            this.condiciones.delete(key);
          }
        });
      }
    },
    removeCondicion(seccion) {
      this.condiciones.delete(seccion);
      this.condiciones = new Map(this.condiciones);
    },
    async getMeta() {
      if (this.meta.length != 0) return;
      try {
        const params = { service: "getMetaDiente" };
        const { data } = await axios.get(`/ce/common`, {
          params,
        });
        this.meta = data;
      } catch (error) {
        Toastr.error(params.service);
      }
    },
    saveForm() {
      this.form.condiciones = this.condiciones;
      //this.updateDiente(this.form.data());
      this.$emit("updated", this.form.data());
      this.closeForm();
    },
  },
};
</script>


<style scoped>
.odonto-container {
  justify-content: center;
  display: flex;
}

.diente-container {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.diente-with {
  width: 10rem !important;
}
</style>


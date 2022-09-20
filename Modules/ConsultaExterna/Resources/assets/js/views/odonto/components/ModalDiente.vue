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
            <div class="col-md-4 col-lg-4">
              <div class="diente-container">
                <div class="diente-with">
                  <DienteSup
                    v-if="posicion === 'sup'"
                    :id="`${form.cuadrante}${form.posicion}`"
                    :raiz="form.tipo_raiz"
                    :oclusal="form.tipo_oclusal"
                    :condiciones="condiciones"
                    @seccionClick="seccionSelected"
                    class="svg-hover"
                  ></DienteSup>
                  <DienteInf
                    v-else
                    :id="`${form.cuadrante}${form.posicion}`"
                    :raiz="form.tipo_raiz"
                    :oclusal="form.tipo_oclusal"
                    :condiciones="condiciones"
                    @seccionClick="seccionSelected"
                    class="svg-hover"
                  ></DienteInf>
                </div>
              </div>
            </div>
            <div class="col-md-8 col-lg-8">
              <div class="row">
                <div class="col-12">
                  <v-autocomplete
                    v-model="condicion"
                    :items="meta.condiciones"
                    label="Condicion"
                    hide-details
                    dense
                    outlined
                  ></v-autocomplete>
                </div>
                <div class="col-12" v-if="tieneEstado">
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      checked
                      v-model="estado"
                    />
                    <label class="form-check-label" for="flexCheckChecked">
                      <strong>
                        {{ estado ? "BUEN ESTADO" : "MAL ESTADO" }}
                      </strong>
                    </label>
                  </div>
                </div>
              </div>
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
import { mapMutations } from "vuex";
import DienteSup from "./catalogo/DienteSup.vue";
import DienteInf from "./catalogo/DienteInf.vue";
export default {
  components: {
    DienteSup,
    DienteInf,
  },
  data: () => ({
    meta: [],
    posicion: "sup",
    estado: true,
    condicion: 26,
    show: false,
    condiciones: new Object(),
    form: new Form({
      id: null,
      cuadrante: null,
      posicion: null,
      cuadrante_text: null,
      tipo_raiz: new Object(),
      tipo_oclusal: new Object(),
      condiciones: new Object(),
    }),
  }),
  computed: {
    tieneEstado() {
      if (this.meta["condiciones"]) {
        let condicion = this.meta["condiciones"].find(
          (item) => item.value === this.condicion
        );
        if (condicion) {
          return condicion.tiene_estado;
        }
      }
      return false;
    },
  },
  watch: {
    condicion(val) {
      this.estado = true;
    },
  },
  created() {
    this.getMeta();
  },
  methods: {
    ...mapMutations({
      updateDiente: "odontoMod/SET_CONDICIONES_DIENTE",
    }),
    openModal(data) {
      this.show = true;
      this.posicion = data.posicion;
      if (data.diente) {
        let diente = Object.assign({}, data.diente);
        let cond = Object.assign({}, diente.condiciones);
        this.form.fill(diente);
        this.condiciones = cond;
      }
    },
    closeForm() {
      this.form.clear();
      this.form.reset();
      this.condiciones = new Object();
      this.show = false;
    },
    seccionSelected(seccion) {
      if (!this.condicion) return;
      let condicion = this.meta["condiciones"].find(
        (item) => item.value === this.condicion
      );
      condicion = new DienteCondicionClass(condicion);
      condicion.estado = this.estado;
      //if (condicion.tiene_estado && this.estado == null) return;
      if (!this.condiciones[seccion]) {
        this.condiciones[seccion] = condicion;
      } else {
        if (condicion.id === this.condiciones[seccion].id) {
          this.condiciones[seccion] = null;
        } else {
          this.condiciones[seccion] = null;
          this.condiciones[seccion] = condicion;
        }
      }
      this.condiciones = Object.assign({}, this.condiciones);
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
        this.$toast(params.service, "danger");
      }
    },
    saveForm() {
      this.form.condiciones = this.condiciones;
      this.updateDiente(this.form.data());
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


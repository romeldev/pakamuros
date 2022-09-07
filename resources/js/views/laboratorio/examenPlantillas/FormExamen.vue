<template>
  <v-row justify="center">
    <v-dialog v-model="dialogState" max-width="500px">
      <v-card>
        <v-card-title>
          <span class="headline">{{ formTitle }}</span>
        </v-card-title>
        <v-card-text>
          <v-container>
            <fieldset class="border-box">
              <legend>Configuración básica</legend>
              <v-row>
                <v-col cols="12" sm="12" md="12">
                  <v-text-field
                    dense
                    outline
                    label="Nombre"
                    :error-messages="errors.Descripcion"
                    v-model="editedItem.Descripcion"
                  ></v-text-field>
                </v-col>
                <v-col cols="12" sm="12" md="12">
                  <v-text-field
                    dense
                    outline
                    label="Codigo SIS"
                    :error-messages="errors.codigo"
                    v-model="editedItem.codigo"
                  ></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="6" class="pt-0">
                  <input
                    type="checkbox"
                    id="check"
                    v-model="exmEstado"
                  />
                  <label for="check"> <strong>ACTIVO</strong> </label>
                </v-col>
                <v-col cols="6" sm="6" md="6" class="pt-0">
                  <input
                    type="checkbox"
                    id="cf_check"
                    v-model="editedItem.confidencial"
                  />
                  <label for="cf_check"> <strong>CONFIDENCIAL</strong> </label>
                </v-col>
                <v-col cols="12" class="pt-0">
                  <div class="input-group">
                    <span
                      class="input-group-text"
                      style="width: 100px !important"
                      id="inputGroup-sizing-default"
                      >Area:</span
                    >
                    <div style="width: 300px !important">
                      <v-autocomplete
                        dense
                        solo
                        hide-details
                        single-line
                        class="form-control"
                        v-model="editedItem.IdAreaLaboratorio"
                        :items="areasLaboratorio"
                        :error-messages="errors.IdAreaLaboratorio"
                        item-value="IdAreaLaboratorio"
                        item-text="Nombre"
                      >
                      </v-autocomplete>
                    </div>
                  </div>
                </v-col>
                <v-col v-if="errors['IdAreaLaboratorio']">
                  <span class="is-invalid red--text">{{
                    errors.IdAreaLaboratorio
                  }}</span>
                </v-col>
              </v-row>
            </fieldset>
            <fieldset class="mt-10">
              <legend>Configuración avanzada(Opcional)</legend>
              <v-row>
                <v-col v-if="child" cols="12">
                  <v-autocomplete
                    dense
                    solo
                    single-line
                    clearable
                    multiple
                    class="form-control"
                    label="Plantillas"
                    v-model="editedItem.parents_id"
                    :items="padres"
                    :error-messages="errors.ExamenPlantilla_id"
                    item-value="IdExamenPlantilla"
                    item-text="Descripcion"
                  >
                  </v-autocomplete>
                </v-col>
                <v-col cols="6" class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.prioridad"
                    type="number"
                    min="1"
                    max="50"
                    v-model="editedItem.prioridad"
                    label="Prioridad"
                  ></v-text-field>
                </v-col>
                <v-col cols="6" class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.custom_view"
                    type="text"
                    v-model="editedItem.custom_view"
                    label="vista personalizada"
                  ></v-text-field>
                </v-col>
              </v-row>
            </fieldset>
          </v-container>
        </v-card-text>
        <v-card-actions class="py-0 my-0 red--text"
          >*Examens registrados similares:
        </v-card-actions>
        <v-card-actions class="py-0 my-0"
          ><ul>
            <li class="red--text" v-for="(ite, i) in itemsSimilares" :key="i">
              {{ `${Math.round(ite.per)}%  - ${ite.nombre}` }}
            </li>
          </ul></v-card-actions
        >
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close"> Cancelar </v-btn>
          <v-btn color="blue darken-1" text @click="save"> Guardar </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    action: { type: String },
    child: { type: Boolean, default: true },
    item: { type: Object },
    return: { type: Boolean, default: false },
  },
  data: () => ({
    editedIndex: -1,
    areasLaboratorio: [],
    desserts: [],
    padres: [],
    editedItem: {
      codigo: null,
      IdExamenPlantilla: "",
      Descripcion: "",
      IdAreaLaboratorio: "1",
      Estado: "Activo",
      confidencial: false,
      IdEmpleado: "",
      ExamenPlantilla_id: [],
      parents_id: [],
      child: true,
      prioridad: 1,
      custom_view: "",
    },
    defaultItem: {
      codigo: null,
      IdExamenPlantilla: "",
      Descripcion: "",
      IdAreaLaboratorio: "1",
      Estado: "Activo",
      confidencial: false,
      IdEmpleado: "",
      ExamenPlantilla_id: [],
      parents_id: [],
      child: true,
      prioridad: 1,
      custom_view: "",
    },
    items: [
      { id: "number", value: "Numero" },
      { id: "string", value: "Texto corto" },
      { id: "text", value: "Texto largo" },
      { id: "combo", value: "Opciones" },
    ],
    tiposValorReferencial: [
      { id: "rango", value: "rango" },
      { id: "menorQue", value: "Menor qué" },
      { id: "mayorQue", value: "Mayor qué" },
    ],
    errors: [],
  }),
  computed: {
    exmEstado: {
      get() {
        return this.editedItem.Estado == "Activo" ? true : false;
      },
      set(val) {
        this.editedItem.Estado = (val ? "Activo" : "Inactivo") || "Inactivo";
      },
    },
    formTitle() {
      return this.editedIndex === -1 ? "Ingrese los datos" : "Edite los datos";
    },
    itemsSimilares() {
      let _lista = [];
      if (this.desserts.length > 0) {
        this.desserts.forEach((element) => {
          let per = this.similarity(
            this.editedItem.Descripcion,
            element.Descripcion
          );
          per = per * 100;
          if (per > 45) {
            let _item = { per: per, nombre: element.Descripcion };
            _lista.push(_item);
          }
        });
        _lista.sort(function (a, b) {
          return b.per - a.per;
        });
      }
      return _lista;
    },
    dialogState: {
      get() {
        if (this.dialog) {
          this.$emit("update:return", false);
        }
        return this.dialog;
      },
      set(val) {
        this.$emit("update:dialog", val);
        this.$emit("update:action", "crear");
        this.$emit("update:child", true);
      },
    },
    plantillas: {
      get() {
        let _plant = this.editedItem.parents_id;
        let _new = [];
        _plant.forEach((element) => {
          if (element.parent_id) {
            _new.push(element.parent_id);
          } else {
            _new.push(element);
          }
        });
        console.log(this.editedItem.parents_id);
        console.log(_new);
        return _new;
      },
      set(val) {
        let _plant = val;
        let _new = [];
        _plant.forEach((element) => {
          _new.push(element);
        });
        this.editedItem.parents_id = _new;
      },
    },
  },
  watch: {
    action(val) {
      if (val === "editar") {
        this.editItem(this.item);
        this.$emit("update:child", this.editedItem.child);
      }
    },
    child(val) {
      if (val) {
        this.getPlantillas();
      } else {
        this.editedItem.child = false;
      }
    },
  },
  created() {
    this.getAreasLaboratorio();
    this.getPlantillas();
  },
  methods: {
    getAreasLaboratorio() {
      axios.post("/api/laboratorio/areas/listar-select").then(({ data }) => {
        this.areasLaboratorio = data.resultado;
      });
    },
    getPlantillas() {
      axios
        .post("/api/examen-plantillas/listar-padres-select")
        .then(({ data }) => {
          this.padres = data.resultado;
        });
    },
    editItem(item) {
      this.editedIndex = { IdPersonal: item.IdPersonal };
      this.editedItem = Object.assign({}, item);
    },
    close() {
      this.$nextTick(() => {
        this.editedItem = Object.assign({}, this.defaultItem);
        this.editedIndex = -1;
        this.errors = [];
      });

      this.$emit("update:action", "crear");
      this.$emit("update:child", true);
      this.dialogState = false;
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.IdEmpleado = id;
      this.errors = [];
      if (this.editedIndex === -1) {
        axios
          .post("/api/examen-plantillas/store", this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              Toast.fire({
                icon: "success",
                title: data.message,
              });
              this.$emit("update:return", true);
              this.close();
            }
          })
          .catch((error) => {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
            if (error.response.status == 422) {
              //console.log(errors);
              this.errors = error.response.data.errors;
            } else {
              this.close();
            }
            // console.log(error.config);
          });
      } else {
        let url = "/api/examen-plantillas/update";
        axios
          .post(url, this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              Toast.fire({
                icon: "success",
                title: data.message,
              });
              this.$emit("update:return", true);
              this.close();
            }
          })
          .catch((error) => {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
            if (error.response.status == 422) {
              //console.log(errors);
              this.errors = error.response.data.errors;
            } else {
              this.close();
            }
            // console.log(error.config);
          });
      }
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "OK",
      });
    },
    editDistance(s1, s2) {
      s1 = s1.toLowerCase();
      s2 = s2.toLowerCase();

      var costs = new Array();
      for (var i = 0; i <= s1.length; i++) {
        var lastValue = i;
        for (var j = 0; j <= s2.length; j++) {
          if (i == 0) costs[j] = j;
          else {
            if (j > 0) {
              var newValue = costs[j - 1];
              if (s1.charAt(i - 1) != s2.charAt(j - 1))
                newValue =
                  Math.min(Math.min(newValue, lastValue), costs[j]) + 1;
              costs[j - 1] = lastValue;
              lastValue = newValue;
            }
          }
        }
        if (i > 0) costs[s2.length] = lastValue;
      }
      return costs[s2.length];
    },
    similarity(s1, s2) {
      var longer = s1;
      var shorter = s2;
      if (s1.length < s2.length) {
        longer = s2;
        shorter = s1;
      }
      var longerLength = longer.length;
      if (longerLength == 0) {
        return 1.0;
      }
      return (
        (longerLength - this.editDistance(longer, shorter)) /
        parseFloat(longerLength)
      );
    },
  },
};
</script>

<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 2px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
}
</style>

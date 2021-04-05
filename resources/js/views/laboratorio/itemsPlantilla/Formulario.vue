<template>
  <v-dialog v-model="dialogState" max-width="800px">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text class="py-0">
        <v-container>
          <v-row class="py-0">
            <v-col cols="12" sm="6" md="6" class="py-0">
              <v-text-field
                :error-messages="errors.Descripcion"
                v-model="editedItem.Descripcion"
                label="Descripcion."
              ></v-text-field>
            </v-col>
            <v-col cols="12" sm="6" md="6" class="py-0">
              <v-text-field
                :error-messages="errors.Metodo"
                v-model="editedItem.Metodo"
                label="Metodo"
              ></v-text-field>
            </v-col>
          </v-row>
          <v-row class="py-0">
            <v-col cols="12" sm="6" md="6" class="py-0">
              <v-select
                v-model="editedItem.TipoCampo"
                :items="items"
                item-text="value"
                item-value="id"
                label="Tipo de respuesta"
                @change="editedItem.DatosCombo = ''"
              ></v-select>
            </v-col>
            <v-col cols="6" sm="3" md="3" class="py-0">
              <v-text-field
                :error-messages="errors.Medida"
                v-model="editedItem.Medida"
                label="Medida"
              ></v-text-field>
            </v-col>
            <v-col cols="6" sm="3" md="3" class="py-0">
              <v-text-field
                width="40px"
                :error-messages="errors.Orden"
                type="number"
                min="1"
                max="50"
                v-model="editedItem.Orden"
                label="Prioridad"
              ></v-text-field>
            </v-col>
          </v-row>
          <v-row>
            <v-col cols="12">
              <span
                >*El sistema ordenara las pruebas de mayor a menor prioridad al
                momento de ingresar resultados</span
              >
            </v-col>
          </v-row>
          <v-row class="py-0" v-if="showOptions">
            <v-col cols="12" sm="12" md="12" class="py-0">
              <v-text-field
                :error-messages="errors.DatosCombo"
                :disabled="editedItem.TipoCampo != 'combo'"
                v-model="editedItem.DatosCombo"
                label="Opciones a mostrar (Cada opcion debe estar separada de una coma)"
              ></v-text-field>
            </v-col>
          </v-row>
          <v-row class="py-0" v-if="showReferencial">
            <v-col cols="12" class="py-0">
              <v-row align="center" class="py-0">
                <v-col cols="3">
                  <v-checkbox
                    v-model="editedItem.TieneValorReferencial"
                    label="Valor referencial general"
                    class="shrink mr-2 mt-0"
                  ></v-checkbox>
                </v-col>
                <v-col cols="4" sm="3" md="3" class="py-0">
                  <v-select
                    :error-messages="errors.TipoValorReferencial"
                    v-model="editedItem.TipoValorReferencial"
                    :disabled="!editedItem.TieneValorReferencial"
                    :items="tiposValorReferencial"
                    item-text="value"
                    item-value="id"
                    label="Tipo de valor referencial"
                  ></v-select>
                </v-col>
                <v-col cols="3" class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.MinimoValorReferencial"
                    :disabled="disabledMin"
                    v-model="editedItem.MinimoValorReferencial"
                    label="Valor minimo"
                  ></v-text-field>
                </v-col>
                <v-col class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.MaximoValorReferencial"
                    :disabled="disabledMax"
                    v-model="editedItem.MaximoValorReferencial"
                    label="Valor maximo"
                  ></v-text-field>
                </v-col>
              </v-row>
            </v-col>
            <v-col cols="12" class="py-0">
              <v-row align="center" class="py-0">
                <v-col cols="3">
                  <v-checkbox
                    v-model="editedItem.tiene_val_ref_det"
                    label="Valor referencial detallado"
                    class="shrink mr-2 mt-0"
                  ></v-checkbox>
                </v-col>
                <v-col cols="4" sm="3" md="3" class="py-0">
                  <v-select
                    :error-messages="errors.TipoValorReferencial"
                    v-model="editedItem.TipoValorReferencial"
                    :disabled="!editedItem.TieneValorReferencial"
                    :items="tiposValorReferencial"
                    item-text="value"
                    item-value="id"
                    label="Tipo de valor referencial"
                  ></v-select>
                </v-col>
                <v-col cols="3" class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.MinimoValorReferencial"
                    :disabled="disabledMin"
                    v-model="editedItem.MinimoValorReferencial"
                    label="Valor minimo"
                  ></v-text-field>
                </v-col>
                <v-col class="py-0">
                  <v-text-field
                    width="40px"
                    :error-messages="errors.MaximoValorReferencial"
                    :disabled="disabledMax"
                    v-model="editedItem.MaximoValorReferencial"
                    label="Valor maximo"
                  ></v-text-field>
                </v-col>
              </v-row>
            </v-col>
          </v-row>
        </v-container>
      </v-card-text>
      <v-card-actions class="py-0 my-0 red--text"
        >*Pruebas registradas similares:
      </v-card-actions>
      <v-card-actions class="py-0 my-0"
        ><ul>
          <li class="red--text" v-for="(prue, i) in itemsSimilares" :key="i">
            {{ `${Math.round(prue.per)}%  - ${prue.nombre}` }}
          </li>
        </ul></v-card-actions
      >
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="red darken-1" text @click="close()"> Cancelar </v-btn>
        <v-btn color="blue darken-1" text @click="save"> Guardar </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    action: { type: String },
    item: { type: Object },
  },
  data: () => ({
    editedIndex: -1,
    pruebas: [],
    editedItem: {
      IdPrueba: "",
      Descripcion: "",
      Metodo: "",
      Medida: "",
      Orden: 1,
      TieneValorReferencial: false,
      tiene_val_ref_det: false,
      TipoValorReferencial: null,
      MinimoValorReferencial: null,
      MaximoValorReferencial: null,
      TipoCampo: "number",
      DatosCombo: "",
      IdEmpleado: "",
    },
    defaultItem: {
      IdPrueba: "",
      Descripcion: "",
      Metodo: "",
      Medida: "",
      Orden: 1,
      TieneValorReferencial: false,
      tiene_val_ref_det: false,
      TipoValorReferencial: null,
      MinimoValorReferencial: null,
      MaximoValorReferencial: null,
      TipoCampo: "number",
      DatosCombo: "",
      IdEmpleado: "",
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
    tipoReferenciales: [
      { id: "adultos", value: "Adultos" },
      { id: "hombres", value: "Hombres" },
      { id: "mujeres", value: "Mujeres" },
      { id: "nacidos", value: "Recien nacidos" },
      { id: "ninos", value: "Niños" },
    ],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.editedIndex === -1
        ? "Formulario Prueba"
        : "Edicion de Prueba";
    },
    dialogState: {
      get() {
        return this.dialog;
      },
      set(val) {
        this.$emit("update:dialog", val);
        this.$emit("update:action", "crear");
      },
    },
    disabledMin() {
      if (
        this.editedItem.TieneValorReferencial &&
        this.editedItem.TipoValorReferencial != "menorQue"
      ) {
        return false;
      } else {
        this.editedItem.MinimoValorReferencial = null;
        return true;
      }
    },
    disabledMax() {
      if (
        this.editedItem.TieneValorReferencial &&
        this.editedItem.TipoValorReferencial != "mayorQue"
      ) {
        return false;
      } else {
        this.editedItem.MaximoValorReferencial = null;
        return true;
      }
    },
    showReferencial() {
      if (this.editedItem.TipoCampo != "number") {
        this.editedItem.TieneValorReferencial = false;
        this.editedItem.TipoValorReferencial = null;
        this.editedItem.MinimoValorReferencial = null;
        this.editedItem.MaximoValorReferencial = null;
        return false;
      } else {
        return true;
      }
    },
    showOptions() {
      if (this.editedItem.TipoCampo != "combo") {
        this.editedItem.DatosCombo = null;
        return false;
      } else {
        return true;
      }
    },
    itemsSimilares() {
      let perSimilitud = 0;
      let _lista = [];
      this.pruebas.forEach((element) => {
        let per = this.similarity(this.editedItem.Descripcion, element);
        per = per * 100;
        if (per > 45) {
          let _item = { per: per, nombre: element };
          _lista.push(_item);
        }
      });
      _lista.sort(function (a, b) {
        return b.per - a.per;
      });
      return _lista;
    },
  },
  watch: {
    action(val) {
      if (val === "editar") {
        this.editItem(this.item);
      }
    },
  },
  created() {
    this.cargarItems();
  },
  methods: {
    cargarItems() {
      axios
        .post(`/api/laboratorio/prueba/list-pluck`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.pruebas = data.examenplantillas;
          } else {
            this.swalMessage(data.message);
          }
          this.loading = false;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
            // console.log(error.request);
          } else {
            // console.log("Error", error.message);
          }
          // console.log(error.config);
        });
    },
    editItem(item) {
      this.editedIndex = { IdPrueba: item.IdPrueba };
      this.editedItem = Object.assign({}, item);
    },
    close() {
      this.$nextTick(() => {
        this.editedItem = Object.assign({}, this.defaultItem);
        this.editedIndex = -1;
        this.errors = [];
      });
      this.dialogState = false;
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.IdEmpleado = id;
      var opciones = this.editedItem.DatosCombo;
      if (opciones != null && typeof opciones != "object") {
        this.editedItem.DatosCombo = opciones.split(",");
        if (
          this.editedItem.DatosCombo[0] == "" ||
          this.editedItem.DatosCombo[0] == null
        ) {
          this.editedItem.DatosCombo = null;
        }
      }
      if (!this.editedItem.TieneValorReferencial) {
        this.editedItem.TipoValorReferencial = null;
        this.editedItem.MinimoValorReferencial = null;
        this.editedItem.MaximoValorReferencial = null;
      }
      if (this.editedIndex === -1) {
        axios
          .post("/api/prueba/store", this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              Toast.fire({
                icon: "success",
                title: data.message,
              });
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
        let url = "/api/prueba/update";
        axios
          .post(url, this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              Toast.fire({
                icon: "success",
                title: data.message,
              });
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

<style>
.v-messages__message {
  color: red !important;
}
</style>

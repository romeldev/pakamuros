<template>
    <v-dialog v-model="dialogState" max-width="85vw">
        <v-card>
            <v-card-title>
                <span class="headline">{{ formTitle }}</span>
            </v-card-title>
            <v-card-text class="py-0">
                <v-row>
                    <v-col cols="9">
                        <v-container>
                            <v-row class="py-0">
                                <v-col cols="12" sm="6" md="6" class="py-0">
                                    <v-text-field :error-messages="errors.Descripcion" v-model="editedItem.Descripcion"
                                        label="Descripción"></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="6" md="6" class="py-0">
                                    <v-text-field :error-messages="errors.Metodo" v-model="editedItem.Metodo"
                                        label="Método"></v-text-field>
                                </v-col>
                            </v-row>
                            <v-row class="py-0" dense>
                                <v-col cols="12" sm="6" md="6" class="py-0">
                                    <v-select v-model="editedItem.TipoCampo" :items="items" item-text="value"
                                        item-value="id" label="Tipo de respuesta"
                                        @change="editedItem.DatosCombo = ''"></v-select>
                                </v-col>
                                <v-col cols="6" sm="3" md="3" class="py-0">
                                    <v-text-field :error-messages="errors.Medida" v-model="editedItem.Medida"
                                        label="Medida"></v-text-field>
                                </v-col>
                                <v-col cols="6" sm="3" md="3" class="py-0">
                                    <v-text-field width="40px" :error-messages="errors.Orden" type="number" min="1" max="50"
                                        v-model="editedItem.Orden" label="Prioridad">
                                    </v-text-field>
                                </v-col>
                                <v-col cols="12">
                                    <v-text-field width="40px" :error-messages="errors.ClaveInterfazado" min="1" max="50"
                                        v-model="editedItem.ClaveInterfazado" label="Clave Interfazado(Identificador compuesto de los parametros que hacen unico una prueba NOMBRE-MEDIDA en el equipo de laboratorio)" outlined>
                                    </v-text-field>
                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col cols="12">
                                    <span>*El sistema ordenara las pruebas de mayor a menor prioridad
                                        al momento de ingresar resultados</span>
                                </v-col>
                            </v-row>
                            <v-row class="py-0 my-0" v-if="showOptions">
                                <v-col cols="12" sm="12" md="12" class="py-0">
                                    <v-text-field :error-messages="errors.DatosCombo"
                                        :disabled="editedItem.TipoCampo != 'combo'" v-model="editedItem.DatosCombo"
                                        label="Opciones a mostrar (Cada opción debe estar separada de una coma)"></v-text-field>
                                </v-col>
                            </v-row>
                            <v-row class="py-0 my-0" v-if="showReferencial">
                                <v-col cols="12" class="py-0 my-0">
                                    <v-row align="center" class="py-0">
                                        <v-col cols="3" class="pb-0 mb-0">
                                            <v-checkbox v-model="editedItem.TieneValorReferencial"
                                                label="Valor referencial general" class="shrink mr-2 mt-0"></v-checkbox>
                                        </v-col>
                                        <v-col cols="4" sm="3" md="3" class="pb-0 mb-0">
                                            <v-select :error-messages="errors.TipoValorReferencial"
                                                v-model="editedItem.TipoValorReferencial"
                                                :disabled="!editedItem.TieneValorReferencial" :items="tiposValorReferencial"
                                                item-text="value" item-value="id"
                                                label="Tipo de valor referencial"></v-select>
                                        </v-col>
                                        <v-col cols="3" class="pb-0 mb-0">
                                            <v-text-field width="40px" :error-messages="errors.MinimoValorReferencial"
                                                :disabled="disabledMin" v-model="editedItem.MinimoValorReferencial"
                                                label="Valor minimo"></v-text-field>
                                        </v-col>
                                        <v-col class="pb-0 mb-0">
                                            <v-text-field width="40px" :error-messages="errors.MaximoValorReferencial"
                                                :disabled="disabledMax" v-model="editedItem.MaximoValorReferencial"
                                                label="Valor maximo"></v-text-field>
                                        </v-col>
                                    </v-row>
                                </v-col>
                                <v-col cols="12" class="py-0 my-0">
                                    <v-row align="center" class="py-0 my-0">
                                        <v-col cols="3" class="py-0 my-0">
                                            <v-checkbox v-model="editedItem.tiene_val_ref_det"
                                                label="Valor referencial detallado" class="shrink mr-2 mt-0"></v-checkbox>
                                        </v-col>
                                        <v-col cols="2" class="py-0 my-0">
                                            <v-select v-model="tipRefSelected" :disabled="!editedItem.tiene_val_ref_det"
                                                :items="tipoReferenciales" item-text="value" item-value="id"
                                                label="Tipo"></v-select>
                                        </v-col>
                                        <v-col cols="2" class="py-0 my-0">
                                            <v-select v-model="tipValRefDet" :disabled="!editedItem.tiene_val_ref_det"
                                                :items="tiposValorReferencialDet" item-text="value" item-value="id"
                                                label="Tipo de referencial"></v-select>
                                        </v-col>
                                        <v-col cols="2" class="py-0 my-0">
                                            <v-text-field width="40px" :disabled="disabledMinDet" v-model="minValRefDet"
                                                label="Valor minimo"></v-text-field>
                                        </v-col>
                                        <v-col cols="2" class="py-0 my-0">
                                            <v-text-field width="40px" :disabled="disabledMaxDet" v-model="maxValRefDet"
                                                label="Valor maximo"></v-text-field>
                                        </v-col>
                                        <v-col cols="1" class="py-0 my-0">
                                            <v-btn color="success" fab x-small @click="addRefVal"
                                                :disabled="!checkAddRef">+</v-btn>
                                        </v-col>
                                    </v-row>
                                </v-col>
                                <v-col cols="12" class="py-0 my-0">
                                    <table v-if="editedItem.val_ref_det">
                                        <tr v-for="(item, i) in editedItem.val_ref_det" :key="i">
                                            <td>
                                                <v-btn color="error" class="mr-4" fab x-small
                                                    @click="remRefVal(item.id)">-</v-btn>
                                            </td>
                                            <td>{{ formatRef(item) }}</td>
                                        </tr>
                                    </table>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-col>
                    <v-col cols="3">
                        <v-container>
                            <v-row class="py-0">
                                <v-col cols="12" class="py-0 red--text">
                                    *Pruebas similares ya registradas:
                                </v-col>
                                <v-col cols="12" class="py-0">
                                    <ul>
                                        <li class="red--text" v-for="(prue, i) in itemsSimilares" :key="i">
                                            {{ `${Math.round(prue.per)}% - ${prue.nombre}` }}
                                        </li>
                                    </ul>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-col>
                </v-row>
            </v-card-text>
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
            TipoValorReferencial: null,
            MinimoValorReferencial: null,
            MaximoValorReferencial: null,
            tiene_val_ref_det: false,
            val_ref_det: null,
            TipoCampo: "number",
            DatosCombo: "",
            IdEmpleado: "",
            ClaveInterfazado: null,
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
            val_ref_det: null,
            TipoCampo: "number",
            DatosCombo: "",
            IdEmpleado: "",
            ClaveInterfazado: null,
        },
        items: [
            { id: "number", value: "Numero" },
            { id: "string", value: "Texto corto" },
            { id: "text", value: "Texto largo" },
            { id: "combo", value: "Opciones" },
        ],
        tiposValorReferencial: [],
        tiposValorReferencialDet: [],
        tipoReferenciales: [],
        tipRefDef: [],
        tipRefSelected: null,
        tipValRefDet: null,
        minValRefDet: null,
        maxValRefDet: null,
        errors: [],
    }),
    computed: {
        formTitle() {
            return this.editedIndex === -1
                ? "Formulario Prueba"
                : "Edición de Prueba";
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
        disabledMinDet() {
            if (
                this.editedItem.tiene_val_ref_det &&
                this.tipValRefDet != "menorQue"
            ) {
                return false;
            } else {
                this.minValRefDet = null;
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
        disabledMaxDet() {
            if (
                this.editedItem.tiene_val_ref_det &&
                this.tipValRefDet != "mayorQue"
            ) {
                return false;
            } else {
                this.maxValRefDet = null;
                return true;
            }
        },
        checkAddRef() {
            if (this.editedItem.tiene_val_ref_det) {
                if (this.tipRefSelected) {
                    switch (this.tipValRefDet) {
                        case "rango":
                            if (this.minValRefDet < this.maxValRefDet) {
                                return true;
                            } else {
                                return false;
                            }
                            break;
                        case "menorQue":
                            if (this.maxValRefDet > 0) {
                                return true;
                            } else {
                                return false;
                            }
                            break;
                        case "mayorQue":
                            if (this.minValRefDet) {
                                return true;
                            } else {
                                return false;
                            }
                            break;
                        default:
                            return false;
                            break;
                    }
                } else {
                    return false;
                }
            } else {
                return false;
            }
        },
        showReferencial() {
            if (this.editedItem.TipoCampo != "number") {
                this.editedItem.TieneValorReferencial = false;
                this.editedItem.TipoValorReferencial = null;
                this.editedItem.MinimoValorReferencial = null;
                this.editedItem.MaximoValorReferencial = null;
                this.editedItem.val_ref_det = null;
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
        this.defaultValues();
    },
    methods: {
        defaultValues() {
            this.tiposValorReferencial = [
                { id: "rango", value: "rango" },
                { id: "menorQue", value: "Menor qué" },
                { id: "mayorQue", value: "Mayor qué" },
            ];
            this.tiposValorReferencialDet = this.tiposValorReferencial.slice();
            this.tipoReferenciales = [
                { id: "adulto", value: "Adultos" },
                { id: "hombre", value: "Hombres" },
                { id: "mujer", value: "Mujeres" },
                { id: "neonato", value: "Recien nacidos" },
                { id: "niño", value: "Niños" },
            ];
            this.tipRefDef = this.tipoReferenciales.slice();
        },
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
            this.defaultValues();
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
        addRefVal() {
            let _ref = {
                id: this.tipRefSelected,
                tipo: this.tipValRefDet,
                min: this.minValRefDet,
                max: this.maxValRefDet,
            };
            if (this.editedItem.val_ref_det) {
                this.editedItem.val_ref_det.push(_ref);
            } else {
                this.editedItem.val_ref_det = [_ref];
            }
            let foundIndex = this.tipoReferenciales.findIndex(
                (x) => x.id === this.tipRefSelected
            );
            if (foundIndex >= 0) {
                this.tipoReferenciales.splice(foundIndex, 1);
                this.clearRef();
            }
        },
        remRefVal(id) {
            let foundIndex = this.editedItem.val_ref_det.findIndex(
                (x) => x.id === id
            );
            if (foundIndex >= 0) {
                this.editedItem.val_ref_det.splice(foundIndex, 1);
                if (this.editedItem.val_ref_det.length === 0) {
                    this.editedItem.val_ref_det = null;
                }
            }
            let _item = this.tipRefDef.find((x) => x.id === id);
            this.tipoReferenciales.push(_item);
        },
        formatRef(item) {
            let _msg = "";
            switch (item.tipo) {
                case "rango":
                    _msg = `${item.id}: ${item.min} - ${item.max}`;
                    break;
                case "menorQue":
                    _msg = `${item.id}: < ${item.max}`;
                    break;
                case "mayorQue":
                    _msg = `${item.id}: ${item.min} <`;
                    break;

                default:
                    _msg = `error`;
                    break;
            }
            return _msg;
        },
        clearRef() {
            this.tipValRefDet = this.minValRefDet = this.maxValRefDet = null;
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

<template>
    <!-- <div class="text-center"> -->
        <v-dialog v-model="show" width="50rem" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-tooth-outline</v-icon>
                    <b>ESTADO DEL DIENTE {{ `(${form.cuadrante}${form.posicion})` }}</b>
                    <v-spacer></v-spacer>
                    <v-btn x-small @click="closeForm()" color="error" title="Cerrar" fab dark>
                        <v-icon color="white">mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <v-col cols="12" sm="8" md="9">
                            <v-autocomplete v-model="condicion" :items="condicionesRaw" label="Condición" readonly
                                hide-details dense outlined></v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="4" md="3" v-if="tieneEstado">
                                    <div class="form-check mt-2">
                                        <input id="flexCheckChecked" class="form-check-input" type="checkbox" checked readonly
                                            v-model="estado" />
                                        <label class="form-check-label" for="flexCheckChecked">
                                            <strong for="flexCheckChecked">
                                                {{ estado ? "BUEN ESTADO" : "MAL ESTADO" }}
                                            </strong>
                                        </label>
                                    </div>
                                </v-col>
                                <v-col cols="12" sm="5" md="5">
                                    <div class="diente-container">
                                        <div class="diente-with">
                                            <strong class="info-text-lg">{{ getCondText }}</strong>
                                            <component :is="getComponentName" :id="`${form.cuadrante}${form.posicion}`"
                                                :raiz="form.tipo_raiz" :oclusal="form.tipo_oclusal"
                                                :condiciones="condiciones" @seccionClick="seccionSelected"
                                                class="svg-hover svg-odonto-container">
                                                {{ `${form.cuadrante}${form.posicion}` }}
                                            </component>
                                        </div>
                                    </div>
                                </v-col>
                            <!-- </v-row>
                        </v-col> -->
                        <v-col cols="12" sm="7" md="7">
                            <CSlimDataTable :respHeaders.sync="RespHeaders" :items="getCondArray" :perPage="10">
                            </CSlimDataTable>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <!-- <v-btn color="error" text @click="closeForm()">Cerrar</v-btn> -->
                    <v-btn color="primary" dark @click="saveForm()">Guardar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    <!-- </div> -->
</template>

<script>
import { mapMutations, mapActions } from "vuex";
import { insertConditionDiente } from "@moduleOdonto/plugins/helpers";
import DienteSupDer from "./catalogo/dientes/DienteSupDer.vue";
import DienteSupIzq from "./catalogo/dientes/DienteSupIzq.vue";
import DienteInfDer from "./catalogo/dientes/DienteInfDer.vue";
import DienteInfIzq from "./catalogo/dientes/DienteInfIzq.vue";
export default {
    props: {
        condicionesRaw: { type: Array, default: () => [] },
        seccionesRaw: { type: Array, default: () => [] },
    },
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
            { text: "Sección", value: "seccion_clave", align: 'left' },
            { text: "Condición", value: "text", align: 'left' },
        ],
    }),
    computed: {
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
    methods: {
        openModal(data) {
            this.show = true;
            this.posicion = data.posicion;
            if (data.diente) {
                let diente = Object.assign({}, data.diente);
                this.form.fill(diente);
                this.condiciones = new Map(diente.condiciones);
            }
        },
        closeForm() {
            this.form.clear();
            this.form.reset();
            this.condiciones = new Map();
            this.show = false;
            this.condicion = 28;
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
                metaCondicion.seccion_nombre = metaSeccion.nombre;
            }
            metaCondicion.estado = this.estado;
            let alter = insertConditionDiente(this.condiciones, metaCondicion, seccion);
            this.condiciones = new Map(alter);
        },
        saveForm() {
            this.form.condiciones = this.condiciones;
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

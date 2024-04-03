<template>
    <div>
        <div class="odonto-container text-center" v-if="isAdulto">
            <div v-for="i in odontograma ? odontograma.sup : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'sup')">
                <div class="diente-container">
                    <strong class="info-text-xs" :class="[i.getClassText]">{{
                        i.getCondText
                    }}</strong>
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">{{
                            `${i.cuadrante}${i.posicion}` }}
                    </component>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isInfante">
            <div v-for="i in odontograma ? odontograma.sup_infante : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'sup')">
                <div class="diente-container">
                    <strong class="info-text-xs" :class="[i.getClassText]">{{
                        i.getCondText
                    }}</strong>
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">{{
                            `${i.cuadrante}${i.posicion}` }}
                    </component>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isInfante">
            <div v-for="i in odontograma ? odontograma.inf_infante : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'inf')">
                <div class="diente-container">
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">{{
                            `${i.cuadrante}${i.posicion}` }}
                    </component>
                    <strong class="info-text-xs" :class="[i.getClassText]">{{
                        i.getCondText
                    }}</strong>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isAdulto">
            <div v-for="i in odontograma ? odontograma.inf : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'inf')">
                <div class="diente-container">
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">{{
                            `${i.cuadrante}${i.posicion}` }}
                    </component>
                    <strong class="info-text-xs" :class="[i.getClassText]">{{
                        i.getCondText
                    }}</strong>
                </div>
            </div>
        </div>
        <ModalDiente ref="refDiente" @updated="$emit('updated', $event)" />
    </div>
</template>
<script>
import DienteSupDer from "./catalogo/dientes/DienteSupDer.vue";
import DienteSupIzq from "./catalogo/dientes/DienteSupIzq.vue";
import DienteInfDer from "./catalogo/dientes/DienteInfDer.vue";
import DienteInfIzq from "./catalogo/dientes/DienteInfIzq.vue";
import ModalDiente from "./ModalDiente.vue";
import { mapMutations, mapActions } from "vuex";
export default {
    name: "Odontograma",
    props: {
        tipo: { type: String, default: "ambos" },
        newDientes: { type: Array, default: () => new Array() },
        disabled: { type: Boolean, default: false },
        openModal: { type: Boolean, default: true },
    },
    components: {
        ModalDiente,
        DienteSupDer,
        DienteSupIzq,
        DienteInfDer,
        DienteInfIzq,
    },
    data: () => ({
        leaded: false,
        odontograma: new Object(),
    }),
    computed: {
        isAdulto() {
            return this.tipo === "adulto" || this.tipo === "ambos";
        },
        isInfante() {
            return this.tipo === "infante" || this.tipo === "ambos";
        },
    },
    watch: {
        /*newDientes() {

          if (this.leaded) {
            //console.log("WATHC ODONTO", this.odontograma);
            this.updateDientes({
              odontograma: this.odontograma,
              dientes: this.newDientes,
            });
          }
        },*/
        newDientes: {
            handler() {
                if (this.leaded) {
                    this.updateDientes({
                        odontograma: this.odontograma,
                        dientes: this.newDientes,
                    });
                }
            },
            inmmediate: true,
            deep: true,
        },
    },
    async mounted() {
        await this.init();
    },
    methods: {
        ...mapActions({
            loadOdontograma: "ceStore/odonto/LOAD_ODONTOGRAMA",
            updateDiente: "ceStore/odonto/PROCESS_CONDICIONES_DIENTE",
            updateDientes: "ceStore/odonto/PROCESS_CONDICIONES_DIENTES",
        }),
        ...mapMutations({
            setOdontograma: "ceStore/odonto/SET_ODONTOGRAMA",
        }),
        async init() {
            this.odontograma = await this.loadOdontograma();
            this.leaded = true;
        },
        selectDiente(diente, condiciones, posicion = "sup") {
            if (this.disabled) return;
            let data = {
                diente: diente,
                condiciones: condiciones,
                posicion: posicion,
            };
            if (this.openModal) {
                this.$refs.refDiente.openModal(data);
            } else {
                this.$emit("dienteSelected", data);
            }
        },
    },
};
</script>

<template>
    <div v-if="!odontogramaLoaded" class="justify-center">
        <!-- <v-progress-circular x-large indeterminate color="success"></v-progress-circular> -->
        <spinner />
    </div>
    <div v-else>
        <div class="odonto-container text-center" v-if="isAdulto && _odontograma.sup">
            <div v-for="i in _odontograma.sup" class="diente-with magnify" :key="`${i.cuadrante}${i.posicion}`"
                @click="selectDiente(i, i.condiciones, 'sup')">
                <div class="diente-container">
                    <strong class="info-text-xs" :class="[i.getClassText]">
                        {{ i.getCondText }}
                    </strong>
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">
                        {{ `${i.cuadrante}${i.posicion}` }}
                    </component>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isInfante && _odontograma.sup_infante">
            <div v-for="i in odontograma ? _odontograma.sup_infante : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'sup')">
                <div class="diente-container">
                    <strong class="info-text-xs" :class="[i.getClassText]">
                        {{ i.getCondText }}
                    </strong>
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">
                        {{ `${i.cuadrante}${i.posicion}` }}
                    </component>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isInfante">
            <div v-for="i in odontograma ? _odontograma.inf_infante : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'inf')">
                <div class="diente-container">
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">
                        {{ `${i.cuadrante}${i.posicion}` }}
                    </component>
                    <strong class="info-text-xs" :class="[i.getClassText]">
                        {{ i.getCondText }}
                    </strong>
                </div>
            </div>
        </div>
        <div class="odonto-container text-center" v-if="isAdulto">
            <div v-for="i in odontograma ? _odontograma.inf : []" class="diente-with magnify"
                :key="`${i.cuadrante}${i.posicion}`" @click="selectDiente(i, i.condiciones, 'inf')">
                <div class="diente-container">
                    <component :is="i.getComponentName" :id="`${i.cuadrante}${i.posicion}`" :raiz="i.tipo_raiz"
                        :oclusal="i.tipo_oclusal" :condiciones="i.condiciones" class="svg-hover svg-odonto-container">
                        {{ `${i.cuadrante}${i.posicion}` }}
                    </component>
                    <strong class="info-text-xs" :class="[i.getClassText]">
                        {{ i.getCondText }}
                    </strong>
                </div>
            </div>
        </div>
        <ModalDiente ref="refDiente" @updated="$emit('updated', $event)" :condicionesRaw="meta.condiciones"
            :seccionesRaw="meta.secciones" />
    </div>
</template>
<script>
import DienteSupDer from "./catalogo/dientes/DienteSupDer.vue";
import DienteSupIzq from "./catalogo/dientes/DienteSupIzq.vue";
import DienteInfDer from "./catalogo/dientes/DienteInfDer.vue";
import DienteInfIzq from "./catalogo/dientes/DienteInfIzq.vue";
import ModalDiente from "./ModalDiente.vue";
import { updateDientes, processOdontograma } from "@moduleOdonto/plugins/helpers";
export default {
    name: "Odontograma",
    props: {
        tipo: { type: String, default: "ambos" },
        dientesIni: { type: Array },
        readonly: { type: Boolean, default: false },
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
        busy: false,
        meta: new Object(),
        odontograma: new Object(),
        odontogramaLoaded: false,
    }),
    computed: {
        isAdulto() {
            return this.tipo === "adulto" || this.tipo === "ambos";
        },
        isInfante() {
            return this.tipo === "infante" || this.tipo === "ambos";
        },
        _odontograma() {
            // return updateDientes(this.odontograma, this.dientesIni);
            return this.odontograma;
        }
    },
    watch: {
        dientesIni: {
            immediate: true,
            deep: true,
            handler() {
                if (!this.odontogramaLoaded) return;
                updateDientes(this.odontograma, this.dientesIni);
            }
        },
        odontogramaLoaded: {
            handler() {
                updateDientes(this.odontograma, this.dientesIni);
            }
        },
    },
    async created() {
        await this.init();
    },
    methods: {
        async init() {
            try {
                this.busy = true;
                let params = { service: 'crudOdontograma' };
                let { data } = await axios.get('/odonto', { params: params });
                this.meta = data;
                this.odontograma = processOdontograma(data.odontograma);
                this.odontogramaLoaded = true;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false;
            }
        },
        selectDiente(diente, condiciones, posicion = "sup") {
            if (this.readonly) return;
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

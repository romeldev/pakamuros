<template>
    <v-card>
        <v-card-title class="justify-center">
            <v-progress-circular v-if="busy" x-small indeterminate color="success"></v-progress-circular>
            <v-btn text @click="clickShow()">
                ÁREA: {{ Area.Nombre }}
                <v-icon color="primary" right>
                    {{ show ? 'mdi-chevron-up' : 'mdi-chevron-down' }}
                </v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text v-if="show">
            <v-row dense>
                <v-col v-for="(exam, e) in exams" :key="e"
                    :cols="(!exam.Child || exam.Pruebas.divide().length > 1) ? '12' : '6'">
                    <ExamenForm v-model="exams[e]" :parent="!exam.Child" :busy="busy" :paciente="Paciente"/>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ExamenForm from './ExamenForm.vue';
import { mapGetters, mapMutations } from 'vuex';
export default {
    components: { ExamenForm },
    props: {
        IdOrden: { type: String / Number, require: true },
        Area: { type: Object, require: true },
        Paciente: { type: Object, default: () => ({}) },
    },
    data: () => ({
        busy: false,
        loaded: false,
        exams: []
    }),
    computed: {
        ...mapGetters({
            areasHidden: 'labv1/orden/GET_RES_AREAS_HIDDEN',
        }),
        areaHidden() {
            return this.areasHidden.find(a => a == this.Area.IdAreaLaboratorio)
        },
        show: {
            get() {
                if (this.areaHidden) return false
                return true;
            },
            set(val) {
                let temp = this.areasHidden;
                if (val) {
                    temp = temp.filter(a => a != this.Area.IdAreaLaboratorio)
                    this.setAreasHidden(temp)
                } else {
                    temp.push(this.Area.IdAreaLaboratorio)
                    this.setAreasHidden(temp)
                }
            }
        }
    },
    mounted() {
        if (this.show && !this.loaded) {
            this.geMeta()
        }
    },
    methods: {
        ...mapMutations({
            setAreasHidden: 'labv1/orden/SET_RES_AREAS_HIDDEN',
        }),
        clickShow() {
            this.show = !this.show;
            if (this.show && !this.loaded) {
                this.geMeta()
            }
        },
        async geMeta() {
            try {
                this.busy = true;
                let { FETCH } = providers;
                let fallback = (error) => { this.toast2("error", error) }
                let params = {
                    service: 'getExamenByOrdenArea',
                    params: {
                        IdOrden: this.IdOrden,
                        IdArea: this.Area.IdAreaLaboratorio
                    }
                }
                let { data } = await FETCH['COMMON_V2']('/laboratorio/common', params, fallback);
                this.exams = data.data;
                this.loaded = true;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
    }
}
</script>

<style></style>

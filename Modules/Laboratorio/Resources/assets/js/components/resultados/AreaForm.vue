<template>
    <v-card>
        <v-card-title class="justify-center">
            <v-progress-circular v-if="busy" x-small indeterminate color="success"></v-progress-circular>
            <v-btn text @click="show = !show">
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
                    <ExamenForm v-model="exams[e]" :parent="!exam.Child" :busy="busy" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ExamenForm from './ExamenForm.vue';
export default {
    components: { ExamenForm },
    props: {
        IdOrden: { type: String / Number, require: true },
        Area: { type: Object, require: true },
    },
    data: () => ({
        busy: false,
        show: false,
        exams: []
    }),
    mounted() {
        this.geMeta()
    },
    methods: {
        async geMeta() {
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
            this.busy = false;
        },
    }
}
</script>

<style></style>

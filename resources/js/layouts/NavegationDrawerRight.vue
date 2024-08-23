<template>
    <v-navigation-drawer
        v-model="_rightDrawer"
        :right="_right"
        temporary
        fixed
    >
        <v-list>
            <v-list-item>
                <v-list-item-title>CONFIGURACION</v-list-item-title>
            </v-list-item>
            <v-divider class="ma-0"></v-divider>
            <ZoomPicker />
            <v-divider class="ma-0"></v-divider>
            <ClearCache />
            <v-divider class="ma-0"></v-divider>
            <ModoTema />
            <v-divider class="ma-0"></v-divider>

            <v-list-item @click.prevent="openConsultaColegioMedico">
                <v-list-item-title>
                    <v-icon>mdi-magnify</v-icon>
                    Colegio Médico
                </v-list-item-title>
                <ConsultaColegioMedico ref="ConsultaColegioMedico" />
            </v-list-item>
            <v-list-item v-if="$canItem('FuaObservaciones', 'Agregar')" @click.prevent="$refs.ReportarPaciente.open()">
                <v-list-item-title>
                    <v-icon>mdi-account-search</v-icon>
                    Reportar Paciente
                </v-list-item-title>
                <ReportarPaciente ref="ReportarPaciente" />
            </v-list-item>
            <!-- provicional -->
            <!--v-list-item @click.prevent="$refs.Historia.open()">
                <v-list-item-title>
                    <v-icon>mdi-account-search</v-icon>
                    Historia
                </v-list-item-title>
                <HistoriaClinicaDeprecated ref="Historia" />
            </v-list-item-->
            <!-- provicional -->

        </v-list>
    </v-navigation-drawer>
</template>

<script>
import { mapState } from 'vuex';

import ZoomPicker from '../components/Tools/ZoomPicker.vue'
import ClearCache from '../components/Tools/ClearCache.vue'
import ModoTema from '../components/Tools/ModoTema.vue'
import ReportarPaciente from '@moduleArchivo/components/reportarPaciente/ReportarPaciente.vue'

export default {
    props: ["rightDrawer", "right"],

    components: {
        ZoomPicker,
        ClearCache,
        ModoTema,
        ReportarPaciente
    },

    data() {
        return {
            // zoom: localStorage.getItem("zoom") || 100,

            items: [
                { value: 80, text: '80%' },
                { value: 90, text: '90%' },
                { value: 100, text: '100%' },
                { value: 110, text: '110%' },
                { value: 120, text: '120%' },
            ]
        }
    },

    watch: {
        zoom(val) {
            localStorage.setItem("zoom", val);
        },
    },

    computed: {

        ...mapState({
            zoom: state => state.config.zoom,
        }),

        _zoom: {
            get() {
                return this.zoom;
            },
            set(val) {
                this.$store.commit('SET_ZOOM', val);
            },
        },

        _rightDrawer: {
            get() {
                return this.rightDrawer;
            },
            set(val) {
                this.$emit("update:rightDrawer", val);
            },
        },
        _right: {
            get() {
                return this.right;
            },
            set(val) {
                this.$emit("update:right", val);
            },
        },
    },

    methods: {
        openConsultaColegioMedico() {
            this.$refs.ConsultaColegioMedico.open()
        }
    },
}
</script>

<style>

</style>

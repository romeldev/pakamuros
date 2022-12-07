<template>

    <div>

        <InfoGeneral />

        <!-- <v-col cols="12">
            <v-card  width="300px" tile>
                <v-list dense>
                    <v-subheader>{{title}} {{ IdAtencion }}</v-subheader>
                    <v-list-item-group
                        v-model="selectedItem"
                        color="primary"
                        no-action
                    >
                        <v-list-item
                            v-for="(item, i) in menus"
                            :key="i"
                            :to="{name: item.path }"
                            router
                            exact
                        >
                            <v-list-item-icon>
                                <v-icon v-text="item.icon"></v-icon>
                            </v-list-item-icon>
                            <v-list-item-content>
                                <v-list-item-title v-text="item.text"></v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>
                    </v-list-item-group>
                </v-list>
            </v-card>
        </v-col> -->




        <router-view />


        <v-btn
            fab
            large
            dark
            bottom right
            class="v-btn--example"
            fixed
        >
            <v-icon>mdi-magnify</v-icon>
        </v-btn>

        <!-- <button type="button" aria-label="Scroll to top" title="Scroll to top" class="v-btn v-btn--bottom v-btn--contained v-btn--fab v-btn--fixed v-btn--right v-btn--round theme--dark v-size--large red" style="transform-origin: center center;"><span class="v-btn__content"><i aria-hidden="true" class="v-icon notranslate mdi mdi-chevron-up theme--dark"></i></span></button> -->

    </div>

</template>

<script>
import { mapState } from 'vuex'

import InfoGeneral from './../../components/Atencion/InfoGeneral.vue'

export default {
    components: {
        InfoGeneral
    },

    data() {
        return {
            drawer: null,
            group: null,
            title: 'ATENCION',
            fab: null,
            menus: [
                { text: 'ADMISION', path: 'emer.atencion.admision', icon: 'mdi-file' },
                { text: 'TRIAJE', path: 'emer.atencion.triaje', icon: 'mdi-stethoscope' },
                { text: 'CONSULTA', path: 'emer.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'EVOLUCION', path: 'emer.atencion.evolucion', icon: 'mdi-chart-line-variant' },
                { text: 'ENFERMERIA', path: 'emer.atencion.enfermeria', icon: 'mdi-bed' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
            ],
            selectedItem: null,
            IdAtencion: parseInt(this.$route.params.id),
        }
    },

    async created() {
        // console.log('IdAtencion', this.IdAtencion)
        await this.$store.dispatch('emergencia/atencion/fetchAtencion', this.IdAtencion)

    },

    watch: {
        estancias(value) {
            console.log('change estancias', value)
        }
    },

    computed: {
        ...mapState({
            estancias: (state) => state.emergencia.atencion.estancias,
        }),
    }
}
</script>

<style>

</style>

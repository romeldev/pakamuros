<template>
    <div>
        <InfoGeneral class="mt-2"/>
        <router-view />

        <v-speed-dial
            v-model="fab"
            bottom
            right
            fixed
            style="margin-top: 100px; width: 250px;"
            direction="top"
        >
            <template v-slot:activator>
                <v-btn
                    v-model="fab"
                    color="blue darken-2"
                    dark
                    fab
                    style="margin-left: 180px;"
                >
                    <v-icon>
                        {{ fab? 'mdi-close': 'mdi-microsoft-windows' }}
                    </v-icon>
                </v-btn>
            </template>

            <v-card tile>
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
            <!-- <v-btn
                fab
                dark
                small
                color="green"
            >
                <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
                fab
                dark
                small
                color="indigo"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-btn
                fab
                dark
                small
                color="red"
            >
                <v-icon>mdi-delete</v-icon>
            </v-btn> -->
        </v-speed-dial>
    </div>
</template>

<script>
import { mapState } from 'vuex'
import InfoGeneral from '@moduleEmer/components/Atencion/InfoGeneral.vue'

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
            menu: null,
            menus: [
                { text: 'FILIACION', path: 'emer.atencion.filiacion', icon: 'mdi-information-outline' },
                // { text: 'ADMISION', path: 'emer.atencion.admision', icon: 'mdi-file' },
                { text: 'TRIAJE', path: 'emer.atencion.triaje', icon: 'mdi-stethoscope' },
                { text: 'CONSULTA RAPIDA', path: 'emer.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                // { text: 'DIAGNOSTICOS', path: 'emer.atencion.diagnosticos', icon: 'mdi-file' },
                // { text: 'MEDICAMENTOS', path: 'emer.atencion.receta-farms', icon: 'mdi-pill' },
                // { text: 'SOLICITUDES', path: 'emer.atencion.receta-servs', icon: 'mdi-file-move-outline' },
                { text: 'EVOLUCION', path: 'emer.atencion.evoluciones', icon: 'mdi-chart-line-variant' },
                { text: 'DERIVACION', path: 'emer.atencion.derivacion', icon: 'mdi-swap-horizontal' },
                // { text: 'ENFERMERIA', path: 'emer.atencion.enfermeria', icon: 'mdi-bed' },
                // { text: 'INTERCONSULTAS', path: 'emer.atencion.interconsultas', icon: 'mdi-handshake' },
            ],
            selectedItem: null,
        }
    },

    computed: {
        ...mapState({
            IdAtencion: (state) => state.emergencia.atencion.IdAtencion,
            estancias: (state) => state.emergencia.atencion.estancias,
        }),
    }
}
</script>

<style>

</style>

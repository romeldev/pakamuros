<template>
    <v-card flat>
        <v-card-subtitle class="externa white--text" dark>
            <v-row no-gutters>
                <v-col cols="12">
                     <v-chip class="mr-3" small
                        color="white"
                        label
                        title="cuenta"
                    >
                        <v-icon left>
                            mdi-cash
                        </v-icon>
                        <b>{{atencion.IdCuenta}}</b>
                    </v-chip>

                    <v-icon dark>{{ paciente.IdTipoSexo==1? 'mdi-face-man': 'mdi-face-woman' }}</v-icon>

                    <span class="mr-3">{{ `${apellidosNombres} - ${atencion.EdadText}` }}</span>

                    <span class="mr-3">({{atencion.TipoFinanciamiento }})</span>

                    <span>({{atencion.ServicioIngreso }})</span>

                </v-col>
            </v-row>
        </v-card-subtitle>

        <TriajeCe :triaje="atencion.Triaje" />

        <v-bottom-navigation dense
            :value="btnNav"
            color="primary"
        >
            <template v-for="(menu, key ) in menus">

                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`"
                    :to="{name: menu.path }"
                >
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn
                            v-bind="attrs"
                            v-on="on"
                            :to="{name: menu.path }"
                        >
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{menu.text}}</span>
                </v-tooltip>


            </template>

        </v-bottom-navigation>

        <v-card-text class="pt-3 px-3">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import InfoLine from './InfoLine.vue'
import TriajeCe from './TriajeCe.vue'

export default {
    components: {
        InfoLine,
        TriajeCe,
    },
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,


            menus: [
                { text: 'Filiacíon', path: 'externa.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Consulta', path: 'externa.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'Ordenes/Solicitudes', path: 'externa.atencion.ordenes', icon: 'mdi-file-sign' },
                // { text: 'Procedimientos', path: 'externa.atencion.procedimientos', icon: 'mdi-hammer-screwdriver' },
                { text: 'Alta', path: 'externa.atencion.alta', icon: 'mdi-door-open' },
            ],
        }
    },

    methods: {

    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            paciente: (state) => state.externa.atencion.paciente,
        }),


        apellidosNombres() {
            let text = this.paciente.ApellidoPaterno
            if(this.paciente.ApellidoMaterno) {
                text += ` ${this.paciente.ApellidoMaterno}`
            }
            if(this.paciente.PrimerNombre) {
                text += ` ${this.paciente.PrimerNombre}`
            }
            if(this.paciente.SegundoNombre) {
                text += ` ${this.paciente.SegundoNombre}`
            }
            return text
        },
    },
    watch: {
        group () {
            this.drawer = false
        },
    },
}
</script>

<style>
    .max-heigth {
        height: calc(100vh - 80px);
    }

    .max-heigth-scroll {
        height: calc(100vh - 80px - 64px - 50px);
        overflow-y: scroll;
    }
</style>

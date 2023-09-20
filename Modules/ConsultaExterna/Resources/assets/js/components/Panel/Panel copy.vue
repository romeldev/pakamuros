<template>
    <v-card flat>
        <v-card-subtitle class="externa white--text" dark>
            <v-row no-gutters>
                <v-col cols="12" class="d-flex">

                     <v-chip class="mr-3"
                        color="white"
                        label
                        title="cuenta"
                    >
                        <v-icon left>
                            mdi-file-account
                        </v-icon>
                        {{atencion.IdCuenta}}
                    </v-chip>

                    <span class="pt-1">
                        <b>{{ menu.text }}</b>
                    </span>
                    <v-spacer/>


                    <v-btn icon dark
                        v-for="(menu, key) in menus"
                        :key="key"
                        :to="{name: menu.path }"
                        router
                        :title="menu.text"
                    >
                        <v-icon >{{menu.icon}}</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <InfoLine
                        :atencion="atencion"
                        :paciente="paciente"
                    />

                    
                </v-col>
            </v-row>
        </v-card-subtitle>

        <v-bottom-navigation dense
            :value="btnNav"
            color="primary"
        >
            <template v-for="(menu, key ) in menus2">

                <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`">
                    <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.text }}</span>
                    <v-icon>{{ menu.icon }}</v-icon>
                </v-btn>

                <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn
                            v-bind="attrs"
                            v-on="on"
                        >
                            <v-icon>{{ menu.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{menu.text}}</span>
                </v-tooltip>
                
                
            </template>

        </v-bottom-navigation>

        <v-card-text class="pt-3 px-0">
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import InfoLine from './InfoLine.vue'

export default {
    components: {
        InfoLine,
    },
    data() {
        return {
            btnNav: null,
            drawer: false,
            group: null,


            menus2: [
                { text: 'Filiacíon', path: 'externa.atencion.filiacion', icon: 'mdi-card-account-details-outline' },
                { text: 'Consulta', path: 'externa.atencion.consulta', icon: 'mdi-clipboard-text-outline' },
                { text: 'Ordenes/Solicitudes', path: 'externa.atencion.ordenes', icon: 'mdi-file-sign' },
                { text: 'Procedimientos', path: 'externa.atencion.procedimientos', icon: 'mdi-hammer-screwdriver' },
                { text: 'Interconsultas', path: 'externa.atencion.interconsultas', icon: 'mdi-handshake' },
                { text: 'Destino de atención', path: 'externa.atencion.destino', icon: 'mdi-door-open' },
            ],

            menus: [
                { text: 'FILIACIÓN', path: 'externa.atencion.filiacion', icon: 'mdi-information-outline' },
                // { text: 'ANAM/EX.FISICO', path: 'externa.atencion.consulta', icon: 'mdi-clipboard-edit-outline' },
                { text: 'DIAGNOSTICOS', path: 'externa.atencion.diagnosticos', icon: 'mdi-emoticon-sick-outline' },
                { text: 'RECETAS', path: 'externa.atencion.recetas', icon: 'mdi-pill' },
                { text: 'SOLICITUDES', path: 'externa.atencion.solicitudes', icon: 'mdi-ab-testing' },
                { text: 'INTERCONSULTAS', path: 'externa.atencion.interconsultas', icon: 'mdi-handshake' },
                { text: 'TERAPIAS', path: 'externa.atencion.terapias', icon: 'mdi-gymnastics' },
            ],
        }
    },

    methods: {

    },

    computed: {
        menu() {
            return this.menus.find(x => x.path == this.$route.name) || {}
        },

        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            paciente: (state) => state.externa.atencion.paciente,
        }),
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

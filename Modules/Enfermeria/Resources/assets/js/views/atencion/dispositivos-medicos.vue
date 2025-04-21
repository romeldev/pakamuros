<template>
    <v-row>
        <v-col cols="3">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>mdi-chart-line-variant</v-icon>
                    <span>EVOLUCIONES</span>
                    <v-spacer></v-spacer>
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>

                <v-list dense class="pa-0 overflow-y-auto" :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '35vh' : '50vh' }">
                    <v-expansion-panels flat v-model="expanded">
                        <template v-for="estancia in items">
                        <v-expansion-panel :key="`panel-${estancia.IdEstancia}`">
                            <v-expansion-panel-header class="py-0 px-0">
                            <v-subheader class="pl-0 d-flex align-center">
                                <v-icon small class="mr-2"></v-icon>
                                <b>{{ estancia.Servicio }}</b>
                            </v-subheader>
                            </v-expansion-panel-header>
                            <v-expansion-panel-content class="pt-0">
                            <v-list-item-group v-model="IdEvolucion" active-class="primary lighten-4">
                                <template v-for="evolucion in estancia.evoluciones">
                                    <v-card :key="`card-${evolucion.IdEvolucion}`" tile flat>
                                        <v-list-item
                                            :key="evolucion.IdEvolucion"
                                            :value="evolucion.IdEvolucion"
                                            style="text-decoration: none;"
                                        >
                                            <v-list-item-content>
                                                <v-list-item-title class="d-flex">
                                                    {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm') }}
                                                    <v-spacer></v-spacer>
                                                </v-list-item-title>
                                                <v-list-item-subtitle class="text--primary">
                                                    ID: {{ evolucion.IdEvolucion }}
                                                </v-list-item-subtitle>
                                                <v-list-item-subtitle>
                                                    {{ evolucion.Medico }}
                                                </v-list-item-subtitle>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </v-card>
                                    <v-divider :key="`div2-${evolucion.IdEvolucion}`" class="ma-0"></v-divider>
                                </template>
                            </v-list-item-group>
                            </v-expansion-panel-content>
                        </v-expansion-panel>
                        </template>
                    </v-expansion-panels>
                </v-list>

                <!-- <v-list dense class="pa-0">
                    <v-list-item-group v-model="IdEvolucion" active-class="primary lighten-4">
                        <template v-for="estancia in items">
                        <v-subheader :key="`panel-${estancia.IdEstancia}`">
                            {{ estancia.Servicio }}
                        </v-subheader>
                        <v-divider :key="`divider-${estancia.IdEstancia}-${estancia.Secuencia}`" class="ma-0"></v-divider>

                        <template v-for="evolucion in estancia.evoluciones">
                            <v-card :key="`card-${evolucion.IdEvolucion}`" tile flat>
                            <v-list-item
                                :key="evolucion.IdEvolucion"
                                :value="evolucion.IdEvolucion"
                                style="text-decoration: none;"
                            >
                                <v-list-item-content>
                                <v-list-item-title class="d-flex">
                                    {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm') }}
                                    <v-spacer></v-spacer>
                                </v-list-item-title>
                                <v-list-item-subtitle class="text--primary">
                                    ID: {{ evolucion.IdEvolucion }}
                                </v-list-item-subtitle>
                                <v-list-item-subtitle>
                                    {{ evolucion.Medico }}
                                </v-list-item-subtitle>
                                </v-list-item-content>
                            </v-list-item>
                            </v-card>
                            <v-divider :key="`div2-${evolucion.IdEvolucion}`" class="ma-0"></v-divider>
                        </template>
                        </template>
                    </v-list-item-group>
                </v-list> -->
            </v-card>
        </v-col>

        <!-- actions and content -->
        <v-col cols="9">
            <v-row>
                <v-col cols="12">
                    <Recetas ref="Recetas"
                        :atencion="atencion"
                        :diagnosticos="diagnosticos"
                        :IdMedico="evolucion.IdMedico"
                        :IdServicio="evolucion.IdServicio"

                        :items="recetasFarm"
                        :loading="loading"

                        :IdEvolucion="evolucion.IdEvolucion"

                        :readMode="!readMode"
                        :evoluciones="[]"
                        :IdTipoRecetaAtencion="4"
                        :title="title"
                    />
                </v-col>
            </v-row>
        </v-col>
    </v-row>
</template>

<script>
import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        Recetas
    },

    data(){
        return {
            title: 'SOLICITUD DE DISPOSITIVOS MÉDICOS',
            loading: false,
            btnNav: null,
            IdEvolucion: null,

            DISPOSITIVOSMEDICOS: 4,
            expanded: null,
            
        }
    },

    mounted(){
        this.IdEvolucion = this.evolucionActual.IdEvolucion        
        const index = this.estancias.findIndex(estancia => estancia.IdEstancia == this.estanciaActual.IdEstancia)        
        this.expanded =   index   
    
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
            evoluciones: (state) => state.enfermeria.atencion.atencion.Evoluciones,
            estancias: (state) => state.enfermeria.atencion.atencion.Estancias,
            servicios: (state) => state.repo.maestras.servicios,
            
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        recetasFarm() {
            return this.evolucion.RecetasFarm || []
        },

        ...mapGetters({
            evolucionActual: 'enfermeria/atencion/GET_EVOLUCION_ACTUAL',
            estanciaActual: 'enfermeria/atencion/GET_ESTANCIA_ACTUAL',
        }),

        items() {

            return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia && x.IdAtencion == estancia.IdAtencion)
                }
            })

        },

        readMode(){
            if( this.atencion.TieneAlta)return false
            if(this.items.find(estancia => estancia.IdEstancia == this.estanciaActual.IdEstancia).evoluciones.length == 0) return false
            return this.IdEvolucion == this.evolucionActual.IdEvolucion
        },

    },

    methods:{

    }
}
</script>

<style scoped>
.v-expansion-panel-header {
    min-height: 34px;
}
::v-deep .v-expansion-panel-content__wrap {
    padding: 0px !important;
}

</style>

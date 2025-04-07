<template>

    <v-card flat>
        <div class="text-center">
            <v-btn-toggle dense
                borderless
                v-model="tab"
            >   
                <v-btn value="procesamientos" :color="tab === 'procesamientos' ? '#9e5c25' : ''" :style="{ color: tab === 'procesamientos' ? 'white' : 'black' }">
                    <!-- <v-icon :style="{ color: tab === 'procesamientos' ? 'white' : 'black' }">img-ce</v-icon> -->
                    <v-avatar size="24" tile class="elevation-4 mr-1 rounded">
                                <img src="/anato/macro.png">
                            </v-avatar>
                    <span class="hidden-xs-only">MACROSCOPÍA</span>
                </v-btn>
                <v-btn value="subprocesos" :color="tab === 'subprocesos' ? '#168681' : ''" :style="{ color: tab === 'subprocesos' ? 'white' : 'black' }">
                    <!-- <v-icon :style="{ color: tab === 'subprocesos' ? 'white' : 'black' }">mdi-file-document-arrow-right</v-icon> -->
                    <v-avatar size="24" tile class="elevation-4 mr-1 rounded">
                                <img src="/anato/subproceso.png">
                            </v-avatar>
                    <span class="hidden-xs-only">SUBPROCESOS</span>
                </v-btn>
                <v-btn value="procesamientosmicro" :color="tab === 'procesamientosmicro' ? '#df61e1' : ''" :style="{ color: tab === 'procesamientosmicro' ? 'white' : 'black' }">
                    <!-- <v-icon :style="{ color: tab === 'procesamientosmicro' ? 'white' : 'black' }">mdi-file-sign</v-icon> -->
                    <v-avatar size="24" tile class="elevation-4 mr-1 rounded">
                                <img src="/anato/micro.png">
                            </v-avatar>
                    <span class="hidden-xs-only">MICROSCOPÍA</span>
                </v-btn>

            </v-btn-toggle>

        </div>
        <div class="mt-3">
            <Subprocesos v-show="tab === 'subprocesos'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />

            <Procesamientos v-show="tab === 'procesamientos'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <ProcesamientosMicro v-show="tab === 'procesamientosmicro'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
        </div>
    </v-card>
</template>

<script>
import Subprocesos from '../../components/Subprocesos/Index.vue'
import Procesamientos from '../../components/ProcesamientosMacro/Index.vue'
import ProcesamientosMicro from '../../components/ProcesamientosMicro/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        Subprocesos,
        Procesamientos,
        ProcesamientosMicro,
    },
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            tab: 'procesamientos',
            estanciasX : [],
        }
    },
     computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,
            estancia: (state) => state.anatopatologia.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.anatopatologia.atencion.atencion.Estancias,
            emerHosp: (state) => state.anatopatologia.atencion.atencion.EmerHosp,
        }),

        _estancias(){
            if(this.emerHosp){
                //this.estanciasCopy.push(...this.emerHosp.Estancias.filter( item => !estancias.includes(item)))
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia)
            }
            return this.estanciasX.filter(estancia => estancia.TieneSignos > 0)
        }
    },

}
</script>

<style>

</style>

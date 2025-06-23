<template>

    <v-card flat class="mt-n4 mx-0 px-0" style="width: 100%">
        <div class="full-width-bottom-nav">
            <v-bottom-navigation v-model="tab" color="primary" class="elevation-2 mx-0 px-0">
            <template v-for="(item, index) in filteredNavigationItems">
                <!-- Versión móvil con tooltip -->
                <v-tooltip v-if="$vuetify.breakpoint.smAndDown" :key="`mobile-${index}`" bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn 
                            :value="item.value"
                            v-bind="attrs"
                            v-on="on"
                            style="min-width: 40px; max-width: 60px;"
                            :input-value="tab === item.value"
                        >
                            <v-icon>{{ item.icon }}</v-icon>
                        </v-btn>
                    </template>
                    <span>{{ item.text }}</span>
                </v-tooltip>

                <!-- Versión desktop completa -->
                <v-btn 
                    v-else style="max-width: 120px;"
                    :key="`desktop-${index}`"
                    :value="item.value"
                    :input-value="tab === item.value"
                >
                    <span>{{ item.text }}</span>
                    <v-icon>{{ item.icon }}</v-icon>
                </v-btn>
            </template>
        </v-bottom-navigation>
        </div>
        <div class="mt-3 pl-3 pr-3">
            <Filiacion v-if="tab === 'filiacion'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <Solicitudes v-show="tab === 'solicitudes'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />

            <Procesamientos v-show="tab === 'procesamientos'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <Resultados v-show="tab === 'resultados'"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
            />
            <template v-if="atencion.ServicioEsAP == 1">
                <Procedimientos v-show="tab === 'procedimientos'"
                    :IdAtencion="atencion.IdAtencion"
                    :Atencion="atencion"
                />
                <Egreso v-show="tab === 'egreso'"
                    :IdAtencion="atencion.IdAtencion"
                    :Atencion="atencion"
                />
            </template>
        </div>
    </v-card>
</template>

<script>
import Filiacion from './filiacion.vue'
import Solicitudes from '../../components/Solicitudes/Index.vue'
import Procesamientos from './procesamientos.vue'
import Resultados from '../../components/Resultados/Index.vue'
import Procedimientos from './procedimientos.vue'
import Egreso from './egreso.vue'

import {mapState} from 'vuex'

export default {
    components: {
        Filiacion,
        Solicitudes,
        Procesamientos,
        Resultados,
        Procedimientos,
        Egreso
    },

    data() {
        return {
            tab: 'filiacion',
            navigationItems: [
                {
                    text: 'Filiación',
                    icon: 'mdi-account-file-text',
                    value: 'filiacion'
                },
                {
                    text: 'Solicitudes',
                    icon: 'mdi-file-document-arrow-right',
                    value: 'solicitudes'
                },
                {
                    text: 'Procesamientos',
                    icon: 'mdi-content-cut',
                    value: 'procesamientos'
                },
                {
                    text: 'Resultados',
                    icon: 'mdi-file-sign',
                    value: 'resultados'
                },
                {
                    text: 'Procedimientos',
                    icon: 'mdi-tools',
                    value: 'procedimientos',
                    show: () => this.atencion.ServicioEsAP == 1
                },
                {
                    text: 'Egreso',
                    icon: 'mdi-door-open',
                    value: 'egreso',
                    show: () => this.atencion.ServicioEsAP == 1
                }
            ],
            estanciasX : [],
        }
    },

    mounted(){
        this.estanciasX = structuredClone(this.estancias)

        // Eliminar padding del contenedor padre
        const parent = this.$el.closest('.v-card__text');
        if (parent) {
            parent.style.paddingLeft = '0';
            parent.style.paddingRight = '0';
        }
        
        // Forzar ancho completo
        this.$nextTick(() => {
            const nav = this.$el.querySelector('.v-bottom-navigation');
            if (nav) {
            nav.style.width = '100vw';
            nav.style.marginLeft = 'calc(-50vw + 50%)';
            }
        });
        },

    computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,
            esAnato: (state) => state.anatopatologia.atencion.atencion.ServicioEsAP,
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
        },
        filteredNavigationItems() {
            return this.navigationItems.filter(item => {
                // Si no tiene condición, siempre se muestra
                if (!item.show) return true;
                // Si tiene condición, evalúa si debe mostrarse
                return item.show();
            });
        },
    },
    methods: {
        // irAEgreso() {
        //     // Navegar a la ruta de egreso con el ID de atención
        //     this.$router.push(`/spa/externa/atencion/${this.atencion.IdAtencion}/procedimientos`);
            
        //     // Opcional: Cambiar la pestaña activa
        //     this.tab = 'egreso';
        // }
    }

}
</script>

<style scoped>

</style>

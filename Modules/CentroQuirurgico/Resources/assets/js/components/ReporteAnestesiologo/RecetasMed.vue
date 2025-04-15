<template>

    <div>
        <v-btn icon small @click="open()" title="Historial">
            <v-icon color="#000000" left>mdi-pill</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" max-width="40vw" max-height="40vh" persistent>
            <v-card>
                <v-card-title>
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>

                <v-card-text class="pt-3 pa-0">

                    <!-- Contenido de las pestañas -->
                    <v-tabs-items v-model="tab">
                        <!-- Contenido Tab 1: Resumen -->
                        <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12 ">
                                        <Recetas ref="Recetas" :form="form" :IdCuenta="atencion.IdCuenta" :readonly="readonly" :atencion="atencion"
                                            :diagnosticos="diagnosticos" :IdMedico="atencion.IdMedicoIngreso"
                                            :IdServicio="atencion.IdServicioIngreso" :items="recetasFarm"
                                            :IdFarmacia="8"
                                           />
                                            <!--   :IdFarmacia="_IdFarmacia" /> -->

                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item>
                    </v-tabs-items>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
import Recetas from  '../../views/atencion/recetas.vue'
//import Recetas from '@moduleCE/components/Receta/Index.vue'
//import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'



export default {
    props: {
    IdCuenta: {
      type: [String, Number],
      required: true,
    },
  },
    components: {
        Recetas,
   },
    data() {
        return {
            icon: 'mdi-pill',
            title: 'HISTORIAL RECETAS',
            dialog: false,
            saving: false,
            loading: false,
           // apiResource: '/cqx/signos-vitales',
            estanciasX: [],
            pdfUrl: null,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            isLoadingPdf: true,
            readonly: false, // o true dependiendo de tu lógica
            recetasFarm: [],  // se agrgo
            IdFarmacia: null, 

            //  apiResource: '/enfermeria/signos-vitales',
            form: new Form({
                IdAtencion: null,
              
            }),


            index: null,
            action: null,
            loadedData: false,

            ingreso: {},

        }
    },
    mounted() {
      
       

    },

    computed: {
        ...mapState({
      
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.paciente,
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.cqx.atencion.evoluciones,

        }),
        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },
    },
    methods: {
        open(params = {}) {
            const { action = 'create', item = null, index = null, ingreso } = params //Falta colocar la variable ingreso
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.ingreso = ingreso
           // this.obtenerSignosVitales()
            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
            } else {
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },
        

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

   
    }
    
}
</script>

<style></style>

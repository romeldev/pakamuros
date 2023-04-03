<template>
    <v-card outlined :loading="loading">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{title}}
            <v-spacer></v-spacer>
            <v-btn icon small @click="clickNew">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-list dense  class="pa-0">
            <v-list-item-group
                v-model="evolucion"
                active-class="pink--text"
                @change="changeSelect"
                :mandatory="false"
            >
                <template v-for="estancia in items">
                    <v-subheader :key="estancia.Secuencia">{{ estancia.Servicio }}</v-subheader>
                    <v-divider :key="`divider-${estancia.Secuencia}`" class="ma-0"></v-divider>

                    <template v-for="evolucion in estancia.evoluciones">
                        <v-list-item :key="evolucion.IdEvolucion" :value="evolucion">
                            <v-list-item-content>
                                <v-list-item-title>
                                    {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm') }}
                                </v-list-item-title>
                                <v-list-item-subtitle class="text--primary">
                                    IdEvolucion: {{ evolucion.IdEvolucion }}
                                </v-list-item-subtitle>
                                <v-list-item-subtitle>
                                    {{ evolucion.Medico }}
                                </v-list-item-subtitle>
                            </v-list-item-content>
                        </v-list-item>
                        <v-divider :key="`div2-${evolucion.IdEvolucion}`" class="ma-0"></v-divider>
                    </template>
                </template>
            </v-list-item-group>
        </v-list>

        <!-- <v-card-text>
            <h3>Evolucion actual</h3>
            <pre>
                {{ evolucionActual }}
            </pre>

            <h3>Evolucion</h3>
            <pre>
                {{ evolucion }}
            </pre>
        </v-card-text> -->
    </v-card>
</template>

<script>
import {mapState, mapGetters} from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number},
    },

    data() {
        return {
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCIONES',
            loading: false,
            evolucion: null,
        }
    },

    computed: {
        ...mapState({
            evoluciones: state => state.emergencia.atencion.atencion.Evoluciones,

            estancias: state => state.emergencia.atencion.atencion.Estancias,
        }),

        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        items() {
            return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia)
                }
            })
        }
    },

    mounted() {
        // console.log('evolucionActual', this.evolucionActual)
        // console.log('evoluciones', this.evoluciones)
        // console.log('estancias', this.estancias)
        // console.log('items', this.items)

        //seleccionar el primer item si existe

        if(this.estancias.length){
            this.evolucion = this.evoluciones[0]
            this.changeSelect()
        }
    },

    methods: {
        async changeSelect(e) {
            if(!this.evolucion){
                this.$emit('unselect')
                return
            }

            if(this.evolucionActual.IdEvolucion==this.evolucion.IdEvolucion){
                this.$emit('click:crud', {action: 'edit', item: this.evolucion})
            }else{
                // this.$emit('click:crud', {action: 'edit', item: this.evolucion})
                this.$emit('click:crud', {action: 'show', item: this.evolucion})
            }
        },

        clickNew() {
            this.evolucion = null
            this.$emit('click:crud', {action: 'create', item: null})
        },

        async getEvolucion(){
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/evoluciones/${this.evolucion.IdEvolucion}`)
                this.estancias = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar los datos de la evolución')
            } finally {
                this.loading = false
            }
        },


        selectEvolucion(evolucion=null){
            if(evolucion) {
                this.evolucion = this.evoluciones.find(x => x.IdEvolucion == evolucion.IdEvolucion)
            }else {
                this.evolucion = null
            }
        }
    },

}
</script>

<style>

</style>

<template>
    <v-card outlined :loading="loading">
        <!-- EA: {{evolucionActual.IdEvolucion}} -->
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>

            <b class="pt-1">
                {{ title }}

                <v-chip small dark close
                    color="purple lighten-2"
                    class="ml-3"
                    v-if="IdEvolucionSelected"
                    @click:close="unselect()"
                >
                    {{ IdEvolucionSelected }}
                </v-chip>
            </b>
            <!-- <v-btn icon small @click="getData()" class="ml-3">
                <v-icon small>mdi-reload</v-icon>
            </v-btn> -->

            <v-spacer></v-spacer>
            <v-btn color="primary" x-small rounded
                @click="clickCrud()"
            >
                <v-icon left>mdi-plus</v-icon>
                Nueva
            </v-btn>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>

        <v-card-text class="pa-0 pr-3">
            <v-timeline align-top dense>
                <v-timeline-item small
                    v-for="(evolucion, key) in items"
                    :key="key"


                    :color="evolucion.IdEvolucion == IdEvolucionSelected? 'purple lighten-2': 'grey lighten-1'"
                >
                    <v-card outlined>

                         <!-- <v-card-title color="purple lighten-2">
                                Title 2
                            <v-icon
                                dark
                                size="42"
                            >
                                mdi-home-outline
                            </v-icon>
                        </v-card-title> -->

                        <v-card-subtitle class="d-flex py-2" dark
                            :class="evolucion.IdEvolucion == IdEvolucionSelected? 'purple lighten-2 white--text': ''"
                        >
                            <b class="pt-1">
                                {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                            </b>
                            <v-spacer></v-spacer>
                            <v-btn icon small class="pt-1"
                                :class="evolucion.IdEvolucion == IdEvolucionSelected? 'white--text': ''"

                                v-if="evolucion.IdEvolucion==evolucionActual.IdEvolucion"
                                @click="$emit('click:crud', {action: 'edit', item: evolucion, index: key})"
                            >
                                <v-icon small>mdi-pencil</v-icon>
                            </v-btn>

                            <v-btn icon small  class="pt-1"
                                :class="evolucion.IdEvolucion == IdEvolucionSelected? 'white--text': ''"
                                v-else
                                @click="$emit('click:crud', {action: 'show', item: evolucion, index: key})"
                            >
                                <v-icon small>mdi-eye</v-icon>
                            </v-btn>

                        </v-card-subtitle>


                        <v-card-text class="pt-0">
                            <v-row no-gutters>
                                <v-col cols="12">
                                    {{ evolucion.Servicio }}
                                </v-col>
                                <v-col cols="12">
                                    {{ evolucion.Medico }}
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-timeline-item>
            </v-timeline>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        loading: { type: Boolean },
        evolucionActual: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCIONES',

            IdEvolucionSelected: null,
        }
    },

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.evolucion.evoluciones,
        }),

        items() {
            return this.evoluciones
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {

            if(action=='create'){
                this.IdEvolucionSelected = null
            }

            this.$emit('click:crud', {action, item, index})
        },

        unselect() {
            this.IdEvolucionSelected = null
            this.$emit('unselected')
        },

        onSelected(item=null, index=null) {
            this.IdEvolucionSelected = item.IdEvolucion
            this.$emit('selected', {item, index})
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.evoluciones.findIndex(x => x.IdEvolucion==item.IdEvolucion)
                this.evoluciones.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.evoluciones.findIndex(x => x.IdEvolucion==item.IdEvolucion)
                this.evoluciones.splice(index, 1)
            }else{
                this.evoluciones.unshift(item)
            }
        },
    }
}
</script>

<style>

</style>

<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pa-0">
                <v-timeline align-top dense>
                    <v-timeline-item>
                        Prueba
                    </v-timeline-item>
                    <!--v-timeline-item
                        v-for="(evolucion, key) in evoluciones" :key="key"
                        :color="evolucion.IdEvolucion==IdEvolucion? 'purple lighten-3': 'teal lighten-3'"
                        small
                    >
                        <v-row class="pt-1">
                            <v-col cols="12" sm="3">
                                <strong>
                                    {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                                </strong>
                            </v-col>
                            <v-col cols="12" sm="9">
                                <strong>{{ evolucion.Medico }}</strong>
                                <v-chip small dark
                                    color="purple lighten-3"
                                    v-if="evolucion.IdEvolucion==IdEvolucion"
                                >actual</v-chip>
                                <ol>
                                    <li
                                        v-for="(text, key) in getItems(evolucion.Prescripcion)" :key="key"
                                        v-html="text"
                                    ></li>
                                </ol>
                            </v-col>
                        </v-row>
                    </v-timeline-item-->
                </v-timeline>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        evoluciones: { type: Array, default: () => [] },
        IdEvolucion: { type: Number },
    },

    data(){

        return {
            dialog : false,
        }

    },

    methods: {
        getItems(text) {
            if( text == null ) return [];

            return text.split("\n")
        }

    }
}
</script>

<style>

</style>

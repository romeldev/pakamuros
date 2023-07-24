<template>
    <v-card>
        <!-- <pre>{{ items }}</pre> -->
        <v-list>
            <v-list-group
                v-for="(item, key) in items"
                :key="key"
                v-model="item.active"
                :prepend-icon="item.action"
                no-action
            >
                <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title>{{ item.Servicio }}</v-list-item-title>
                    </v-list-item-content>
                </template>

                <v-list-item
                    v-for="evolucion in item.evoluciones"
                    :key="evolucion.IdEvolucion"
                    router
                    exact
                    :to="{ name: 'evolucion.consulta', params: { id: evolucion.IdEvolucion } }"
                >
                    <v-list-item-content>
                        <v-list-item-title>
                            {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                        </v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list-group>
        </v-list>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            buttons: [
                { text: 'Atencion', href: 'tab-datos', icon: 'mdi-information' },
                { text: 'Diagnosticos', href: 'tab-diagnosticos', icon: 'mdi-emoticon-sick-outline' },
                { text: 'Prescripcion', href: 'tab-prescripciones', icon: 'mdi-prescription' },
                // { text: 'Dietas', href: 'tab-dietas', icon: 'mdi-food' },
                { text: 'Medicamentos', href: 'tab-medicamentos', icon: 'mdi-pill' },
                { text: 'Apoyo Diagnostico', href: 'tab-procedimientos', icon: 'mdi-water' },
                { text: 'Interconsultas', href: 'tab-interconsultas', icon: 'mdi-handshake' },
            ],
        }
    },

    computed: {
       ...mapState({
            evoluciones: state => state.emergencia.atencion.atencion.Evoluciones,
            estancias: state => state.emergencia.atencion.atencion.Estancias,
        }),

        items() {
            return this.estancias.map(estancia => {
                return {
                    ...estancia,
                    evoluciones: this.evoluciones.filter(x => x.SecuenciaEstancia == estancia.Secuencia)
                }
            })
        },


    },

    methods: {

    },
}
</script>

<template>
    <v-row no-gutters>
        <v-col cols="12">
            <v-select dense solo clearable
                item-value="IdEvolucion"
                item-text="Fecha"
                :items="evoluciones"
                label="Evolucion"
                v-model="evolucion"
                hide-details="auto"
                @change="changeEvolucion"
                return-object
                append-outer-icon="mdi-plus"
                @click:append-outer="onNewEvolucion()"
            >
                <template v-slot:selection="{item}">
                    <v-icon> mdi-calendar</v-icon>
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm a') }} - {{item.Medico}}
                </template>
                <template v-slot:item="{item}">
                    <v-list-item-content>
                        <v-list-item-title>{{ item.Fecha | moment('DD/MM/YYYY HH:mm a') }}</v-list-item-title>
                        <v-list-item-subtitle>{{ item.Servicio }}</v-list-item-subtitle>
                        <v-list-item-subtitle>{{ item.Medico }}</v-list-item-subtitle>
                    </v-list-item-content>
                </template>
            </v-select>
        </v-col>

        <v-col cols="12">
            <v-btn-toggle dense class="mt-2"
                v-model="tabIndex"
                mandatory
            >
                <v-btn
                    v-for="(item, key) in buttons"
                    :key="key"
                    :title="item.text"
                >
                    <v-icon>{{ item.icon }}</v-icon>
                </v-btn>
            </v-btn-toggle>
            {{tab}} | {{ evolucion? evolucion.IdEvolucion : 'null' }}
        </v-col>
    </v-row>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {
    data() {
        return {
            buttons: [
                { text: 'Atencion', href: 'tab-datos', icon: 'mdi-information' },
                { text: 'Diagnosticos', href: 'tab-diagnosticos', icon: 'mdi-emoticon-sick-outline' },
                { text: 'Prescripcion', href: 'tab-prescripciones', icon: 'mdi-prescription' },
                { text: 'Dietas', href: 'tab-dietas', icon: 'mdi-food' },
                { text: 'Medicamentos', href: 'tab-medicamentos', icon: 'mdi-pill' },
                { text: 'Apoyo Diagnostico', href: 'tab-procedimientos', icon: 'mdi-ab-testing' },
                { text: 'Interconsultas', href: 'tab-interconsultas', icon: 'mdi-handshake' },
            ],
        }
    },

    computed: {
        ...mapState({
            evoluciones: (state) => state.emergencia.evolucion.evoluciones,
            tab: (state) => state.emergencia.evolucion.tab,
        }),

        tabIndex: {
            get() {
                return this.buttons.findIndex((item) => item.href === this.tab)
            },
            set(value) {
                this.$store.commit('emergencia/evolucion/SET_TAB', this.buttons[value].href)
            }
        },

        evolucion: {
            get() {
                return this.$store.state.emergencia.evolucion.evolucion
            },
            set(value) {
                this.$store.commit('emergencia/evolucion/SET_EVOLUCION', value)
            }
        },


    },

    watch: {
        evolucion: {
            handler(value) {
                console.log('evolucion', value)
            },
            deep: true,
        },
    },

    methods: {
        changeEvolucion(evolucion) {
            this.$store.commit('emergencia/evolucion/SET_EVOLUCION', evolucion)
        },

        onNewEvolucion() {
            this.$store.commit('emergencia/evolucion/SET_EMIT_ACTION', 'create')
        },
    },
}
</script>

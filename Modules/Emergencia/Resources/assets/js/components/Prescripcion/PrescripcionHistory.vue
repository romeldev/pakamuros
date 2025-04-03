<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>mdi-history</v-icon>
            HISTORIAL
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pt-0 overflow-y-auto" style="max-height: 55vh;">
            <v-timeline align-top dense ref="timelineRef" class="ml-n6">
                <v-timeline-item
                    v-for="(evolucion, index) in evoluciones" :key="index" :id="`evolucion-${evolucion.IdEvolucion}`"
                                                                        :ref="`item-${evolucion.IdEvolucion}`"
                    :color="evolucion.IdEvolucion==IdEvolucion? 'purple lighten-3': 'teal lighten-3'"
                    small
                >
                    <v-row>
                        <v-col cols="12" sm="12" class="ml-n4">
                            <strong>
                                {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                            </strong>
                        </v-col>
                        <v-col cols="12" sm="12" class="mt-n6 ml-n4">
                            <strong>{{ evolucion.Medico }}</strong>
                            <v-chip small dark
                                color="purple lighten-3"
                                v-if="evolucion.IdEvolucion==IdEvolucion"
                            >Actual</v-chip>
                            <ol>
                                <li
                                    v-for="(text, key) in getItems(evolucion.Prescripcion)" :key="key"
                                    v-html="text"
                                ></li>
                            </ol>
                        </v-col>
                    </v-row>
                </v-timeline-item>
            </v-timeline>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        evoluciones: { type: Array, default: () => [] },
        IdEvolucion: { type: Number },
    },
    watch: {
        IdEvolucion(newVal) {
        this.$nextTick(() => {
            this.scrollToEvolucion(newVal);
        });
        }
    },
    methods: {
        getItems(text) {
            if( text == null ) return [];

            return text.split("\n")
        },
        scrollToEvolucion(idEvolucion) {
        const element = document.getElementById(`evolucion-${idEvolucion}`);
        if (element) {
            element.scrollIntoView({
            behavior: 'smooth',
            block: 'start' // Centra verticalmente en el viewport
            });
            
            // Opcional: Destacar con animación
            element.classList.add('highlight-pulse');
            setTimeout(() => {
            element.classList.remove('highlight-pulse');
            }, 1500);
        }
        }
    }
}
</script>

<style scoped>
.highlight-pulse {
  animation: pulse 1.5s ease-in-out;
}
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(156, 39, 176, 0.3); }
  50% { box-shadow: 0 0 0 10px rgba(156, 39, 176, 0); }
  100% { box-shadow: 0 0 0 0 rgba(156, 39, 176, 0); }
}
</style>

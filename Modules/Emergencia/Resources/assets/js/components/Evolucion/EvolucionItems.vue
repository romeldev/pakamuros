<template>
    <v-card outlined>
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
                v-model="selected"
                active-class="pink--text"
                @change="changeSelect"
                mandatory
            >
                <template v-for="estancia in estancias">
                    <v-subheader :key="estancia.Secuencia">{{ estancia.Servicio }}</v-subheader>
                    <v-divider :key="estancia.Secuencia" class="ma-0"></v-divider>

                    <template v-for="evolucion in estancia.Evoluciones">
                        <v-list-item :key="evolucion.IdEvolucion">
                            <v-list-item-content>
                                <v-list-item-title>
                                    {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm') }}
                                </v-list-item-title>
                                <!-- <v-list-item-subtitle class="text--primary">
                                    {{ evolucion.Medico }}
                                </v-list-item-subtitle> -->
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
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number},
    },

    data() {
        return {
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCIONES',
            loading: false,
            selected: null,
            evolucion: null,
            estancias: [],
        }
    },

    watch: {
        selected: {
            immediate: true,
            handler(value) {

                console.log(value)
                this.evolucion = value!=null? this.items[value]: null
            },
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async changeSelect(e) {
            this.$emit('click:crud', {action: 'edit', item: this.evolucion})
        },

        clickNew() {
            this.$emit('click:crud', {action: 'create', item: null})
        },

        async getData(){
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${this.IdAtencion}/estancias-evoluciones`)
                this.estancias = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar el listado de evoluciones')
            } finally {
                this.loading = false
            }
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
    },

}
</script>

<style>

</style>

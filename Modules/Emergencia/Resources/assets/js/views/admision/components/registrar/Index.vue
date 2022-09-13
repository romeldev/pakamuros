<template>
    <v-card outlined>
        <v-card-title>
            {{ title }}
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    
                </v-col>

                <v-col cols="12">
                    BuscarPaciente (component)
                    <!-- <BuscarPaciente /> -->
                </v-col>

                <v-col cols="12">
                    Datos del paciente (component)
                </v-col>

                <v-col cols="12">
                    <Ingreso />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import BuscarPaciente from './BuscarPaciente.vue'
import Ingreso from './Ingreso.vue'

export default {
    components: {
        BuscarPaciente,
        Ingreso,
    },

    data() {
        return {
            title: 'Agregar Adminision Emergencia',
            loadingMeta: false,
            afiliacionTipos: [],
        }
    },

    methods: {
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    ...this.form.data()
                }
                const { data } = await this.form.get('/emergencia/admision/buscar-paciente', {params})
                this.meta = data
            } catch (error) {
                console.warn(error.message)            
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<template>
    <v-card outlined>
        <v-card-title>
            <v-btn>open</v-btn>
            <v-btn @click="getAtenciones()">GET ATENCIONES</v-btn>
            <v-btn @click="getAtencion('327488')">GET ATENCION(77170)</v-btn>
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <!-- <Ingreso /> -->
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import Ingreso from './Ingreso.vue'

export default {
    components: {
        Ingreso,
    },

    data() {
        return {
            loadingMeta: false,
            afiliacionTipos: [],
            form: new Form({
                NroCuenta: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
                ApellidoPaterno: null,
                FechaIngreso: null,
                IdServicioIngreso: null,
            })
        }
    },

    methods: {

        async getAtenciones() {
            try {
                this.loadingMeta = true
                const params = {
                    ...this.form.data()
                }
                const { data } = await this.form.get('/emergencia/admision/atenciones', {params})
                this.meta = data
            } catch (error) {
                console.warn(error.message)            
            } finally {
                this.loadingMeta = false
            }
        },
        async getAtencion(IdAtencion) {
            try {
                this.loadingMeta = true
                const { data } = await this.form.get(`/emergencia/admision/atenciones/${IdAtencion}`)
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

<template>
    <v-card outlined>
        <v-card-title>
            <v-btn @click="openIngresoNuevo()">open</v-btn>
            <v-btn @click="getAtenciones()">GET ATENCIONES</v-btn>
            <v-btn @click="openIngreso()">OPEN ATENCION</v-btn>
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <Ingreso ref="ingreso" />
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

    mounted() {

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

        openIngresoNuevo() {
            this.$refs.ingreso.openForm('new', null)
        },

        openIngreso() {
            this.$refs.ingreso.openForm('edit', {IdAtencion: '331887'})
        }
    }
}
</script>

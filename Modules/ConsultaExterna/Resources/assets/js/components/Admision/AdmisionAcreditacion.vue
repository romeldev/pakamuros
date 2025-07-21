<template>
    <v-card :loading="loadingAcreditacion">
        <v-card-subtitle class="d-flex py-2">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn icon small @click="openConsultaAsegurado">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-select 
                        outlined
                        dense
                        v-model="localValue.coIafas"
                        label="Aseguradora"
                    ></v-select>
                    <v-text-field 
                        outlined
                        dense
                        type="tel"
                        v-model="localValue.nroAutorizacion"
                        label="Nº de Autorizacion"
                    ></v-text-field>
                    <v-text-field
                        outlined
                        dense
                        type="datetime-local"
                        v-model="localValue.fechaAutorizacion"
                        label="Fecha de Autorizacion"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <ConsultaAsegurado ref="ConsultaAsegurado" @click:accept="handleAcceptAutorization"/>
    </v-card>
</template>

<script>
import ConsultaAsegurado from '@moduleSusalud/components/Acreditacion/ConsultaAsegurado.vue'
import moment from 'moment'
export default {
    components: {
        ConsultaAsegurado,
    },
    props: {
        value: {
            type: Object
        },
    },

    data() {
        return {
            title: 'ACREDITACION SUSALUD',
            defaultValue: {
                id: null,
                fechaAutorizacion: null,
                nroAutorizacion: null,
                idTipoDocumento: null,
                nroDocumento: null,
                apellidoPaterno: null,
                apellidoMaterno: null,
                nombre: null,
                coIafas: null,
                coAfiliacion: null,
                idPaciente: null,
                idTransaction: null,
                fullname: null,
                noIafas: null,
            },
            loadingAcreditacion: false,
            loadingDailyAcreditacion: false,

            localValue: {},
        }
    },

    created() {
        this.localValue = { ...this.defaultValue }


        Object.keys(this.defaultValue).forEach(key => {
            this.localValue[key] = this.value?.[key] || null
        })

        console.log('Acreditacion created', this.localValue)

    },

    mounted() {
        // if (!this.value) {
        //     this.$emit('input', {
        //         NroAutorizacion: null,
        //         FechaAutorizacion: null
        //     })
        // }
    },

    watch: {
        localValue: {
            deep: true,
            handler(newValue) {
                this.$emit('input', newValue)
            },
        }
    },


    methods: {
        async handleAcceptAutorization(data) {
            const idAcreditacion = data.idAcreditacion || null
            const acreditacion = await this.getAcreditacion(idAcreditacion)
            this.setAcreditacion(acreditacion)
        },

        openConsultaAsegurado() {
            // buscar si existe una acreditacion para el dia de hoy segun la fuente de financiamiento
            this.$refs.ConsultaAsegurado.open()

            // this.handleAcceptAutorization({
            //     idAcreditacion: 1
            // })
        },

        setAcreditacion(data) {
            data.fechaAutorizacion = data.fechaAutorizacion? moment(data.fechaAutorizacion).format('YYYY-MM-DDTHH:mm'): null
            Object.keys(this.defaultValue).forEach(key => {
                this.localValue[key] = data?.[key] || null
            })
        },

        async getAcreditacion(id) {
            let acreditacion = null
            try {
                this.loadingAcreditacion = true
                const { data } = await axios.get(`/susalud/acreditaciones/${id}`)
                acreditacion = data.data
            } catch (error) {
                this.$toast('error', 'Error al obtener la acreditacion')
            } finally {
                this.loadingAcreditacion = false
            }
            return acreditacion
        },

        async getDailyAcreditacion() {
            let acreditacion = null
            try {
                this.loadingDailyAcreditacion = true
                const params = {
                    fecha: moment().format('YYYY-MM-DD'),
                }
                const { data } = await axios.get(`/susalud/acreditaciones/daily`)
                acreditacion = data.data
            } catch (error) {
                this.$toast('info', 'No existe una acreditacion para el dia de hoy')
            } finally {
                this.loadingDailyAcreditacion = false
            }
            return acreditacion
        },
    },
}
</script>
<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold orange--text text--lighten-1">{{ title }}</span>
            <v-btn icon color="orange" class="ml-2" x-small :loading="loading" @click="onSearch">
                <v-icon small>mdi-magnify</v-icon>
            </v-btn>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12" sm="4">
                    N° Documento: {{ solicitud.nuDoRegafi || '' }}
                </v-col>
                <v-col cols="12" sm="4">
                    Genero: {{ solicitud._geRegafi || '' }}
                </v-col>
                <v-col cols="12" sm="4">
                    F. Nacimiento: {{ solicitud._feNaRegafi || '' }}
                </v-col>
                <v-col cols="12" sm="8">
                    Apellidos y Nombres: {{ solicitud._noRegafi }}
                </v-col>
                <v-col cols="12" sm="4">
                    Estado: {{ solicitud._esRegafi }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        solicitud: {
            type: Object,
            default: () => ({})
        },

        codigo: {
            type: Object,
            default: () => ({})
        },

        regafi: {
            type: Object,
            default: () => ({})
        }
    },
    data() {
        return {
            title: 'REGISTRO DE AFILIADOS',

            // regafi: {},
            loading: false,
        }
    },

    methods: {

        onSearch() {
            this.consultaPacienteRegafi({
                coAseguradora: this.solicitud.idReceptor,
                nuDocumento: this.solicitud.nuDoPaciente,
                tiDocumento: this.solicitud.tiDoPaciente
            })
        },

        async consultaPacienteRegafi(body) {
            try {
                this.loading = true
                const {data} = await axios.post('/susalud/consulta-regafi-asegurado', body)
                const regafi = data.data

                this.solicitud.caRegafi = regafi.caPaciente || ''
                this.solicitud.noPaRegafi = regafi.apPaternoPaciente || ''
                this.solicitud.noRegafi = regafi.noPaciente || ''
                this.solicitud.coAfRegafi = regafi.coPaciente || ''
                this.solicitud.noMaRegafi = regafi.apMaternoPaciente || ''
                this.solicitud.tiDoRegafi = regafi.tiDocumentoPaciente || ''
                this.solicitud.idReRegafi = regafi.idReContratante || 'XX5'
                this.solicitud.nuDoRegafi = regafi.nuDocumentoPaciente || ''
                this.solicitud.feNaRegafi = regafi.feNacePaciente || ''
                this.solicitud.geRegafi = regafi.gePaciente || ''
                this.solicitud.coPaisRegafi = regafi.coPaisPaciente || ''

                this.solicitud._esRegafi = regafi._estado || ''
                this.solicitud._feNaRegafi = regafi._nacimiento || ''
                this.solicitud._geRegafi = regafi._genero || ''
                this.solicitud._noRegafi = regafi._noPaciente || ''
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
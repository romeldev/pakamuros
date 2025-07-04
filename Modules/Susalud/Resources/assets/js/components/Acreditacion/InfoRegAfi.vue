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
                    N° Documento: {{ regafi.nuDocumentoPaciente || '' }}
                </v-col>
                <v-col cols="12" sm="4">
                    Genero: {{ regafi._genero || '' }}
                </v-col>
                <v-col cols="12" sm="4">
                    F. Nacimiento: {{ regafi._nacimiento || '' }}
                </v-col>
                <v-col cols="12">
                    Apellidos y Nombres: {{ regafi.apPaternoPaciente ||'' }} {{ regafi.apMaternoPaciente || '' }} {{ regafi?.noPaciente || '' }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        codigo: {
            type: Object,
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
                nuDocumento: this.codigo.nuDoPaciente,
                tiDocumento: this.codigo.tiDoPaciente
            })
        },

        async consultaPacienteRegafi(body) {
            try {
                this.loading = true
                const {data} = await axios.post('/susalud/consulta-paciente-regafi', body)
                this.$emit('update:regafi', data.data || {})

                // this.codigo.regafi = paciente
                // this.codigo._caRegafi = paciente.caPaciente
                // this.codigo._noPaRegafi = paciente.apPaternoPaciente
                // this.codigo._noRegafi = paciente.noPaciente
                // this.codigo._coAfRegafi = paciente.coPacientes
                // this.codigo._noMaRegafi = paciente.apMaternoPaciente
                // this.codigo._tiDoRegafi = paciente.tiDocumentoPaciente
                // this.codigo._idReRegafi = paciente.idReContratante || 'XX5'
                // this.codigo._nuDoRegafi = paciente.nuDocumentoPaciente
                // this.codigo._feNaRegafi = paciente.feNacePaciente
                // this.codigo._geRegafi = paciente.gePaciente
                // this.codigo._coPaisRegafi = paciente.coPaisPaciente
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
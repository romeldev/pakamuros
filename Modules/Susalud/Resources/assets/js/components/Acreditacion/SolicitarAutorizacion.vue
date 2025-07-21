<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon color="susalud" left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>

                <!-- <v-btn @click="buildSolicitud" small>consultar</v-btn> -->
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <!-- <v-divider class="my-0"></v-divider> -->
            <v-card-text>
                <v-row dense>
                    <v-col cols="12">
                        <InfoGeneral :solicitud="solicitud || {}" :nuAutorizacion="acreditacion?.nroAutorizacion" />
                    </v-col>
                    <v-col cols="12">
                        <InfoPaciente :solicitud="solicitud || {}"/>
                    </v-col>
                    <v-col cols="12">
                        <InfoRegAfi :solicitud="solicitud || {}"/>
                    </v-col>
                    <v-col cols="12">
                        <InfoTitular :solicitud="solicitud || {}"/>
                    </v-col>
                    <v-col cols="12">
                        <InfoBeneficios :solicitud="solicitud || {}"/>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                
                <v-chip v-if="!!acreditacion?.id" label outlined color="info">
                    {{ acreditacion?.nroDocumento }} - {{ acreditacion?.apellidoPaterno }} {{ acreditacion?.apellidoMaterno }} {{ acreditacion?.nombre }}
                </v-chip>
                
                <v-spacer></v-spacer>
                <v-btn @click="goReport" v-if="hasAutorizacion">
                    <v-icon color="red" dark left>mdi-file-pdf-box</v-icon>
                    Reporte
                </v-btn>
                <v-btn class="susalud"
                    :loading="saving"
                    @click="solicitarAutorizacion"
                    :disabled="!enableAutorizar"
                    v-if="!hasAutorizacion"
                >
                    <v-icon color="green" dark>mdi-check-bold</v-icon>
                    Autorizar
                </v-btn>
                <v-btn class="susalud"
                    v-if="hasAutorizacion"
                    @click="onAcept"
                >
                    <v-icon color="green" dark>mdi-check-bold</v-icon>
                    Aceptar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InfoBeneficios from './InfoBeneficios.vue'
import InfoGeneral from './InfoGeneral.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoRegAfi from './InfoRegAfi.vue'
import InfoTitular from './InfoTitular.vue'

export default {
    components: {
        InfoGeneral,
        InfoPaciente,
        InfoRegAfi,
        InfoTitular,
        InfoBeneficios,
    },
    data() {
        return {
            icon: 'mdi-card-account-details',
            title: 'DATOS DEL ASEGURADO',
            dialog: false,
            saving: false,
            loading: false,
            solicitud: null,
            acreditacion: null,

            idReceptor: null,
            asegurado: null,
        }
    },

    mounted() {
        // this.open(null, null)
    },

    computed: {
        enableAutorizar() {
            return !!this.solicitud?.nuDoRegafi
        },

        hasAutorizacion() {
            return !!this.acreditacion?.nroAutorizacion
        }
    },

    methods: {
        onAcept() {
            this.$emit('click:accept', this.acreditacion)
            this.close()
        },

        async open(idReceptor, asegurado, acreditacion = null) {
            this.dialog = true
            this.idReceptor = idReceptor
            this.asegurado = asegurado
            this.acreditacion = acreditacion || null
            this.buildSolicitud()
        },

        async buildSolicitud() {
            this.loading = true
            const reqSol = await this.buildReqSolFromAseg(this.idReceptor, this.asegurado)
            this.loading = false
            this.solicitud = reqSol
        },

        close() {
            this.dialog = false
            this.idReceptor = null
            this.asegurado = null
            this.solicitud = null
            this.acreditacion = null
        },

        async solicitarAutorizacion() {
            try {
                this.saving = true
                this.solicitud.idAcreditacion = this.acreditacion?.id || null
                const {data} = await axios.post('/susalud/siteds/solicita-autorizacion', this.solicitud)
                this.acreditacion = data.data
                this.$emit('requested', this.acreditacion)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        goReport() {
            window.open(`/susalud/acreditaciones/${this.acreditacion.id}/reporte`, '_blank')
        },

        async buildReqSolFromAseg(idReceptor, asegurado) {
            const { data } = await axios.post('/susalud/autorizacion/build-req-sol-from-aseg', {
                idReceptor,
                asegurado
            })
            return data;
        },
    },
}
</script>
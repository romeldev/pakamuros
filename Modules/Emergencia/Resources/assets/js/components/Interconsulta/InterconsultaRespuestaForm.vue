<template>
    <v-dialog
        v-model="dialog"
        scrollable width="480"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row no-gutters>
                    <v-col cols="12">
                        Servicio Solicitante: {{ interconsulta.ServicioSolicitante }}
                    </v-col>
                    <v-col cols="12">
                        Medico Solicitante: {{ interconsulta.MedicoSolicitante }}
                    </v-col>
                    <v-col cols="12">
                        Motivo: {{ interconsulta.MotivoSolicitud }}
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="error"
                    @click="onSubmit(ESTADO_RECHAZADO)"
                    :loading="saving"
                >
                    <v-icon left>mdi-close</v-icon>
                    Rechazar
                </v-btn>
                <v-btn text color="primary"
                    @click="onSubmit(ESTADO_ACEPTADO)"
                    :loading="saving"
                >
                    <v-icon left>mdi-check</v-icon>
                    Aceptar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        IdTipoServicio: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA - RESPUESTA',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                MotivoRespuesta: null,
            }),

            interconsulta: {},

            ESTADO_SOLICITADO: 1,
            ESTADO_ACEPTADO: 2,
            ESTADO_RECHAZADO: 3,
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },
    },

    methods: {
        openForm({interconsulta}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.interconsulta = JSON.parse(JSON.stringify(interconsulta))
            this.form.IdInterconsulta = this.interconsulta.IdInterconsulta
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        handleServicio() {
            this.form.IdMedico = null
            this.getMedicosPorServicio(this.form.IdMedico)
        },

        async onSubmit(estado) {
            try {
                this.saving = true
                this.form.clear()
                this.form.Estado = estado
                const method = 'PUT'
                const url = `/emergencia/interconsultas/${this.form.IdInterconsulta}/respuesta`
                const {data} = await this.form.submit(method, url)

                this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })

                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>

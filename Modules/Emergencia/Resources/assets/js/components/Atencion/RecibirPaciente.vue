<template>
    <v-dialog
        v-model="dialog"
        scrollable width="420"
        persistent
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text v-if="atencion">
                <v-alert
                    outlined
                    type="error"
                    text
                    icon="mdi-message-alert"
                    v-if="_servicio.EsObservacionEmergencia===true"
                    class="mb-0"
                >
                    El paciente <b>{{  atencion.Paciente }}</b> fua enviado al servicio de <b>{{ atencion.ServicioActual }}</b> y debe ser recepcionado por el <b>MÓDULO DE CAMAS.</b>
                </v-alert>

                <v-alert
                    outlined
                    type="info"
                    text
                    icon="mdi-message-alert"
                    v-if="_servicio.EsObservacionEmergencia===false"
                    class="mb-0"
                >
                    ¿Confirma la recepción del paciente <b class="info--text">{{  atencion.Paciente }}</b> en el servicio <b class="green--text">{{ atencion.ServicioActual }}</b>?
                </v-alert>
            </v-card-text>

            <v-card-actions>
                <v-btn
                    color="primary"
                    @click="onSave()"
                    v-if="_servicio.EsObservacionEmergencia===false && !!$user().IdMedico"
                    block
                    :loading="saving"
                >
                    Confirmar
                </v-btn>
                <v-alert 
                    style="width: 100%;"
                    class="mb-0"
                    dense
                    outlined
                    type="error"
                    v-if="_servicio.EsObservacionEmergencia===false && !$user().IdMedico"
                >   
                    Solo Profesionales de la Salud
                </v-alert>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-hand-extended',
            title: 'RECIBIR PACIENTE',
            dialog: false,
            loading: false,
            saving: false,
            atencion: null,

            form: new Form({
                IdEstancia: null,
                IdMedico: null,
                IdAtencion: null,
            })
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        _servicio() {
            return this.servicios.find(x => x.IdServicio === this.atencion?.IdServicioActual) || {}
        }
    },

    methods: {
        async open(data) {
            this.dialog = true
            this.atencion = JSON.parse(JSON.stringify(data))
            this.form.IdEstancia = this.atencion.IdEstanciaActual
            this.form.IdMedico = this.$user().IdMedico || null
            this.form.IdAtencion = this.atencion.IdAtencion
        },

        close() {
            this.dialog = false
            this.atencion = null
            this.form.clear()
            this.form.reset()
        },

        async onSave() {
            try {
                this.form.clear()
                this.saving = true
                const {data} = await this.form.post(`/emergencia/atenciones/${this.form.IdAtencion}/recibir-paciente`)
                this.$toast('success', 'Paciente recibido!')
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                if( !error.response || (error.response && error.response.status!=422)){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },
    }
}
</script>
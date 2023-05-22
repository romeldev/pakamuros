<template>
    <v-dialog
        v-model="dialog"
        width="500"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn @click="$refs.TransferenciasPendientes.open()" class="info mr-3" small rounded>
                    <v-icon left>mdi-magnify</v-icon>
                    Buscar
                </v-btn>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        Paciente: {{ form.Paciente }} <br>
                        Medico Ordena: {{ form.MedicoEnvia }} <br>
                        Medico Recibe: {{ form.MedicoRecibe }} <br>
                        DX: {{ form.Diagnostico }} <br>
                        Cama: {{ form.CodigoCama }}
                    </v-col>

                    <v-col cols="12">
                        <!-- FechaHoraRecepcion -->
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Recepcion"
                            v-model="form.FechaHoraRecepcion"
                            hide-details="auto"
                            :error="form.errors.has('FechaHoraRecepcion')"
                            :error-messages="form.errors.get('FechaHoraRecepcion')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12">
                        <!-- IdMedicoRecibe -->
                        <v-text-field dense outlined
                            :label="`Medico Recibe ${this.form.IdMedicoRecibe||''}`"
                            v-model="form.MedicoRecibe"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoRecibe')"
                            :error-messages="form.errors.get('IdMedicoRecibe')"
                            readonly
                        >
                            <template slot="append">
                                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                            </template>
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn class="success"
                    v-if="form.IdEstancia"
                    @click="onSumit()"
                    :loading="saving"
                >
                    <v-icon left>mdi-check</v-icon>
                    Recibir
                </v-btn>
            </v-card-actions>


        </v-card>

        <TransferenciasPendientes ref="TransferenciasPendientes" @selected="handleSelectTransferencia" />
    </v-dialog>
</template>

<script>
import TransferenciasPendientes from './TransferenciasPendientes.vue'

export default {

    components: {
        TransferenciasPendientes,
    },

    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'Recibir Transferencia',
            dialog: false,
            saving: false,

            form: new Form({
                IdEstancia: null,
                IdAtencion: null,
                IdServicio: null,

                IdMedicoEnvia: null,
                MedicoEnvia: null,

                IdMedicoRecibe: null,
                MedicoRecibe: null,

                IdCama: null,
                CodigoCama: null,

                IdDiagnostico: null,
                Diagnostico: null,
                CodigoDiagnostico: null,

                FechaHoraRecepcion: null,

                Paciente: null,

            }),

            cama: null,
        }
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedicoRecibe = medico.IdMedico
            this.form.MedicoRecibe = medico.ApellidosNombres
        },

        handleSelectTransferencia(transferencia){
            // console.log('handleSelectTransferencia', transferencia)
            this.$refs.TransferenciasPendientes.close()
            this.form.IdEstancia = transferencia.IdEstancia
            this.form.IdAtencion = transferencia.IdAtencion
            this.form.IdMedicoEnvia = transferencia.IdMedicoEnvia
            this.form.MedicoEnvia = transferencia.MedicoEnvia
            // this.form.IdMedicoRecibe = transferencia.IdMedicoRecibe
            // this.form.MedicoRecibe = transferencia.MedicoRecibe
            this.form.IdServicio = transferencia.IdServicio
            this.form.IdDiagnostico = transferencia.IdDiagnostico
            this.form.Diagnostico = transferencia.Diagnostico
            this.form.CodigoDiagnostico = transferencia.CodigoDiagnostico
            this.form.FechaHoraRecepcion = this.$moment(transferencia.FechaHoraOcupacion).format('YYYY-MM-DD\THH:mm')
            this.form.Paciente = transferencia.Paciente

            this.form.IdCama = this.cama.IdCama
            this.form.CodigoCama = this.cama.Codigo
        },

        open({cama}) {
            this.cama = cama
            this.dialog = true

            this.form.IdCama = cama.IdCama
            this.form.CodigoCama = cama.Codigo
        },

        close() {
            this.form.reset()
            this.form.clear()
            this.cama = null
            this.dialog = false
        },


        async onSumit() {
            try {
                this.saving = true
                const {data} = await this.form.post('/enfermeria/camas/recibir-transferencia')
                this.$toast('success', 'Transferencia recibida!')
                this.$emit('submited', data.data)
            } catch (error) {
                console.error(error.message)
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

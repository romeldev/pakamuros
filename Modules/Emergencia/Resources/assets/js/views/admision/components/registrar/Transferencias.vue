<template>
    <div>
        <TransferenciaRecepcion ref="transferenciaRecepcion" @submited="handleTransferenciaRecepcion" />

        <TransferenciaForm ref="transferenciaForm" @submited="handleTransferenciaForm" />

        <v-card outlined>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    small
                    @click="openTransferenciaForm()"
                    v-if="!transferenciaPorRecibir"
                >
                    <v-icon left>mdi-plus</v-icon>
                    Nueva
                </v-btn>
            </v-card-title>
            <v-card-text class="py-0 px-0">
                <v-data-table dense
                    :headers="headers"
                    :items="transferencias"
                    disable-filtering
                    disable-pagination
                    disable-sort
                    hide-default-footer
                    :loading="loading"
                >
                    <template v-slot:[`item.FechaHoraOcupacion`]="{ item }" >
                        {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm') }}
                    </template>

                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn small color="orange" outlined
                            v-if="item.LlegoAlServicio==0"
                            @click="$refs.transferenciaRecepcion.openForm(item)"
                        >
                            Recibir
                        </v-btn>

                        <v-btn x-small color="error" outlined
                            v-if="index==0"
                            @click="onDelete(item, index)"
                        >
                            Eliminar
                        </v-btn>
                    </template>

                </v-data-table>
            </v-card-text>
        </v-card>
    </div>
</template>
<script>

import TransferenciaRecepcion from '../Transferencia/TransferenciaRecepcion.vue'
import TransferenciaForm from '../Transferencia/TransferenciaForm.vue'

export default {
    components: {
        TransferenciaRecepcion,
        TransferenciaForm,
    },

    data() {
        return {
            IdAtencion: 52,
            IdTipoServicio: 2,
            IdEspecialidadIngreso: 188, // Especialidad del servicio de ingreso en la atencion


            dialog: false,
            title: 'Transferencias',
            loading: false,

            atencion: {
                paciente: {}
            },

            headers: [
                { text: 'FH.Transf', value: 'FechaHoraOcupacion' },
                { text: 'Cama', value: 'CodigoCama' },
                { text: 'Servicio', value: 'CodigoServicio' },
                { text: 'Nombre Servicio', value: 'NombreServicio' },
                { text: 'Medico Ordena', value: 'NombreMedicoOrdena' },
                { text: 'Medico Recibe', value: 'NombreMedicoRecibe' },
                { text: 'Diagnostico', value: 'DescripcionDiagnostico' },
                { text: '', value: 'actions' },
            ],

            transferencias: [],

            form: new Form({
                IdMedicoOrdena: null,
                IdMedicoRecibe: null,
                IdServicio: null,
                FechaHoraRecepcion: null,
                IdDiagnostico: null,
            }),

            
        }
    },

    mounted() {
        this.getTransferencias()
        
    },

    computed: {
        transferenciaPorRecibir() {
            return this.transferencias.filter(x => x.LlegoAlServicio==0).length > 0
        }
    },

    methods: {
        openTransferenciaForm() {
            this.$refs.transferenciaForm.openForm(this.IdAtencion, this.IdTipoServicio, this.IdEspecialidadIngreso)
        },

        handleTransferenciaRecepcion({ transferencia }){
            // console.log('handleTransferenciaRecepcion', transferencia)
            const index = this.transferencias.findIndex(x => x.IdEstanciaHospitalaria == transferencia.IdEstanciaHospitalaria)
            this.transferencias.splice(index, 1, transferencia)
            this.$refs.transferenciaRecepcion.closeForm()
        },

        handleTransferenciaForm({ transferencia }){
            // console.log('handleTransferenciaForm', transferencia)
            const index = this.transferencias.unshift(transferencia)
            this.$refs.transferenciaForm.closeForm()
        },

        async getTransferencias() {
            try {
                this.loading = true
                const params = {
                    'IdAtencion': this.IdAtencion
                }
                const {data} = await this.form.get(`/emergencia/transferencias`, {params})
                this.transferencias = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onStore() {
            try {
                this.saving = true
                this.form.IdAtencion = this.IdAtencion
                const {data} = await this.form.post(`/emergencia/transferencias`)

                console.log(data);

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete(item, index) {
            try {
                this.saving = true
                const {data} = await this.form.delete(`/emergencia/transferencias/${item.IdEstanciaHospitalaria}`)
                this.transferencias.splice(index, 1)
                this.$toast('info', 'Transferencia eliminada!')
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

<template>
    <v-dialog v-model="dialog" width="500" scrollable>
        <v-card>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>

            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-alert outlined dense type="info" class="mb-0">
                            <strong>Servicio Actual</strong> {{ atencion.ServicioActual }}
                        </v-alert>
                    </v-col>

                    <!-- IdMedicoOrdena -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosOrdenan"
                            label="Medico Ordena"
                            v-model="form.IdMedicoOrdena"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoOrdena')"
                            :error-messages="form.errors.get('IdMedicoOrdena')"
                            :loading="loadingMedicosOrdenan"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="servicios"
                            label="Servicio Recibe"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            @change="changeServicio()"
                            :loading="loadingServicios"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoRecibe -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosReciben"
                            label="Medico Recibe"
                            v-model="form.IdMedicoRecibe"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoRecibe')"
                            :error-messages="form.errors.get('IdMedicoRecibe')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- FechaHoraRecepcion -->
                    <v-col cols="12">
                        <v-text-field dense
                            type="datetime-local"
                            label="Fecha Recepcion"
                            v-model="form.FechaHoraRecepcion"
                            hide-details="auto"
                            :error="form.errors.has('FechaHoraRecepcion')"
                            :error-messages="form.errors.get('FechaHoraRecepcion')"
                        ></v-text-field>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <!-- <v-col cols="12">
                        <v-autocomplete dense
                            :items="diagnosticos"
                            label="Diagnostico"
                            v-model="form.IdDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                        ></v-autocomplete>
                    </v-col> -->
                    <v-col cols="12">
                        <v-textarea dense rows="1"
                            label="Diagnostico"
                            :value="form.IdDiagnostico? `${form.CodigoDiagnostico} - ${form.DescripcionDiagnostico}`: ''"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            append-icon="mdi-magnify"
                            @click:append="$refs.buscarDiagnostico.openForm()"
                            readonly
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text color="primary" @click="onSubmit()">
                    <v-icon left>mdi-check</v-icon>
                    Transferir
                </v-btn>
            </v-card-actions>
        </v-card>

        <BuscarDiagnostico ref="buscarDiagnostico" @selected="handleBuscarDiagnostico" />
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            title: 'Transferencia',

            dialog: false,

            form: new Form({
                IdAtencion: null,
                IdMedicoOrdena: null,
                IdMedicoRecibe: null,
                IdServicio: null,
                FechaHoraRecepcion: null,
                IdDiagnostico: null,
                DescripcionDiagnostico: null,
                CodigoDiagnostico: null,
            }),

            medicosOrdenan: [],
            medicosReciben: [],
            servicios: [],
            diagnosticos: [],

            IdTipoServicio: 2, //emergencia

            IdEspecialidadIngreso: null,
            atencion: {},
            action: null,

            loadingServicios: false,
            loadingMedicosOrdenan: false,
            loadingMedicosReciben: false,
        }
    },

    mounted() {
        
        this.getDiagnosticos()
    },

    methods: {
        handleBuscarDiagnostico(diagnostico) {
            this.form.IdDiagnostico = diagnostico.IdDiagnostico
            this.form.DescripcionDiagnostico = diagnostico.Descripcion
            this.form.CodigoDiagnostico = diagnostico.CodigoCIE10
            this.$refs.buscarDiagnostico.closeForm()
        },

        // openForm(IdAtencion, IdTipoServicio=null, IdEspecialidadIngreso=null) {
        openForm({action, atencion, item=null}) {
            this.form.clear()
            this.form.reset()
            this.action = action
            this.atencion = atencion
            this.form.IdAtencion = this.atencion.IdAtencion
            this.form.FechaHoraRecepcion = this.$moment().format('YYYY-MM-DDTHH:mm')
            this.dialog = true

            this.getServicios()
            this.getMedicosOrdenan()
        },

        closeForm() {
            this.atencion = {}
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        changeServicio() {
            this.form.IdMedicoRecibe = null
            this.getMedicosReciben()
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} =  await this.form.post(`/emergencia/transferencias`)
                this.$toast('success', 'Transferencia Registrada!')
                this.$emit('submited', { transferencia: data.data })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getServicios() {
            try {
                this.loadingServicios = true
                this.saving = true
                const params = {
                    service: 'getServiciosPorTipoServicio',
                    IdTipoServicio: this.atencion.IdTipoServicio
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.servicios = data.map(x => {
                    return {
                        ...x,
                        value: x.IdServicio,
                        text: x.Nombre,
                    }
                })

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingServicios = false
            }
        },

        async getMedicosOrdenan() {
            const servicio = this.servicios.find(x => x.IdServicio == this.form.IdServicio)
            try {
                this.loadingMedicosOrdenan = true
                this.saving = true
                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: this.atencion.IdEspecialidadActual
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.medicosOrdenan = data.map(x => {
                    const nombreMedico = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
                    return {
                        ...x,
                        value: x.IdMedico,
                        text: nombreMedico,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicosOrdenan = false
            }
        },

        async getMedicosReciben() {
            const servicio = this.servicios.find(x => x.IdServicio == this.form.IdServicio)
            try {
                this.saving = true
                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: servicio.IdEspecialidad
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.medicosReciben = data.map(x => {
                    const nombreMedico = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
                    return {
                        ...x,
                        value: x.IdMedico,
                        text: nombreMedico,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getDiagnosticos() {
            try {
                this.saving = true
                const params = {
                    service: 'getDiagnosticos',
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.diagnosticos = data.map(x => {
                    return {
                        ...x,
                        value: x.IdDiagnostico,
                        text: `${x.CodigoCIE10} - ${x.Descripcion}`,
                    }
                })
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
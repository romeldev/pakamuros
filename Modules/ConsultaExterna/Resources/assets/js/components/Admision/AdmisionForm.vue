<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>PACIENTE</b>

                                <v-spacer></v-spacer>
                                <v-btn small icon>
                                    <v-icon>mdi-magnify</v-icon>
                                </v-btn>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- Paciente.NroDocumento -->
                                    <v-col cols="12" sm="4">
                                        <v-text-field dense outlined
                                            label="N° Documento"
                                            v-model="form.Paciente.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('Paciente.NroDocumento')"
                                            :error-messages="form.errors.get('Paciente.NroDocumento')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- Paciente.ApellidosNombres -->
                                    <v-col cols="12" sm="8">
                                        <v-text-field dense outlined
                                            label="Paciente"
                                            v-model="form.Paciente.ApellidosNombres"
                                            hide-details="auto"
                                            :error="form.errors.has('Paciente.ApellidosNombres')"
                                            :error-messages="form.errors.get('Paciente.ApellidosNombres')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>CITA</b>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.tiposServicios"
                                            label="Tipo de servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.origenesAtencion"
                                            label="Origen de atención"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdEspecialidad -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.especialidades"
                                            label="Especialidad"
                                            v-model="form.IdEspecialidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdEspecialidad')"
                                            :error-messages="form.errors.get('IdEspecialidad')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdServicioIngreso -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.servicios"
                                            label="Servicio"
                                            v-model="form.IdServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdMedicoIngreso -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.medicos"
                                            label="Profesional de la salud"
                                            v-model="form.IdMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- FechaIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            type="date"
                                            label="Fecha"
                                            v-model="form.FechaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaIngreso')"
                                            :error-messages="form.errors.get('FechaIngreso')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraIngreso -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="time"
                                            label="Hora Inicio"
                                            v-model="form.HoraIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraIngreso')"
                                            :error-messages="form.errors.get('HoraIngreso')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraFin -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="time"
                                            label="Hora Fin"
                                            v-model="form.HoraFin"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraFin')"
                                            :error-messages="form.errors.get('HoraFin')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdTipoConsulta -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            label="Tipo de consulta"
                                            v-model="form.IdTipoConsulta"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoConsulta')"
                                            :error-messages="form.errors.get('IdTipoConsulta')"
                                        ></v-select>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>FINANCIAMIENTO</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="meta.fuentesFinanciamiento"
                                                    label="Fuente de financiamiento"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="() => {
                                                        form.IdTipoFinanciamiento = null
                                                        form.IdSiaSis = null
                                                        form.CodigoAfiliacionSis = null
                                                    }"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="_tiposFinanciamiento"
                                                    label="Tipo de financiamiento"
                                                    v-model="form.IdTipoFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoFinanciamiento')"
                                                    :error-messages="form.errors.get('IdTipoFinanciamiento')"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdSiaSis -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="ID-COD SIS"
                                                    v-model="form.IdSiaSis"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdSiaSis')"
                                                    :error-messages="form.errors.get('IdSiaSis')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdCuenta -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Cuenta"
                                                    v-model="form.IdCuenta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCuenta')"
                                                    :error-messages="form.errors.get('IdCuenta')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdOrdenPago -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Orden de pago"
                                                    v-model="form.IdOrdenPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdOrdenPago')"
                                                    :error-messages="form.errors.get('IdOrdenPago')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NroExpediente -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="N° Expediente (Casos Especiales)"
                                                    v-model="form.NroExpediente"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroExpediente')"
                                                    :error-messages="form.errors.get('NroExpediente')"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-select dense outlined clearable
                                                    :items="meta.tiposReferencia"
                                                    label="Tipo"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    @change="() => {
                                                        form.IdEstablecimientoOrigen = null
                                                        form.EstablecimientoOrigen = null
                                                        form.NroReferenciaOrigen = null
                                                        form.FechaReferencia = null
                                                    }"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdEstablecimientoOrigen -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    :items="meta.tiposServicios"
                                                    label="Establecimiento"
                                                    v-model="form.IdEstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    readonly
                                                    :append-icon="form.IdTipoReferenciaOrigen? 'mdi-magnify': null"
                                                    @click:append="openSearchEstablecimiento()"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    :items="meta.tiposServicios"
                                                    label="Numero"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- FechaReferencia -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Fecha"
                                                    v-model="form.FechaReferencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaReferencia')"
                                                    :error-messages="form.errors.get('FechaReferencia')"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-folder-account',
            title: 'ADMISIÓN - CE',
            apiResource: '/externa/admisiones',
            dialog: false,
            saving: false,

            form: new Form({
                IdAtencion: null,
                IdTipoServicio: null,
                IdOrigenAtencion: null,
                IdEspecialidad: null,
                IdServicioIngreso: null,
                IdMedicoIngreso: null,
                FechaIngreso: null,
                HoraIngreso: null,
                HoraEgresa: null,
                IdTipoEdad: null,
                Edad: null,

                // Financiamiento:
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,
                IdCuenta: null,
                IdOrdenPago: null,
                IdSiaSis: null,
                CodigoAfiliacionSis: null,

                // Referencia (datos adicionales):
                IdTipoReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,
                NroReferenciaOrigen: null,
                FechaReferencia: null, // (citas)
                NroExpediente: null,

                IdProgramacion: null,

                Paciente: {
                    IdPaciente: null,
                    NroDocumento: null,
                    ApellidosNombres: null,
                    FechaNacimiento: null,
                },

                EstablecimientoOrigen: null,
            }),

            action: null,

            meta: {
                tiposServicios: [],
                origenesAtencion: [],
                especialidades: [],
                medicos: [],
                fuentesFinanciamiento: [],
                tiposFinanciamiento: [],
                tiposReferencia: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            loadingProgramacion: false,
        }
    },

    mounted() {
    },

    computed: {
        _tiposFinanciamiento() {
            return this.meta.fuentesFinanciamiento.find(item => item.value==this.form.IdFuenteFinanciamiento)?.tarifas || []
        }
    },

    methods: {
        openSearchEstablecimiento() {

        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            // if(action!=='create'){
            //     const itemTmp = JSON.parse(JSON.stringify(item));
            //     itemTmp.FechaInicioVigencia = item.FechaInicioVigencia? this.$moment(itemTmp.FechaInicioVigencia).format('YYYY-MM-DD'): null
            //     this.form.fill(itemTmp)
            // }

            if(action=='create') {
                const programacion = await this.getProgramacion(item.IdProgramacion)

                this.form.IdProgramacion = programacion.IdProgramacion
                this.form.IdTipoServicio = programacion.IdTipoServicio
                this.form.IdEspecialidad = programacion.IdEspecialidad
                this.form.IdServicioIngreso = programacion.IdServicio
                this.form.IdMedicoIngreso = programacion.IdMedico
                this.form.FechaIngreso =  this.$moment(programacion.Fecha).format('YYYY-MM-DD')
                this.form.HoraIngreso = item.HoraIngreso
                this.form.HoraFin = item.HoraEgreso

                console.log('form', this.form.data())
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getProgramacion(id) {
            try {
                this.loadingProgramacion = true
                const {data} = await this.form.get(`/externa/programaciones-medicas/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener la programación')
            } finally {
                this.loadingProgramacion = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAdmisionForm',
                }
                const {data} = await this.form.get('/externa/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log('meta', this.meta)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnóstico registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnóstico actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnóstico eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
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

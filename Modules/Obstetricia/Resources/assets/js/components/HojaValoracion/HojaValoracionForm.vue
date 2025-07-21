<template>
    <v-dialog v-model="dialog" width="800" persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <div class="pa-4">
                <table width="100%" border="1">
                    <thead>
                        <tr class="text-center bg-grey">
                            <th colspan="7">INGRESOS</th>
                        </tr>
                        <tr class="text-center bg-grey">
                            <th style="width: 55%;" colspan="3"></th>
                            <th class="form-celda"></th>
                            <th class="form-celda">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td class="vertical-text bg-grey" rowspan="3"> CAÍDAS PREVIAS</td>
                            <td colspan="2">Si</td>
                            <td>
                                <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">No</td>
                            <td>
                                  <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                   <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>

                            </td>
                        </tr>

                    </tbody>
                    <tbody>
                        <tr class="text-center">
                            <td class="vertical-text bg-grey" rowspan="7"> USO DE MEDICAMENTOS </td>
                            <td colspan="2">Ninguno</td>
                            <td>
                               <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Tranquilizantes-sedantes</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                          
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Diuréticos</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                          
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Hipotensores (no diuréticos)</td>
                            <td>
                                <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Antiparkinsorianos</td>
                            <td>
                              <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Antidepresivos</td>
                            <td>
                               <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Otros medicamentos</td>
                            <td>
                            <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                    <tbody>
                        <tr class="text-center">
                            <td class="vertical-text bg-grey" rowspan="4"> DÉFICIT SENSORIAL </td>
                            <td colspan="2">Ninguno</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Alteraciones visuales</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Alteraciones Auditivas</td>
                            <td>
                                <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold"></span>
                                 
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Extremidades (ICTUS... )</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr class="text-center">
                            <td class="vertical-text bg-grey" rowspan="2"> ESTADO MENTAL </td>
                            <td colspan="2">Orientado</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Confuso</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr class="text-center">
                            <td class="vertical-text bg-grey" rowspan="4"> DEAMBULACIÓN </td>
                            <td colspan="2">Normal</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">0</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                                <tr class="text-center">
                            <td colspan="2">Segura con ayuda</td>
                            <td>
                                <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">Insegura con ayuda/sin ayuda</td>
                            <td>
                                <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                        <tr class="text-center">
                            <td colspan="2">No deambula</td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                            <td>
                                 <div class="d-flex align-center justify-center">
                                    <span class="mr-2 font-weight-bold">1</span>
                                    <v-radio :value="1" v-model="form.caidasPrevias" color="primary" dense hide-details
                                        class="ma-0 pa-0"></v-radio>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving">Aceptar</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving">Eliminar</v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-file-document-edit',
            title: 'HOJA DE VALORACIÓN',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEstancia: null,
                IdAtencion: null,
                IdServicio: null,
                IdMedicoEnvia: null,
                IdDiagnostico: null,
                FechaRegistro: null,
                MedicoEnvia: null,
            }),

            action: null,
        }
    },

    mounted() {

    },

    computed: {
        readonly() {
            return this.action != 'create'
        },

        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
            estanciaActual: state => state.cqx.atencion.estanciaActual,
        }),

        serviciosEmergencia() {
            //return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
            return this.servicios.filter(servicio => servicio.IdTipoServicio == this.estanciaActual.IdTipoServicio)
        },

        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        evolucionDiagnosticos() {
            const diagnosticos = this.evolucionActual?.Diagnosticos || []
            return diagnosticos.map(dx => {
                return {
                    value: dx.IdDiagnostico,
                    text: `${dx.Codigo} - ${dx.Diagnostico}`
                }
            })
        }
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedicoEnvia = medico.IdMedico
            this.form.MedicoEnvia = medico.ApellidosNombres
        },

        async openForm({ action, item }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if (action != 'create') {
                this.form.fill(item)

            } else {

            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.action = null,
                this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `/emergencia/estancias` : `/emergencia/estancias/${this.form.IdEstancia}`
                const { data } = await this.form.submit(method, url)
                if (this.action == 'create') {
                    this.$toast('success', 'Derivación registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Derivación actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Derivación eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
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

<style></style>

<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- FechaRegistro -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha de Registro"
                            v-model="form.FechaRegistro"
                            hide-details="auto"
                            :error="form.errors.has('FechaRegistro')"
                            :error-messages="form.errors.get('FechaRegistro')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- IdMedicoEnvia -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Médico Ordena ${form.IdMedicoEnvia||''}`"
                            v-model="form.MedicoEnvia"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoEnvia')"
                            :error-messages="form.errors.get('IdMedicoEnvia')"
                            readonly
                        >
                            <!-- <template slot="append" v-if="!readonly">
                                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                            </template> -->
                        </v-text-field>
                    </v-col>

                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="serviciosConCamasDetalle"
                            :label="`Servicio Recibe ${form.IdServicio||''}`"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            item-text="textoConCamas"
                            item-value="IdServicio"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ><template v-slot:item="{ item }">
                            <v-list-item-content>
                                <v-list-item-title>{{ item.textoConCamas }}</v-list-item-title>
                                <v-list-item-subtitle v-if="item.TieneCamas">
                                    {{ item.CamasDisponibles }} Camas libres de {{ item.TotalCamas }}
                                </v-list-item-subtitle>
                                <v-list-item-subtitle v-else>
                                    Servicio sin camas asignadas
                                </v-list-item-subtitle>
                            </v-list-item-content>
                        </template>
                        </v-autocomplete>
                        <!-- Mensaje de error personalizado -->
                        <v-alert
                            v-if="errorMessage"
                            type="error"
                            dense
                            outlined
                            class="mt-2"
                        >
                            No hay camas disponibles en el servicio seleccionado. 
                            Coordine con Enfermería para solicitar un préstamo o liberar una cama.
                        </v-alert>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="evolucionDiagnosticos"
                            :label="`Diagnóstico ${form.IdDiagnostico||''}`"
                            v-model="form.IdDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>

                    <v-col class="12 pb-0" v-if="form.errors.has('evoluciones')">
                        <ErrorMessage :message="form.errors.get('evoluciones')" />
                    </v-col>

                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-swap-horizontal',
            title: 'DERIVACIÓN DE SERVICIO',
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
            errorMessage: '', // Para almacenar el mensaje de error
        }
    },

    mounted() {

    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },

        ...mapState({
            medicos: (state) => state.repo.maestras.medicos,
            servicios: (state) => state.repo.maestras.servicios,
            estanciaActual: (state) => state.emergencia.atencion.estanciaActual,
        }),

        serviciosEmergencia() {
            //return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
            return this.servicios.filter(servicio => servicio.IdTipoServicio==this.estanciaActual.IdTipoServicio &&
            servicio.TieneCamas) // Solo servicios con camas
        },
        serviciosConCamasDetalle() {
            return this.serviciosEmergencia.map(servicio => {
                // Crear texto descriptivo con información de camas
                const texto = servicio.TieneCamas 
                    ? `${servicio.Nombre}`
                    : servicio.Nombre;
                    
                return {
                    ...servicio,
                    textoConCamas: texto,
                    TieneCamas: servicio.TieneCamas || false,
                    CamasDisponibles: servicio.CamasDisponibles || 0,
                    TotalCamas: servicio.TotalCamas || 0
                };
            });
        },
        ...mapGetters({
            evolucionActual: 'emergencia/atencion/GET_EVOLUCION_ACTUAL',
        }),

        evolucionDiagnosticos(){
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
        handleBuscadorMedico(medico){
            this.form.IdMedicoEnvia = medico.IdMedico
            this.form.MedicoEnvia = medico.ApellidosNombres
        },

        async openForm({action, item}){
            this.form.clear()
            this.form.reset()
            this.errorMessage = ''; 
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
                this.form.FechaRegistro = this.$moment(item.FechaRegistro).format('YYYY-MM-DDTHH:mm')
            }else{
                this.form.IdAtencion = item.IdAtencion
                this.form.IdMedicoEnvia = item.IdMedicoEnvia
                this.form.MedicoEnvia = item.MedicoEnvia
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DDTHH:mm')
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.dialog = false,
            this.errorMessage = ''; 
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                this.errorMessage = ''; // Limpia mensajes anteriores
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/estancias`: `/emergencia/estancias/${this.form.IdEstancia}`
                const {data} = await this.form.submit(method, url)
                if( this.action== 'create'){
                    this.$toast('success', 'Derivación registrada!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Derivación actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Derivación eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.closeForm()
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    if (errors.IdServicio) {
                        // Verifica si el mensaje de error es específicamente de CamasDisponibles
                        if (errors.IdServicio.some(msg => msg.includes('No hay camas disponibles'))) {
                            this.errorMessage = errors.IdServicio.find(msg => msg.includes('No hay camas disponibles'));
                        } else {
                            // Otros errores de IdServicio se manejan normalmente
                            this.form.errors.set('IdServicio', errors.IdServicio);
                        }
                    }
                } else {
                    this.$toast('error', error.message);
                }
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>

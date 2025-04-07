<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="900"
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
            <v-card-text class="pt-1">
                <v-row>
                    <!-- FechaProg -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha de Programación"
                            v-model="form.FechaProg"
                            hide-details="auto"
                            :error="form.errors.has('FechaProg')"
                            :error-messages="form.errors.get('FechaProg')"
                        ></v-text-field>
                    </v-col>

                    <!-- SolicitudSop -->
                    <v-col cols="12" sm="6">
                        <SolicitudSop
                            :form="form"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('SolicitudSop.IdSolicitudSop')"
                            v-html="form.errors.get('SolicitudSop.IdSolicitudSop')"
                        ></div>
                    </v-col>

                    <!-- IdAtencion -->
                    <v-col cols="12" md="6">
                        <Cuenta
                            :form="form"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Atencion.IdAtencion')"
                            v-html="form.errors.get('Atencion.IdAtencion')"
                        ></div>
                    </v-col>

                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <Diagnosticos
                            :form="form"
                            formKey="Diagnosticos"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Diagnosticos')"
                            v-html="form.errors.get('Diagnosticos')"
                        ></div>
                    </v-col>
                    <!-- Procedimientos -->
                    <v-col cols="12">
                        <Procedimientos
                            :form="form"
                            formKey="Procedimientos"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Procedimientos')"
                            v-html="form.errors.get('Procedimientos')"
                        ></div>
                    </v-col>
                    <!-- Cirujanos -->
                    <v-col cols="12" md="6">
                        <Cirujanos
                            :form="form"
                            formKey="Cirujanos"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Cirujanos')"
                            v-html="form.errors.get('Cirujanos')"
                        ></div>
                    </v-col>
                    <!-- Anestesiologos -->
                    <v-col cols="12" md="6">
                        <Anestesiologos
                            :form="form"
                            formKey="Anestesiologos"
                            :readonly="readonly"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Anestesiologos')"
                            v-html="form.errors.get('Anestesiologos')"
                        ></div>
                    </v-col>
                    <!-- IdEspecialidad -->
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            :items="meta.especialidades"
                            label="Especialidad"
                            v-model="form.IdEspecialidad"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidad')"
                            :error-messages="form.errors.get('IdEspecialidad')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoAnestesia -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :items="meta.tiposAnestesia"
                            label="Tipo de anestesia"
                            v-model="form.IdTipoAnestesia"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoAnestesia')"
                            :error-messages="form.errors.get('IdTipoAnestesia')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- IdSala -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="meta.salas"
                            label="Sala"
                            v-model="form.IdSala"
                            hide-details="auto"
                            :error="form.errors.has('IdSala')"
                            :error-messages="form.errors.get('IdSala')"
                            :readonly="readonly"
                            @change="() => {
                                this.form.Orden = null
                                this.getDisponibilidadSala()
                            }"
                        ></v-select>
                    </v-col>
                    <!-- Orden -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="ordenOptions"
                            :item-text="item => `N° ${item.Orden}`"
                            item-value="Orden"
                            label="Orden"
                            v-model="form.Orden"
                            hide-details="auto"
                            :error="form.errors.has('Orden')"
                            :error-messages="form.errors.get('Orden')"
                            :readonly="readonly"
                            :item-disabled="disableOption"
                        ></v-select>
                    </v-col>
                    <!-- TiempoHoras -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Tiempo en horas"
                            v-model="form.TiempoHoras"
                            hide-details="auto"
                            :error="form.errors.has('TiempoHoras')"
                            :error-messages="form.errors.get('TiempoHoras')"
                            placeholder="00:00"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Observaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined
                            rows="2"
                            label="Observaciones"
                            v-model="form.Observaciones"
                            hide-details="auto"
                            :error="form.errors.has('Observaciones')"
                            :error-messages="form.errors.get('Observaciones')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="cqx"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>
//import Cuenta from '../Programacion/Cuenta.vue'
import Cuenta from '../Programacion/Cuenta.vue'
import Diagnosticos from '../Programacion/Diagnosticos.vue'
import Procedimientos from '../Programacion/Procedimientos.vue'
import Cirujanos from '../Programacion/Cirujanos.vue'
import Anestesiologos from '../Programacion/Anestesiologos.vue'
import SolicitudSop from '../Programacion/SolicitudSop.vue'

export default {
    components: {
        Cuenta,
        Diagnosticos,
        Procedimientos,
        Cirujanos,
        Anestesiologos,
        SolicitudSop,
    },
    data() {
        return {
            icon: 'mdi-calendar-account-outline',
            title: 'CQX - PROGRAMACIÓN',
            apiResource: '/cqx/programaciones',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdProgramacion: null,
                FechaProg: null,
                IdSolicitudSop: null,
                IdEspecialidad: null,
                IdTipoAnestesia: null,

                Diagnosticos: [],
                Procedimientos: [],
                Cormobilidades: [],
                Cirujanos: [],
                Anestesiologos: [],

                IdSala: null,
                Orden: null,
                TiempoHoras: null,
                TiempoMinutos: null,
                Observaciones: null,


                // Cuenta de hospitalizacion
                Atencion: {
                    IdAtencion: null,
                    IdCuenta: null,
                    ApellidosNombres: null,
                    Edad: null,
                    Sexo: null,
                    NumeroHistoria: null,
                    NumeroArchivo: null,
                },

                SolicitudSop: {
                    IdSolicitudSop: null,
                    IdPaciente: null,
                    Paciente: null,
                    ServicioOrigen: null,
                    IdCirujano: null,
                    Cirujano: null,
                    NumeroHistoria: null,
                    NumeroArchivo: null,
                }
            }),

            action: null,

            meta: {
                tiposAnestesia: [],
                especialidades: [],
                salas: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            cuentas: [],
            loadingCuentas: false,


            tab: 'diagnosticos',
            tabs: [
                { text: 'Diagnósticos', value: 'diagnosticos' },
                { text: 'Procedimientos', value: 'procedimientos' },
                { text: 'Comorbilidades', value: 'comorbilidades' },
                { text: 'Cirujanos', value: 'cirujanos' },
                { text: 'Anestesiologos', value: 'anestesiologos' },
            ],


            ordenOptions: [],

            loadingDisponibilidadSala: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        }
    },

    methods: {


        disableOption(item) {
            return item.Disponible==false
        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            if(this.action!=='create'){
                const programacion = await this.getProgramacion(item.IdProgramacion)
                if(programacion) {
                    programacion.FechaProg = this.$moment(programacion.FechaProg).format('YYYY-MM-DD')
                    this.form.fill(programacion)
                    this.getDisponibilidadSala()
                }
            }else {
                // this.form.FechaProg = this.$moment('2024-03-01').format('YYYY-MM-DD')
                this.form.FechaProg = this.$moment().format('YYYY-MM-DD')
                this.form.SolicitudSop = item.SolicitudSop
                this.form.Diagnosticos = item.Diagnosticos
                this.form.Procedimientos = item.Procedimientos
                this.form.Cirujanos = item.Cirujanos

                this.form.Atencion = item.Atencion
                this.form.Paciente = item.Paciente



                

            }

        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getProgramacion(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la programación')
                return null
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaProgramacionForm',
                }
                const {data} = await this.form.get('/cqx/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdProgramacion}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Programación registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Programación actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Programación eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getDisponibilidadSala() {
            try {
                this.loadingOrdenOptions = true
                const params = {
                    service: 'getDisponibilidadSala',
                    Fecha: this.form.FechaProg,
                    IdSala: this.form.IdSala,
                    IdProgramacion: this.form.IdProgramacion,
                }
                const {data} = await this.form.get('/cqx/common', {params})
                this.ordenOptions = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los la disponibilidad del orden de la sala')
            } finally {
                this.loadingOrdenOptions = false
            }
        },
    }
}
</script>

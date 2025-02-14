<template>
    <v-card outlined>
        <v-card-title>
            {{  title }}
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6">
                    <v-row>
                        <!-- InicioAnestesia -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Anestesia - Inicio"
                                v-model="form.InicioAnestesia"
                                hide-details="auto"
                                :error="form.errors.has('InicioAnestesia')"
                                :error-messages="form.errors.get('InicioAnestesia')"
                            ></v-text-field>
                        </v-col>

                        <!-- FinAnestesia -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Anestesia - Fin"
                                v-model="form.FinAnestesia"
                                hide-details="auto"
                                :error="form.errors.has('FinAnestesia')"
                                :error-messages="form.errors.get('FinAnestesia')"
                            ></v-text-field>
                        </v-col>

                        <!-- InicioCirugia -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Cirugía - Inicio"
                                v-model="form.InicioCirugia"
                                hide-details="auto"
                                :error="form.errors.has('InicioCirugia')"
                                :error-messages="form.errors.get('InicioCirugia')"
                            ></v-text-field>
                        </v-col>

                        <!-- FinCirugia -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Cirugía - Fin"
                                v-model="form.FinCirugia"
                                hide-details="auto"
                                :error="form.errors.has('FinCirugia')"
                                :error-messages="form.errors.get('FinCirugia')"
                            ></v-text-field>
                        </v-col>

                        <!-- UltimoAnestEnSala -->
                        <v-col cols="12" class="d-flex">
                            <span class="font-weight-bold pt-1 ml-3">¿Fue usted el último anestesiólogo en la sala?</span>
                            <div style="width: 100px;" class="ml-2">
                                <v-switch dense outlined
                                    class="custom-switch"
                                    :label="form.UltimoAnestEnSala? 'SI': 'NO'"
                                    v-model="form.UltimoAnestEnSala"
                                    hide-details="auto"
                                    :error="form.errors.has('UltimoAnestEnSala')"
                                    :error-messages="form.errors.get('UltimoAnestEnSala')"
                                    @change="changeUltimoAnestEnSala"
                                    ref="UltimoAnestEnSala"
                                ></v-switch>
                            </div>
                        </v-col>

                        <!-- IdUltimoAnestesiologo -->
                        <v-col cols="12" class="d-flex">
                            <v-autocomplete dense outlined
                                :items="medicos"
                                item-value="IdEmpleado"
                                item-text="text"
                                label="Ultimo Anestesiólogo"
                                v-model="form.IdUltimoAnestesiologo"
                                hide-details="auto"
                                :error="form.errors.has('IdUltimoAnestesiologo')"
                                :error-messages="form.errors.get('IdUltimoAnestesiologo')"
                            ></v-autocomplete>
                        </v-col>

                        <!-- IdTipoAnestesiaAplicada -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="tiposAnestesia"
                                label="Anestesia aplicada"
                                v-model="form.IdTipoAnestesiaAplicada"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoAnestesiaAplicada')"
                                :error-messages="form.errors.get('IdTipoAnestesiaAplicada')"
                            ></v-select>
                        </v-col>

                        <!-- OtraAnestesiaAplicada -->
                        <v-col cols="12">
                            <v-textarea dense outlined
                                rows="1"
                                label="Otra anestesia aplicada"
                                v-model="form.OtraAnestesiaAplicada"
                                hide-details="auto"
                                :error="form.errors.has('OtraAnestesiaAplicada')"
                                :error-messages="form.errors.get('OtraAnestesiaAplicada')"
                            ></v-textarea>
                        </v-col>

                        <!-- Grafica -->
                        <!-- <v-col cols="12" sm="6">
                            <v-btn-toggle dense>
                                <v-btn :class="{ 'primary': !!form.Grafica }">
                                    GRAFICA
                                </v-btn>
                                <v-btn class="primary" @click="openUploadGrafica()" v-if="!form.Grafica">
                                    <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                                </v-btn>
                                <v-btn class="primary" @click="deleteUploadGrafica()" v-else>
                                    <v-icon class="white--text" dark>mdi-delete</v-icon>
                                </v-btn>
                            </v-btn-toggle>

                            <div class="red--text text-caption ml-3"
                                v-if="form.errors.has('Grafica')"
                                v-html="form.errors.get('Grafica')"
                            ></div>
                        </v-col> -->

                        <!-- Balance -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                rows="1"
                                label="Balance"
                                v-model="form.Balance"
                                hide-details="auto"
                                :error="form.errors.has('Balance')"
                                :error-messages="form.errors.get('Balance')"
                            ></v-text-field>
                        </v-col>

                    </v-row>
                </v-col>
                <v-col cols="12" md="6">
                    <v-row>
                        <!-- Induccion -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3"
                                label="Inducción"
                                v-model="form.Induccion"
                                hide-details="auto"
                                :error="form.errors.has('Induccion')"
                                :error-messages="form.errors.get('Induccion')"
                            ></v-textarea>
                        </v-col>
                        <!-- Mantenimiento -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3"
                                label="Mantenimiento"
                                v-model="form.Mantenimiento"
                                hide-details="auto"
                                :error="form.errors.has('Mantenimiento')"
                                :error-messages="form.errors.get('Mantenimiento')"
                            ></v-textarea>
                        </v-col>
                        <!-- RecuperacionPostAnestesica -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3"
                                label="Recuperacion pos anestésica"
                                v-model="form.RecuperacionPostAnestesica"
                                hide-details="auto"
                                :error="form.errors.has('RecuperacionPostAnestesica')"
                                :error-messages="form.errors.get('RecuperacionPostAnestesica')"
                            ></v-textarea>
                        </v-col>
                        <!-- CondicionAbandonarSop -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3"
                                label="Condiciones al abandonar SOP"
                                v-model="form.CondicionAbandonarSop"
                                hide-details="auto"
                                :error="form.errors.has('CondicionAbandonarSop')"
                                :error-messages="form.errors.get('CondicionAbandonarSop')"
                            ></v-textarea>
                        </v-col>
                        <!-- Indicaciones -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="3"
                                label="Indicaciones"
                                v-model="form.Indicaciones"
                                hide-details="auto"
                                :error="form.errors.has('Indicaciones')"
                                :error-messages="form.errors.get('Indicaciones')"
                            ></v-textarea>
                        </v-col>
            
                        <!-- IdDestinoPaciente -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="destinosPaciente"
                                label="Destino del paciente"
                                v-model="form.IdDestinoPaciente"
                                hide-details="auto"
                                :error="form.errors.has('IdDestinoPaciente')"
                                :error-messages="form.errors.get('IdDestinoPaciente')"
                                @change="() => {
                                    form.IdServicioDestino = null
                                    form.OtroDestinoPaciente = null
                                }"
                            ></v-select>
                        </v-col>
                        <!-- IdServicioDestino -->
                        <v-col cols="12" v-if="form.IdDestinoPaciente==4">
                            <v-autocomplete dense outlined
                                :items="serviciosHos"
                                label="Servicio de destino"
                                v-model="form.IdServicioDestino"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioDestino')"
                                :error-messages="form.errors.get('IdServicioDestino')"
                            ></v-autocomplete>
                        </v-col>
                        <!-- OtroDestinoPaciente -->
                        <v-col cols="12" v-if="form.IdDestinoPaciente==5">
                            <v-textarea dense outlined
                                rows="1"
                                label="Otro destino del paciente"
                                v-model="form.OtroDestinoPaciente"
                                hide-details="auto"
                                :error="form.errors.has('OtroDestinoPaciente')"
                                :error-messages="form.errors.get('OtroDestinoPaciente')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
            <v-row>
                
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <v-spacer></v-spacer>
            <!-- <v-btn color="warning" @click="submitForm">Firmar</v-btn> -->
            <v-btn color="info" @click="goReport()"
                v-if="form.IdReporteAnestesiologo"
            >Documento</v-btn>

            <v-btn
                color="success"
                @click="onUpdate()"
                :loading="saving"
                v-if="form.IdReporteAnestesiologo"
            >Actualizar</v-btn>

            <v-btn
                color="cqx"
                @click="onSave()"
                :loading="saving"
                v-if="!form.IdReporteAnestesiologo"
            >Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue'
import Procedimientos from './Procedimientos.vue'
import Drenajes from './Drenajes.vue'
import { mapState } from 'vuex'
export default {
    components: {
        Diagnosticos,
        Procedimientos,
        Drenajes,
    },

    data() {
        return {
            title: 'Reporte Anestesiólogo',
            apiResource: '/cqx/reporte-anestesiologo',
            saving: false,

            form: new Form({
                IdReporteAnestesiologo: null,
                IdProgramacion: null,

                InicioAnestesia: null,
                FinAnestesia: null,
                InicioCirugia: null,
                FinCirugia: null,

                UltimoAnestEnSala: false,
                IdUltimoAnestesiologo: null,
                IdTipoAnestesiaAplicada: null,
                OtraAnestesiaAplicada: null,

                Induccion: null,
                Mantenimiento: null,
                RecuperacionPostAnestesica: null,
                CondicionAbandonarSop: null,
                Indicaciones: null,
                IdDestinoPaciente: null,
                IdServicioDestino: null,
                OtroDestinoPaciente: null,

                Grafica: null,
                Balance: null,
            }),
        }
    },

    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,

            programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,

            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,


        }),

        serviciosHos() {
            return this.servicios.filter(x => x.IdTipoServicio==3)
        }
    },

    watch: {
        'reporteAnestesiologo': {
            handler(value) {
                if(value?.IdReporteAnestesiologo) {
                    let reporte = JSON.parse(JSON.stringify(value))
                    reporte.InicioAnestesia = this.$moment(reporte.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinAnestesia = this.$moment(reporte.FinAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.InicioCirugia = this.$moment(reporte.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinCirugia = this.$moment(reporte.FinCirugia).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(reporte)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                    this.form.InicioAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.InicioCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                }
            },
            immediate: true
        }
    },

    methods: {
        goReport() {
            const url = `${this.apiResource}/${this.form.IdReporteAnestesiologo}/report`
            window.open(url, '_blank')
        },

        changeUltimoAnestEnSala(value) {
            if(value===true){
                let IdEmpleado = this.$user().IdEmpleado
                // IdEmpleado = 4526
                const medico = this.medicos.find(x => x.IdEmpleado==IdEmpleado)
                if(medico) {
                    this.form.IdUltimoAnestesiologo = medico.IdEmpleado
                }else {
                    this.$nextTick(() => {
                        this.form.UltimoAnestEnSala = false
                    })
                    this.$toast('warning', 'No se encontro su usuario en el listado de médicos')
                }
            } 
        },

        deleteUploadGrafica() {
            this.form.Grafica = null
        },

        openUploadGrafica() {
            const input = document.createElement('input')
            input.type = 'file'
            input.style.display = 'none'
            input.accept = 'image/*'

            document.body.appendChild(input)
            input.click()

            const vm = this
            input.onchange = (e) => {
                const file = e.target.files[0]
                var reader = new FileReader();
                reader.onload = function(event) {
                    const contenidoBase64 = event.target.result;
                    vm.form.Grafica = contenidoBase64
                    document.body.removeChild(input);
                };
                reader.readAsDataURL(file);
            }

        },

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo guardado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },

        async onUpdate() {
            try {
                this.saving = true
                const {data} = await this.form.put(`${this.apiResource}/${this.form.IdReporteAnestesiologo}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo actualizado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
    .custom-switch {
        margin-top: 0px;
    }

    .custom-switch >>> label {
        margin-bottom: 0px;
    }
</style>

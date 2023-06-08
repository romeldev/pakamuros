<template>
    <div>
        <v-card :loading="loading" outlined width="480" class="mx-auto">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
            </v-card-title>

            <v-divider class="my-0"></v-divider>

            <v-card-text>
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Alta"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                            :disabled="isUpdate"
                        ></v-text-field>
                    </v-col>

                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            readonly
                            :label="`Medico ${form.IdMedico?? ''}`"
                            :value="form.Medico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            :disabled="isUpdate"
                        ></v-text-field>
                    </v-col>

                    <!-- IdTipo -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.tiposAlta"
                            item-text="text2"
                            label="Tipo Alta"
                            v-model="form.IdTipo"
                            hide-details="auto"
                            :error="form.errors.has('IdTipo')"
                            :error-messages="form.errors.get('IdTipo')"
                        ></v-select>
                    </v-col>

                    <!-- IdDestino -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.destinosAtencion"
                            item-text="text2"
                            :label="`Destino ${this.form.IdDestino || ''}`"
                            v-model="form.IdDestino"
                            hide-details="auto"
                            :error="form.errors.has('IdDestino')"
                            :error-messages="form.errors.get('IdDestino')"
                        ></v-select>
                    </v-col>

                    <!-- IdCondicion -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.condicionesAlta"
                            item-text="text2"
                            label="Condicion Alta"
                            v-model="form.IdCondicion"
                            hide-details="auto"
                            :error="form.errors.has('IdCondicion')"
                            :error-messages="form.errors.get('IdCondicion')"
                        ></v-select>
                    </v-col>

                     <!-- Pronostico -->
                    <v-col cols="12">
                        <v-textarea dense rows="1" outlined
                            label="Pronostico"
                            v-model="form.Pronostico"
                            hide-details="auto"
                            :error="form.errors.has('Pronostico')"
                            :error-messages="form.errors.get('Pronostico')"
                        ></v-textarea>
                    </v-col>

                    <!-- OpQuirurgicas -->
                    <v-col cols="12">
                        <v-textarea dense rows="3" outlined
                            :items="meta.condicionesAlta"
                            item-text="text2"
                            label="Operaciones Quirurgicas"
                            v-model="form.OpQuirurgicas"
                            hide-details="auto"
                            :error="form.errors.has('OpQuirurgicas')"
                            :error-messages="form.errors.get('OpQuirurgicas')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn @click="generaHistoria()" outlined v-if="isUpdate">
                    Historia
                </v-btn>

                <v-btn @click="generaEpicrisis()" outlined v-if="isUpdate">
                    <v-icon left>mdi-printer</v-icon>
                    Epicrisis
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn color="success" @click="onSave()"
                    :loading="saving"
                    v-if="form.IdMedico==$user().IdMedico"
                >
                    Guardar
                </v-btn>
            </v-card-actions>
        </v-card>
    </div>
</template>

<script>
import { mapState } from 'vuex'

export default {

    data() {
        return {
            icon: 'mdi-door-open',
            title: 'ALTA MÉDICA',
            saving: false,
            loading: false,
            form: new Form({
                IdAlta: null,
                IdAtencion: null,
                IdDestino: null,
                IdTipo: null,
                IdCondicion: null,
                IdMedico: null,
                Fecha: null,
                Pronostico: null,
                OpQuirurgicas: null,
                Fecha: null,

                Meta: null,
            }),

            meta: {
                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
            },
            pronosticos: ['BUENO', 'MALO', 'INTERMEDIO', 'RESERVADO']
        }
    },

    computed: {
         ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.atencion.paciente,
            estancias: (state) => state.emergencia.atencion.estancias,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio==2)
        },

        serviciosEmergenciaValues() {
            return this.serviciosEmergencia.map(x => x.value)
        },

        isUpdate() {
            return !!this.form.IdAlta
        }

    },

    mounted() {
        this.getMeta()
        this.getPreAlta()
    },

    methods: {
        generaEpicrisis() {
            window.open(`/emergencia/atenciones/${this.atencion.IdAtencion}/epicrisis`,'_blank');
        },

        generaHistoria() {
            window.open(`/emergencia/admisiones/${this.atencion.IdAtencion}/historia`,'_blank');
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAltaForm'
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getPreAlta() {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${this.atencion.IdAtencion}/prealta`)
                let res = data.data
                res.Fecha = res.Fecha? this.$moment(res.Fecha).format('YYYY-MM-DD HH:mm'): this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.fill(res)


                if(this.form.IdAlta){
                    console.log('modo edicion')
                }else {
                    console.log('modo creacion')
                    if(this.$user().IdMedico){
                        this.form.IdMedico = this.$user().IdMedico
                        this.form.Medico = this.$user().ApellidosNombres
                    }
                }

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener los datos de la alta')
            } finally {
                this.loading = false
            }
        },

        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/emergencia/atenciones/${this.atencion.IdAtencion}/prealta`)
                this.$toast('success', 'Datos guardados!')
                let res = data.data
                res.Fecha = res.Fecha? this.$moment(res.Fecha).format('YYYY-MM-DD HH:mm'): this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.fill(res)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>

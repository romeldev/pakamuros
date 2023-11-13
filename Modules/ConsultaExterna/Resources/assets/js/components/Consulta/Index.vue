<template>

    <v-card outlined>
        <v-row no-gutters>
            <v-col cols="12" md="6">
                <Antecedentes :form="form" :readonly="readonly" />
            </v-col>
            <v-col cols="12" md="6" :class="$vuetify.breakpoint.smAndDown? 'col-border-top' :'col-border-left'">
                <Anamnesis :form="form" :readonly="readonly" />
            </v-col>
            <v-col cols="12" class="col-border-top">
                <ExamenFisico :form="form" :readonly="readonly" />
            </v-col>

          

            <!-- habilitar materno -->
            <v-col cols="12" v-if="servicioIngreso.UsaModuloMaterno">
                <v-divider class="ma-0"></v-divider>
                <v-card flat tile>
                    <v-card-text>
                        <v-row>
                            <v-col cols="12" sm="4">
                                <v-select dense outlined
                                    :items="condicionesMaterna"
                                    label="Condicion Materna"
                                    v-model="form.IdCondicionMaterna"
                                    hide-details="auto"
                                    :error="form.errors.has('IdCondicionMaterna')"
                                    :error-messages="form.errors.get('IdCondicionMaterna')"
                                ></v-select>
                            </v-col>

                            <v-col cols="12" sm="4">
                                <v-text-field dense outlined v-if="form.IdCondicionMaterna === 1"
                                    type="date"
                                    label="Fecha probable de parto"
                                    v-model="form.FechaProbableParto"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaProbableParto')"
                                    :error-messages="form.errors.get('FechaProbableParto')"
                                ></v-text-field>
                                <v-text-field dense outlined v-if="form.IdCondicionMaterna === 2"
                                    type="date"
                                    label="Fecha de parto"
                                    v-model="form.FechaParto"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaParto')"
                                    :error-messages="form.errors.get('FechaParto')"
                                ></v-text-field>
                            </v-col>

                            <!-- <v-col cols="12" sm="4">
                                <v-checkbox dense class="mx-3"
                                    label="Paciente Gestante"
                                    v-model="PacienteEsGestante"
                                    hide-details="auto"
                                    :error="form.errors.has('PacienteEsGestante')"
                                    :error-messages="form.errors.get('PacienteEsGestante')"
                                    disabled
                                ></v-checkbox>
                            </v-col>
                            <v-col cols="12" sm="4">
                                <v-checkbox dense class="mx-3"
                                    :label="`Control Gestante ${form.IdControlGestante? 'ID: '+form.IdControlGestante: ''}`"
                                    v-model="form.EsControlGestante"
                                    hide-details="auto"
                                    :error="form.errors.has('EsControlGestante')"
                                    :error-messages="form.errors.get('EsControlGestante')"
                                    :readonly="readonly"
                                ></v-checkbox>
                            </v-col>
                            <v-col cols="12" sm="4">
                                <v-text-field dense outlined
                                    label="IdPeriodoGestante"
                                    v-model="form.IdPeriodoGestante"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPeriodoGestante')"
                                    :error-messages="form.errors.get('IdPeriodoGestante')"
                                    :readonly="readonly"
                                >
                                    <template #append-outer>
                                        <v-icon small @click="onDeletePeriodoMaterno()">mdi-delete</v-icon>
                                    </template>
                                </v-text-field>
                            </v-col> -->

                            <!-- <pre>
                                {{
                                    {
                                        PacienteEsGestante: PacienteEsGestante,
                                        IdPeriodoGestante: form.IdPeriodoGestante,
                                        IdControlGestante: form.IdControlGestante,
                                        EsControlGestante: form.EsControlGestante,
                                    }
                                }}
                            </pre> -->
                        </v-row>
                    </v-card-text>
                </v-card>
            </v-col>

        </v-row>
        <v-divider class="ma-0"></v-divider>
        <!-- <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <pre>{{ {
                        EsFestante: form.EsGestante,
                        EsControl: form.EsControl,
                    } }}</pre>
                </v-col>
            </v-row>
        </v-card-text> -->
        <v-card-actions>
            <span v-if="dataChanged" class="orange--text font-weight-medium">Nuevos cambios en la información...</span>
            <v-spacer></v-spacer>
            <v-btn class="primary"
                @click="onSave()"
                :loading="saving"
                :disabled="readonly"
                :class="{ 'heartbeat-chip': dataChanged }"
            >Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Antecedentes from './Antecedentes.vue'
import Anamnesis from './Anamnesis.vue'
import ExamenFisico from './ExamenFisico.vue'
import { mapState } from 'vuex'

export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        consulta: { type: Object },
    },
    components: {
        Antecedentes,
        Anamnesis,
        ExamenFisico,
    },

    data() {
        return {
            saving: false,
            form: new Form({
                Antecedentes: {
                    Quirurgicos: null,
                    Patologicos: null,
                    Obstetricos: null,
                    Alergicos: null,
                    Familiares: null,
                    Otros: null,
                },
                Anamnesis: {
                    MotivoConsulta: null,
                    TiempoEnfermedad: null,
                    Relato: null,
                },
                EF: {
                    General: null,
                    Cardiovascular: null,
                    Neurologico: null,
                    Locomotor: null,
                    Respiratorio: null,
                    Abdomen: null,
                    Genitourinario: null,
                    Otros: null,
                },
                
                IdPeriodoGestante: null,
                IdCondicionMaterna: null, // 0: No gestante, 1: Gestante, 2: Puerpera
                FechaProbableParto: null,
                FechaParto: null,
            }),

            formData: null,


            condicionesMaterna: [
                { value: 0, text: 'No gestante' },
                { value: 1, text: 'Gestante' },
                { value: 2, text: 'Puerpera' },
            ]
        }
    },

    computed: {
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        },

        servicioIngreso() {
            const servicio = this.servicios.find(s => s.IdServicio === this.atencion.IdServicioIngreso)
            return servicio
        },

        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
            PacienteEsGestante: (state) => state.externa.atencion.paciente.EsGestante,
        }),
    },

    watch: {
        dataChanged: {
            inmediate: true,
            handler(value) {
                this.$store.commit('externa/atencion/SET_CAN_NAV_CE', !value)
            }
        },

        consulta: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
                    console.log('consulta', value)
                    this.formData = {
                         Antecedentes: {
                            Quirurgicos: value.Antecedentes?.Quirurgicos || '',
                            Patologicos: value.Antecedentes?.Patologicos || '',
                            Obstetricos: value.Antecedentes?.Obstetricos || '',
                            Alergicos: value.Antecedentes?.Alergicos || '',
                            Familiares: value.Antecedentes?.Familiares || '',
                            Otros: value.Antecedentes?.Otros || '',
                        },
                        Anamnesis: {
                            MotivoConsulta: value.Anamnesis?.MotivoConsulta || '',
                            TiempoEnfermedad: value.Anamnesis?.TiempoEnfermedad || '',
                            Relato: value.Anamnesis?.Relato || '',
                        },
                        EF: {
                            General: value.EF?.General || '',
                            Cardiovascular: value.EF?.Cardiovascular || '',
                            Neurologico: value.EF?.Neurologico || '',
                            Locomotor: value.EF?.Locomotor || '',
                            Respiratorio: value.EF?.Respiratorio || '',
                            Abdomen: value.EF?.Abdomen || '',
                            Genitourinario: value.EF?.Genitourinario || '',
                            Otros: value.EF?.Otros || '',
                        },

                        IdPeriodoGestante: value.IdPeriodoGestante,
                        IdCondicionMaterna: value.IdCondicionMaterna,
                        FechaProbableParto: value.FechaProbableParto,
                        FechaParto: value.FechaParto,
                    }
                    this.form.fill( JSON.parse(JSON.stringify(this.formData)) )
                }
            }
        }
    },



    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/externa/atenciones/${this.atencion.IdAtencion}/consulta`)
                this.$store.commit('externa/atencion/SET_CONSULTA', data.data)
                this.$toast('success', 'Datos de consulta guardados!')

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos de la consulta')
            } finally {
                this.saving = false
            }
        },

        onDeletePeriodoMaterno() {
            console.warn('onDeletePeriodoMaterno', this.form.IdPeriodo)
        }
    }
}
</script>

<style scoped>

    .col-border-top {
        border-top: 1px solid #e0e0e0;
    }
    .col-border-left {
        border-left: 1px solid #e0e0e0;
    }


    
    @keyframes heartbeat {
        0% {
            transform: scale(1);
            /* background-color: red; */
        }
        50% {
            transform: scale(1.2);
            /* background-color: yellow; */
        }
        100% {
            transform: scale(1);
            /* background-color: blue; */
        }
    }

    .heartbeat-chip {
        animation: heartbeat 1s infinite;
    }

</style>

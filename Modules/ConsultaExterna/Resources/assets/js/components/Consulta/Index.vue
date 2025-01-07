<template>
    <v-card outlined>
        <v-row no-gutters>
            <v-col cols="12" md="6">
                <Antecedentes :form="form" :readonly="readonly" />
            </v-col>
            <v-col cols="12" md="6" :class="$vuetify.breakpoint.smAndDown ? 'col-border-top' : 'col-border-left'">
                <Anamnesis :form="form" :readonly="readonly" />
            </v-col>
            <v-col cols="12" class="col-border-top">
                <ExamenFisico :form="form" :readonly="readonly" />
            </v-col>
            <!-- <v-col cols="12" class="col-border-top">
                <FuncionesFisiologicas :form="form" :readonly="readonly" />
            </v-col> -->
            <v-col cols="12" class="col-border-top" v-if="atencion.Paciente.IdTipoSexo == 2">
                <ExamenGestante :form="form" :readonly="readonly" />
            </v-col>
        </v-row>
        <v-divider class="ma-0"></v-divider>
        <!-- <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <pre>{{ form.data() }}</pre>
                </v-col>
                <v-col cols="12" sm="6">
                    <pre>{{ formData }}</pre>
                </v-col>
            </v-row>
        </v-card-text> -->
        <v-card-actions>
            <span v-if="dataChanged" class="orange--text font-weight-medium">Nuevos cambios en la información...</span>
            <v-spacer></v-spacer>
            <v-btn class="primary" @click="onSave()" :loading="saving" :disabled="readonly"
                :class="{ 'heartbeat-chip': dataChanged }">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Antecedentes from './Antecedentes.vue'
import Anamnesis from './Anamnesis.vue'
import ExamenFisico from './ExamenFisico.vue'
import ExamenGestante from './ExamenGestante.vue'
// import FuncionesFisiologicas from './FuncionesFisiologicas.vue'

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
        ExamenGestante,
        // FuncionesFisiologicas,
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
                    FuncionesBiologicas: null,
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
                Gestante: {
                    IdCondicionMaterna: null,
                    AlturaUterina: null,
                    FechaUltimaMenstruacion: null,
                    FechaProbableParto: null,
                    FechaParto:null,
                    EdadGestacionalSemanas: null,
                    EdadGestacionalDias: null,

                },
                // FuncionesFisiologicas: {
                //     Suenio: null,
                //     Diuresis: null,
                //     Hidratacion: null,
                //     Deposiciones: null,
                //     Alimentacion: null,
                //     Catarsis: null,
                // }
            }),

            formData: null,
        }
    },

    computed: {
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        }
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
                if (value) {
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
                            FuncionesBiologicas: value.Anamnesis?.FuncionesBiologicas || '',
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
                        Gestante: {
                            IdCondicionMaterna: value.Gestante?.IdCondicionMaterna,
                            FechaUltimaMenstruacion: value.Gestante?.FechaUltimaMenstruacion || null,
                            FechaProbableParto: value.Gestante?.FechaProbableParto || null,
                            FechaParto: value.Gestante?.FechaParto || null,
                            AlturaUterina: value.Gestante?.AlturaUterina || null,
                            EdadGestacionalSemanas: value.Gestante?.EdadGestacionalSemanas || null,
                            EdadGestacionalDias: value.Gestante?.EdadGestacionalDias || null,
                        }
                    }

                    console.warn(this.formData)

                    this.form.fill(JSON.parse(JSON.stringify(this.formData)))
                }
            }
        }
    },



    methods: {
        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put(`/externa/atenciones/${this.atencion.IdAtencion}/consulta`)
                this.$store.commit('externa/atencion/SET_CONSULTA', data.data)
                this.$toast('success', 'Datos de consulta guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos de la consulta')
            } finally {
                this.saving = false
            }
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

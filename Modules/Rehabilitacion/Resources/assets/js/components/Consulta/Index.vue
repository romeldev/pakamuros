<template>
    <v-card outlined>
        <v-row no-gutters>
            <v-col cols="12" md="12">
                <Anamnesis :form="form" :readonly="readonly" />
            </v-col>
            <v-col cols="12" class="col-border-top" v-if="atencion.Paciente.IdTipoSexo == 2">
                <ExamenGestante :form="form" :readonly="readonly" />
            </v-col>
        </v-row>
        <v-divider class="ma-0"></v-divider>
        <v-card-actions>
            <span v-if="dataChanged" class="orange--text font-weight-medium">Nuevos cambios en la información...</span>
            <v-spacer></v-spacer>
            <v-btn class="primary" @click="onSave()" :loading="saving" :disabled="readonly"
                :class="{ 'heartbeat-chip': dataChanged }">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Anamnesis from './Anamnesis.vue'
import ExamenGestante from './ExamenGestante.vue'

export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        consulta: { type: Object },
    },
    components: {
        Anamnesis,
        ExamenGestante,
    },

    data() {
        return {
            saving: false,
            form: new Form({
                Anamnesis: {
                    MotivoConsulta: null,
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
                this.$store.commit('rehabilitacion/atencion/SET_CAN_NAV_REH', !value)
            }
        },

        consulta: {
            immediate: true,
            deep: true,
            handler(value) {
                if (value) {
                    this.formData = {
                        Anamnesis: {
                            MotivoConsulta: value.Anamnesis?.MotivoConsulta || '',
                            TiempoEnfermedad: value.Anamnesis?.TiempoEnfermedad || '',
                            Relato: value.Anamnesis?.Relato || '',
                            FuncionesBiologicas: value.Anamnesis?.FuncionesBiologicas || '',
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
                const { data } = await this.form.put(`/rehabilitacion/atenciones/${this.atencion.IdAtencion}/consulta`)
                this.$store.commit('rehabilitacion/atencion/SET_CONSULTA', data.data)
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
        animation: heartbeat 1.2s infinite;
    }
</style>

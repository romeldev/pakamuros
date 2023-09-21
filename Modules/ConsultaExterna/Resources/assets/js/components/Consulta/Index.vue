<template>
    <v-row>
        <v-col cols="12" md="8">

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
                </v-row>
                <v-divider class="ma-0"></v-divider>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn class="primary" @click="onSave()" :loading="saving" :disabled="readonly">Guardar</v-btn>
                </v-card-actions>
            </v-card>
        </v-col>

        <!-- Diagnosticos -->
        <v-col cols="12" md="4">
            <v-row>
                <v-col cols="12">
                    <Diagnosticos
                        :readonly="readonly"
                        :IdAtencion="atencion.IdAtencion"
                        :items="diagnosticos"
                        :IdClasificacionDx="1"
                    />
                </v-col>
                <v-col cols="12">
                    <Procedimientos
                        :readonly="readonly"
                        :IdAtencion="atencion.IdAtencion"
                        :diagnosticos="diagnosticos"
                        :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                        :IdPuntoCarga="atencion.IdPuntoCargaSI"
                        :items="procedimientos"
                    />
                </v-col>
            </v-row>
        </v-col>
    </v-row>
</template>

<script>
import Diagnosticos from '../Diagnosticos/Index.vue'
import Antecedentes from './Antecedentes.vue'
import Anamnesis from './Anamnesis.vue'
import ExamenFisico from './ExamenFisico.vue'
import Procedimientos from '../Procedimiento/Index.vue'

export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        consulta: { type: Object },
        diagnosticos: { type: Array, default: () => [] },
        procedimientos: { type: Array, default: () => [] },
    },
    components: {
        Diagnosticos,
        Antecedentes,
        Anamnesis,
        ExamenFisico,
        Procedimientos,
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
                    Genitourinario: null,
                    Otros: null,
                }
            })
        }
    },

    watch: {
        consulta: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
                    console.log('fill form consulta')
                    const data = JSON.parse(JSON.stringify(value))
                    this.form.fill(data)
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
        }
    }
}
</script>

<style>
    .col-border-top {
        border-top: 1px solid #e0e0e0;
    }
    .col-border-left {
        border-left: 1px solid #e0e0e0;
    }
</style>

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
        </v-row>
        <v-divider class="ma-0"></v-divider>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn class="primary" @click="onSave()" :loading="saving" :disabled="readonly">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Antecedentes from './Antecedentes.vue'
import Anamnesis from './Anamnesis.vue'
import ExamenFisico from './ExamenFisico.vue'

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
                    Genitourinario: null,
                    Otros: null,
                },

                diagnosticos: [],
            })
        }
    },

    watch: {
        consulta: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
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

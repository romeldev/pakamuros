<template>
    <v-card outlined>
        <v-card-title>
            {{  title }}
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            {{  programacion }}
            <v-row>
                <v-col cols="12" sm="6">
                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <Diagnosticos
                            :form="form"
                            formKey="Diagnosticos"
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
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Procedimientos')"
                            v-html="form.errors.get('Procedimientos')"
                        ></div>
                    </v-col>
                </v-col>
                <v-col cols="12" sm="6">
                    <!-- HallazgosQuirurgico -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3"
                            label="Hallazgos quirúrgico"
                            v-model="form.HallazgosQuirurgico"
                            hide-details="auto"
                            :error="form.errors.has('HallazgosQuirurgico')"
                            :error-messages="form.errors.get('HallazgosQuirurgico')"
                        ></v-textarea>
                    </v-col>
                    <!-- ProcedimientoQx -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3"
                            label="Procedimiento quirúrgico"
                            v-model="form.ProcedimientoQx"
                            hide-details="auto"
                            :error="form.errors.has('ProcedimientoQx')"
                            :error-messages="form.errors.get('ProcedimientoQx')"
                        ></v-textarea>
                    </v-col>
                    <!-- TieneMuestraQx -->
                    <v-col cols="12">
                        <v-switch dense
                            class="v-custom-switch"
                            label="Tiene muestra quirúrgica"
                            v-model="form.TieneMuestraQx"
                            hide-details="auto"
                            :error="form.errors.has('TieneMuestraQx')"
                            :error-messages="form.errors.get('TieneMuestraQx')"
                        ></v-switch>
                    </v-col>
                    <!-- Observaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3"
                            label="Observaciones"
                            v-model="form.ProcedimientoQx"
                            hide-details="auto"
                            :error="form.errors.has('Observaciones')"
                            :error-messages="form.errors.get('Observaciones')"
                        ></v-textarea>
                    </v-col>
                </v-col>
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <v-spacer></v-spacer>
            <!-- <v-btn color="warning" @click="submitForm">Firmar</v-btn>
            <v-btn color="info" @click="submitForm">Documento</v-btn> -->
            <v-btn color="cqx" @click="onSubmit()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue'
import Procedimientos from './Procedimientos.vue'
import { mapState } from 'vuex'
export default {
    components: {
        Diagnosticos,
        Procedimientos,
    },
    data() {
        return {
            title: 'Reporte Cirujano',
            apiResource: '/api/centro-quirurgico/reporte-cirujano',
            saving: false,

            form: new Form({
                IdReporteCirujano: null,
                IdProgramacion: null,
                HallazgosQuirurgico: null,
                ProcedimientoQx: null,
                TieneMuestraQx: false,
                Observaciones: null,
                Diagnosticos: [],
                Procedimientos: [],
            }),
        }
    },

    computed: {
        ...mapState({
            programacion: state => state.cqx.atencion.data.Programacion,
        })
    },

    methods: {
        async onSubmit() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const { data } = await this.form.post('/api/cqx/reporte-cirujano')
                console.log('reporte', data)
                this.$emit('submit')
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
.v-custom-switch {
    margin-top: 0;
}
</style>
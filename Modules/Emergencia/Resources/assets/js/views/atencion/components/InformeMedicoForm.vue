<template>
    <div>
        <v-btn outlined color="lime darken-4" @click="open()">
            <v-icon left>mdi-file-document-outline</v-icon>
            {{ title }}
        </v-btn>
        <v-dialog v-model="dialog" width="500" scrollable persistent>
            <v-card :loading="loading">
                <v-card-title class="pb-0">
                    <!--v-icon left v-if="icon">{{icon}}</v-icon-->
                    INFORME MÉDICO
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text >
                    <v-col cols="12" class="mb-2" style="background-color: #f8f8ff">
                        <strong>Paciente:</strong> {{ paciente.ApellidoPaterno }} {{ paciente.ApellidoMaterno }} {{ paciente.PrimerNombre }} {{ paciente.SegundoNombre }}
                    </v-col>
                    
                    <v-row>
                        <!-- Relato -->
                        <v-col cols="12">
                            <v-textarea dense rows="2" outlined
                                label="Relato Cronológico"
                                v-model="form.Relato"
                                hide-details="auto"
                                :error="form.errors.has('Relato')"
                                :error-messages="form.errors.get('Relato')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <!-- Justificación -->
                        <v-col cols="12">
                            <v-textarea dense rows="2" outlined
                                label="Justificación"
                                v-model="form.Justificacion"
                                hide-details="auto"
                                :error="form.errors.has('Relato')"
                                :error-messages="form.errors.get('Relato')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>

                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn outlined color="lime darken-4" @click="generateInforme()">
                        <v-icon left>mdi-file-document-outline<!--mdi-eye--></v-icon>
                        Informe
                    </v-btn>
                    <v-btn color="primary"
                        @click="onSubmit()"
                        :loading="saving"
                    >Registrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </div>
</template>

<script>

export default {

    props: {
        paciente: { type: Object, default: () => {} },
        atencion: { type: Object, default: () => {} },
    },

    data() {
        return {
            title: 'INF. MÉDICO',
            icon: 'mdi-allergy',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                Relato: null,
                Justificacion: null,
            }),

            readonly:false,
        }
    },
    created(){
        //console.log('atencion::'+JSON.stringify(this.atencion));
    },

    methods: {
        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },


        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'POST'
                //const url = `/emergencia/pacientes/${this.form.IdPaciente}/alergias`
                const {data} = await this.form.submit(method, url)

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        generateInforme() {
            const url = `/emergencia/atenciones/${this.atencion.IdAtencion}/informe-medico`
            window.open(url,'_blank');
        },
    },
}
</script>

<style>

</style>

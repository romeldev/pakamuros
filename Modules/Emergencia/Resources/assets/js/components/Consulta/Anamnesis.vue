<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left v-if="icon">{{icon}}</v-icon>
            {{ title }}

            change: {{ dataChanged }}
            <v-spacer></v-spacer>
            <v-btn small outlined color="primary"
                @click="onSubmit"
                :loading="saving"
                :disabled="!dataChanged"
            >
                Guardar
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <!-- Anamnesis -->
            <v-card class="mb-3" outlined>
                <v-card-subtitle>Anamnesis</v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Motivo de Consulta"
                                v-model="form.Motivo"
                                hide-details="auto"
                                :error="form.errors.has('Motivo')"
                                :error-messages="form.errors.get('Motivo')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Tiempo de Enfermedad"
                                v-model="form.TE"
                                hide-details="auto"
                                :error="form.errors.has('TE')"
                                :error-messages="form.errors.get('TE')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Relato"
                                v-model="form.Relato"
                                hide-details="auto"
                                :error="form.errors.has('Relato')"
                                :error-messages="form.errors.get('Relato')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Atencedentes"
                                v-model="form.Antecedentes"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes')"
                                :error-messages="form.errors.get('Antecedentes')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <!-- Examen Fisico -->
            <v-card class="mb-3" outlined>
                <v-card-subtitle>Examen Fisico</v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="General"
                                v-model="form.EFGeneral"
                                hide-details="auto"
                                :error="form.errors.has('EFGeneral')"
                                :error-messages="form.errors.get('EFGeneral')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Respiratorio"
                                v-model="form.EFRespiratorio"
                                hide-details="auto"
                                :error="form.errors.has('EFRespiratorio')"
                                :error-messages="form.errors.get('EFRespiratorio')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Cardiovascular"
                                v-model="form.EFCardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('EFCardiovascular')"
                                :error-messages="form.errors.get('EFCardiovascular')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Abdomen"
                                v-model="form.EFAbdomen"
                                hide-details="auto"
                                :error="form.errors.has('EFAbdomen')"
                                :error-messages="form.errors.get('EFAbdomen')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Neurologico"
                                v-model="form.EFNeurologico"
                                hide-details="auto"
                                :error="form.errors.has('EFNeurologico')"
                                :error-messages="form.errors.get('EFNeurologico')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Genitorurinario"
                                v-model="form.EFGentouriano"
                                hide-details="auto"
                                :error="form.errors.has('EFGentouriano')"
                                :error-messages="form.errors.get('EFGentouriano')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Locomotor"
                                v-model="form.EFLocomotor"
                                hide-details="auto"
                                :error="form.errors.has('EFLocomotor')"
                                :error-messages="form.errors.get('EFLocomotor')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-textarea dense rows="2"
                                label="Otros"
                                v-model="form.Otros"
                                hide-details="auto"
                                :error="form.errors.has('Otros')"
                                :error-messages="form.errors.get('Otros')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>

            <!-- Evolucion -->
            <v-card class="mb-0" outlined>
                <!-- <v-card-subtitle>Evolucion</v-card-subtitle> -->
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense rows="3"
                                label="Evolucion"
                                v-model="form.Evolucion"
                                hide-details="auto"
                                :error="form.errors.has('Evolucion')"
                                :error-messages="form.errors.get('Evolucion')"
                            ></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small outlined color="primary"
                @click="onSubmit"
                :loading="saving"
                :disabled="!dataChanged"
            >
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number }
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ANAMNESIS',
            loading: false,
            saving: false,

            form: new Form({
                Motivo: null,
                TE: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGentouriano: null,
                EFLocomotor: null,
                Otros: null,
                Evolucion: null,
            }),

            formDB: new Form({
                Motivo: null,
                TE: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGentouriano: null,
                EFLocomotor: null,
                Otros: null,
                Evolucion: null,
            })
        }
    },

    mounted() {

    },

    computed: {
        dataChanged() {
            let changed = false

            const keys = Object.keys(this.form.data())
            for (let index = 0; index < keys.length; index++) {
                const key = keys[index]
                if( this.form[key]!=this.formDB[key]){
                    changed = true
                    break
                }
            }
            return changed
            // Object.keys(this.form.data()).forEach(key => {

            //     console.log(key)
            // })
            // return JSON.stringify(this.formDB.data())!=JSON.stringify(this.form.data())
        }
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}/anamnesis`)
                const item = data.data
                this.formDB.fill(item)
                this.form.fill(item)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'
                    ? `/emergencia/atenciones/${this.IdAtencion}/anamnesis`
                    : `/emergencia/atenciones/${this.IdAtencion}/anamnesis`
                const {data} = await this.form.submit(method, url)

                this.formDB.fill(data.data)
                this.form.fill(data.data)
                this.$toast('success', 'Datos Guardados!')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>

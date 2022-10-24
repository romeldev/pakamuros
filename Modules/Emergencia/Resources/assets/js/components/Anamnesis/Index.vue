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
                                v-model="form.MotivoConsulta"
                                hide-details="auto"
                                :error="form.errors.has('MotivoConsulta')"
                                :error-messages="form.errors.get('MotivoConsulta')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-textarea dense rows="3"
                                label="Tiempo de Enfermedad"
                                v-model="form.TiempoEnfermedad"
                                hide-details="auto"
                                :error="form.errors.has('TiempoEnfermedad')"
                                :error-messages="form.errors.get('TiempoEnfermedad')"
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
                            <v-text-field dense
                                label="General"
                                v-model="form.EFGeneral"
                                hide-details="auto"
                                :error="form.errors.has('EFGeneral')"
                                :error-messages="form.errors.get('EFGeneral')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Respiratorio"
                                v-model="form.EFRespiratorio"
                                hide-details="auto"
                                :error="form.errors.has('EFRespiratorio')"
                                :error-messages="form.errors.get('EFRespiratorio')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Cardiovascular"
                                v-model="form.EFCardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('EFCardiovascular')"
                                :error-messages="form.errors.get('EFCardiovascular')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Abdomen"
                                v-model="form.EFAbdomen"
                                hide-details="auto"
                                :error="form.errors.has('EFAbdomen')"
                                :error-messages="form.errors.get('EFAbdomen')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Neurologico"
                                v-model="form.EFNeurologico"
                                hide-details="auto"
                                :error="form.errors.has('EFNeurologico')"
                                :error-messages="form.errors.get('EFNeurologico')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Genitorurinario"
                                v-model="form.EFGenitorurinario"
                                hide-details="auto"
                                :error="form.errors.has('EFGenitorurinario')"
                                :error-messages="form.errors.get('EFGenitorurinario')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Locomotor"
                                v-model="form.EFLocomotor"
                                hide-details="auto"
                                :error="form.errors.has('EFLocomotor')"
                                :error-messages="form.errors.get('EFLocomotor')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" lg="6">
                            <v-text-field dense
                                label="Otros"
                                v-model="form.EFOtros"
                                hide-details="auto"
                                :error="form.errors.has('EFOtros')"
                                :error-messages="form.errors.get('EFOtros')"
                            ></v-text-field>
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
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ANAMNESIS',
            loading: false,
            saving: false,

            form: new Form({
                MotivoConsulta: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitorurinario: null,
                EFLocomotor: null,
                EFOtros: null,
                Evolucion: null,
            }),

            IdAtencion: null,
            
            formDB: new Form({
                MotivoConsulta: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitorurinario: null,
                EFLocomotor: null,
                EFOtros: null,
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
        async getData(IdAtencion) {
            this.IdAtencion = IdAtencion
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}/anamnesis`)
                const item = data.data
                this.formDB.fill(data.data)
                this.form.fill(data.data)

                // this.form.MotivoConsulta = item.MotivoConsulta
                // this.form.TiempoEnfermedad = item.TiempoEnfermedad
                // this.form.Relato = item.Relato
                // this.form.Antecedentes = item.Antecedentes
                // this.form.EFGeneral = item.EFGeneral
                // this.form.EFRespiratorio = item.EFRespiratorio
                // this.form.EFCardiovascular = item.EFCardiovascular
                // this.form.EFAbdomen = item.EFAbdomen
                // this.form.EFNeurologico = item.EFNeurologico
                // this.form.EFGenitorurinario = item.EFGenitorurinario
                // this.form.EFLocomotor = item.EFLocomotor
                // this.form.EFOtros = item.EFOtros
                // this.form.Evolucion = item.Evolucion

                // this.formDB.MotivoConsulta = item.MotivoConsulta
                // this.formDB.TiempoEnfermedad = item.TiempoEnfermedad
                // this.formDB.Relato = item.Relato
                // this.formDB.Antecedentes = item.Antecedentes
                // this.formDB.EFGeneral = item.EFGeneral
                // this.formDB.EFRespiratorio = item.EFRespiratorio
                // this.formDB.EFCardiovascular = item.EFCardiovascular
                // this.formDB.EFAbdomen = item.EFAbdomen
                // this.formDB.EFNeurologico = item.EFNeurologico
                // this.formDB.EFGenitorurinario = item.EFGenitorurinario
                // this.formDB.EFLocomotor = item.EFLocomotor
                // this.formDB.EFOtros = item.EFOtros
                // this.formDB.Evolucion = item.Evolucion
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

                // if( this.action== 'create'){
                //     this.$toast('success', 'Receta Registrada!')
                //     this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                // }else if( this.action== 'edit'){
                //     this.$toast('success', 'Receta Actualizada!')
                //     this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                // }else if( this.action== 'delete'){
                //     this.$toast('info', 'Receta Eliminada!')
                //     this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                // }
                // this.closeForm()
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
<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="General" clearable
                                v-model="form.General"
                                hide-details="auto"
                                :error="form.errors.has('General')"
                                :error-messages="form.errors.get('General')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Cardiovascular" clearable
                                v-model="form.Cardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('Cardiovascular')"
                                :error-messages="form.errors.get('Cardiovascular')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Neurologico" clearable
                                v-model="form.Neurologico"
                                hide-details="auto"
                                :error="form.errors.has('Neurologico')"
                                :error-messages="form.errors.get('Neurologico')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Locomotor" clearable
                                v-model="form.Locomotor"
                                hide-details="auto"
                                :error="form.errors.has('Locomotor')"
                                :error-messages="form.errors.get('Locomotor')"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Respiratorio" clearable
                                v-model="form.Respiratorio"
                                hide-details="auto"
                                :error="form.errors.has('Respiratorio')"
                                :error-messages="form.errors.get('Respiratorio')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Abdomen" clearable
                                v-model="form.Abdomen"
                                hide-details="auto"
                                :error="form.errors.has('Abdomen')"
                                :error-messages="form.errors.get('Abdomen')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Genitourinario" clearable
                                v-model="form.Genitourinario"
                                hide-details="auto"
                                :error="form.errors.has('Genitourinario')"
                                :error-messages="form.errors.get('Genitourinario')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Otros" clearable
                                v-model="form.Otros"
                                hide-details="auto"
                                :error="form.errors.has('Otros')"
                                :error-messages="form.errors.get('Otros')"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn text small color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        ExamenFisico: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-human',
            title: 'EXAMEN FÍSICO',
            saving: false,

            form: new Form({
                General: null,
                Cardiovascular: null,
                Neurologico: null,
                Locomotor: null,

                Respiratorio: null,
                Abdomen: null,
                Genitourinario: null,
                Otros: null,
            }),
        }
    },

    watch: {
        ExamenFisico: {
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
                const {data} = await this.form.put(`/externa/atenciones/${this.IdAtencion}/examen-fisico`)
                this.$store.commit('externa/atencion/SET_EXAMEN_FISICO', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos del examen físico')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>

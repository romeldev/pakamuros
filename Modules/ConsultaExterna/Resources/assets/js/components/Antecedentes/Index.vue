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
                            <v-textarea dense outlined rows="2"
                                label="Quirúrgicos" clearable
                                v-model="form.Quirurgicos"
                                hide-details="auto"
                                :error="form.errors.has('Quirurgicos')"
                                :error-messages="form.errors.get('Quirurgicos')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2"
                                label="Patológicos" clearable
                                v-model="form.Patologicos"
                                hide-details="auto"
                                :error="form.errors.has('Patologicos')"
                                :error-messages="form.errors.get('Patologicos')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2"
                                label="Obstétricos" clearable
                                v-model="form.Obstetricos"
                                hide-details="auto"
                                :error="form.errors.has('Obstetricos')"
                                :error-messages="form.errors.get('Obstetricos')"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2"
                                label="Alergicos" clearable
                                v-model="form.Alergicos"
                                hide-details="auto"
                                :error="form.errors.has('Alergicos')"
                                :error-messages="form.errors.get('Alergicos')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2"
                                label="Familiares" clearable
                                v-model="form.Familiares"
                                hide-details="auto"
                                :error="form.errors.has('Familiares')"
                                :error-messages="form.errors.get('Familiares')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2"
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
            <span class="success--text font-weight-medium" v-if="saving">Guardando...</span>
            <v-spacer></v-spacer>
            <v-btn text small color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        Antecedentes: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-file-account-outline',
            title: 'ANTECEDENTES',
            saving: false,

            form: new Form({
                Quirurgicos: null,
                Patologicos: null,
                Obstetricos: null,
                Alergicos: null,
                Familiares: null,
                Otros: null,
            }),
        }
    },

    watch: {
        Antecedentes: {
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
                const {data} = await this.form.put(`/externa/atenciones/${this.IdAtencion}/antecedentes`)
                this.$store.commit('externa/atencion/SET_ANTECEDENTES', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos de los antecedentes')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>

<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- Tratamiento -->
                    <v-col cols="12">
                        <v-textarea dense outlined
                            label="Tratamiento*"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Tratamiento')"
                            :error-messages="form.errors.get('Tratamiento')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Pronostico -->
                    <v-col cols="12">
                        <v-textarea dense outlined
                            label="Pronóstico*"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Pronostico')"
                            :error-messages="form.errors.get('Pronostico')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Recomendaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined
                            label="Recomendaciones*"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Recomendaciones')"
                            :error-messages="form.errors.get('Recomendaciones')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text color="primary" block
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Generar
                </v-btn>
                <v-btn text color="success" block
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error" block
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'INFORME DE ALTA',
            apiResource: '/emergencia/informes-altas',
            dialog: false,
            saving: false,
            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                IdPaciente: null,
                IdMedico: null,
                Tratamiento: null,
                Pronostico: null,
                Recomendaciones: null,
            }),

            action: null,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        }
    },

    methods: {
        open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.item = item

            if(action!='create'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdInforme}`
                const {data} = await this.form.submit(method, url)
                if( this.action== 'create'){
                    this.$toast('success', 'Informe de alta registrado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Informe de alta actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Informe de alta eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

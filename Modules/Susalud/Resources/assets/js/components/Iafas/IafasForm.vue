<template>
    <v-dialog
        v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-2">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            dense outlined
                            label="Codigo"
                            v-model="form.codigo"
                            hide-details="auto"
                            :error="form.errors.has('codigo')"
                            :error-messages="form.errors.get('codigo')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            dense outlined
                            label="RUC"
                            v-model="form.ruc"
                            hide-details="auto"
                            :error="form.errors.has('ruc')"
                            :error-messages="form.errors.get('ruc')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field
                            dense outlined
                            label="Nombre"
                            v-model="form.nombre"
                            hide-details="auto"
                            :error="form.errors.has('nombre')"
                            :error-messages="form.errors.get('nombre')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field
                            dense outlined
                            label="Nombre (abreviado)"
                            v-model="form.nombreAbreviado"
                            hide-details="auto"
                            :error="form.errors.has('nombreAbreviado')"
                            :error-messages="form.errors.get('nombreAbreviado')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    
                    <v-col cols="12">
                        <v-text-field
                            dense outlined
                            type="url"
                            label="HOST"
                            v-model="form.host"
                            hide-details="auto"
                            :error="form.errors.has('host')"
                            :error-messages="form.errors.get('host')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field
                            dense outlined
                            type="url"
                            label="HOST (contingencia)"
                            v-model="form.hostContingencia"
                            hide-details="auto"
                            :error="form.errors.has('hostContingencia')"
                            :error-messages="form.errors.get('hostContingencia')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea rows="2"
                            dense outlined
                            label="Dirección"
                            v-model="form.direccion"
                            hide-details="auto"
                            :error="form.errors.has('direccion')"
                            :error-messages="form.errors.get('direccion')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <v-col cols="12">
                        <v-switch
                            dense inset color="green"
                            label="Activar convenio"
                            v-model="form.convenio"
                            hide-details="auto"
                            :error="form.errors.has('convenio')"
                            :error-messages="form.errors.get('convenio')"
                            :readonly="readonly"
                            class="ma-0"
                        ></v-switch>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-bank',
            title: 'IAFAS',
            apiResource: '/susalud/iafas',
            dialog: false,
            saving: false,
            loading: false,
            action: null,

            form: new Form({
                id: null,
                codigo: null,
                ruc: null,
                nombre: null,
                nombreAbreviado: null,
                direccion: null,
                host: null,
                hostContingencia: null,
                convenio: false,
            }),

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        }
    },

    methods: {

        async open({ action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        close() { //puede ser closeForm
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.id}`

                const { data } = await this.form.submit(method, url)

                if (this.action == 'create') {
                    this.$toast('success', 'IAFAS registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'IAFAS actualizada')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'IAFAS eliminada');
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close() // Asegúrate de cerrar el formulario después de la operación exitosa

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>
</style>

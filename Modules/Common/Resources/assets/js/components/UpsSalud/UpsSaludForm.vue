<template>
    <v-dialog
        v-model="dialog" width="550" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-2">
                <v-row>
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Denominacion"
                            v-model="form.Denominacion"
                            hide-details="auto"
                            :error="form.errors.has('Denominacion')"
                            :error-messages="form.errors.get('Denominacion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    
                </v-row>
                <v-row>
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Codigo de salud"
                            v-model="form.CodigoSuSalud"
                            hide-details="auto"
                            :error="form.errors.has('CodigoSuSalud')"
                            :error-messages="form.errors.get('CodigoSuSalud')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Servicio"
                            v-model="form.Servicio"
                            hide-details="auto"
                            :error="form.errors.has('Servicio')"
                            :error-messages="form.errors.get('Servicio')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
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
            icon: 'mdi-shield-plus-outline',
            title: 'UPS SU SALUD',
            apiResource: '/common/upssalud',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
            IdServicioCatalogo: null, //
            Denominacion: null,
            CodigoSuSalud: null,
            Servicio: null,
            }),
            action: null,

            loadingMeta: false,
            loadedMeta: false,

            };
        },

        computed: {
            readonly() {
                return ['delete', 'show'].includes(this.action)
            },
            clearable() {
                return ['create', 'edit'].includes(this.action)
            },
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
                    const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdServicioCatalogo}`

                    const { data } = await this.form.submit(method, url)

                    if (this.action == 'create') {
                        this.$toast('success', 'Registrado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'edit') {
                        this.$toast('success', ' Actualizado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'delete') {
                        this.$toast('info', 'Eliminado!');
                        this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                    }
                    this.close() // Cerrar el formulario después de la operación exitosa

                } catch (error) {
                    //Si el error tiene codigo 422, significa que hay un error de validación
                    if (error.response && error.response.status === 422) {
                        this.$toast('error', error.response.data.message)
                    } else {
                        this.$toast('error', error.message)
                    }
                } finally {
                    this.saving = false
                }
            },
        }
    }
</script>

<style scoped>
</style>

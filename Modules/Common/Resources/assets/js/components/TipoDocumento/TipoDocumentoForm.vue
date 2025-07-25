<template>
    <v-dialog
        v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown"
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
                    <v-col cols="4" sm="4" md="4">
                        <v-text-field
                            dense outlined
                            type="number"
                            label="ID"
                            v-model="form.IdDocIdentidad"
                            hide-details="auto"
                            :error="form.errors.has('IdDocIdentidad')"
                            :error-messages="form.errors.get('IdDocIdentidad')"
                            :loading="loadingMeta"
                            :readonly="action !='create'"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="8" sm="8" md="8">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Código"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Codigo')"
                            :error-messages="form.errors.get('Codigo')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                            maxlength="6"
                            minlength="2"
                        ></v-text-field>
                        <!-- :rules="[
                                v => !!v || 'Este campo es obligatorio',
                                v => (v && v.length >= 2) || 'Debe tener al menos 2 caracteres',
                                v => (v && v.length <= 6) || 'No debe exceder los 6 caracteres'
                            ]" -->
                    </v-col>
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Código SUNASA"
                            v-model="form.CodigoSUNASA"
                            hide-details="auto"
                            :error="form.errors.has('CodigoSUNASA')"
                            :error-messages="form.errors.get('CodigoSUNASA')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-autocomplete
                            dense outlined
                            label="Código HIS"
                            :items="meta.CodHIS"
                            v-model="form.CodigoHIS"
                            hide-details="auto"
                            :error="form.errors.has('CodigoHIS')"
                            :error-messages="form.errors.get('CodigoHIS')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-autocomplete
                            dense outlined
                            label="Código SIS"
                            :items="meta.CodSIS"
                            v-model="form.CodigoSIS"
                            hide-details="auto"
                            :error="form.errors.has('CodigoSIS')"
                            :error-messages="form.errors.get('CodigoSIS')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-autocomplete
                            dense outlined
                            label="Código Refcon"
                            :items="meta.CodRef"
                            v-model="form.CodigoRefcon"
                            hide-details="auto"
                            :error="form.errors.has('CodigoRefcon')"
                            :error-messages="form.errors.get('CodigoRefcon')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Código Diabetes"
                            v-model="form.CodigoDiabetes"
                            hide-details="auto"
                            :error="form.errors.has('CodigoDiabetes')"
                            :error-messages="form.errors.get('CodigoDiabetes')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Código PKC"
                            v-model="form.CodigoPKC"
                            hide-details="auto"
                            :error="form.errors.has('CodigoPKC')"
                            :error-messages="form.errors.get('CodigoPKC')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Código SuSalud"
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
            icon: 'mdi-card-account-details-outline',
            title: 'TIPO DE DOCUMENTO',
            apiResource: '/common/tipodocumento',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdDocIdentidad: null,
                Descripcion: null,
                Codigo: null,
                CodigoSUNASA: null,
                CodigoHIS: null,
                CodigoSIS: null,
                CodigoRefcon: null,
                CodigoDiabetes: null,
                CodigoPKC: null,
                CodigoSuSalud: null,
            }),
            action: null,

            meta: {
                CodHIS: [],
                CodSIS: [],
                CodRef: [],
            },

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

                if(!this.loadedMeta) await this.getMeta()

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
            async getMeta() {
                try {
                    this.loadingMeta = true
                    const params = {
                        service: 'getMetaTipoDocumentoForm',
                    }
                    const {data} = await this.form.get('/common', {params})
                    this.meta = data.data
                    this.loadedMeta = true

                    console.log(this.meta)
                } catch (error) {
                    console.error(error.message)
                    this.$toast('error', 'Error al obtener los meta datos')
                } finally {
                    this.loadingMeta = false
                }
            },

            async onSubmit() {
                try {
                    this.saving = true
                    this.form.clear()

                    const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                    const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDocIdentidad}`

                    const { data } = await this.form.submit(method, url)

                    if (this.action == 'create') {
                        this.$toast('success', 'Tipo de Documento Registrado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'edit') {
                        this.$toast('success', 'Tipo de Documento Actualizado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'delete') {
                        this.$toast('info', 'Tipo de Documento Eliminado!');
                        this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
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

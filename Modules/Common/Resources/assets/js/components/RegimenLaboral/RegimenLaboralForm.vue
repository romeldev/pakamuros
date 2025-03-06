<template>
    <v-dialog
        v-model="dialog" width="650" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly"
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
                    <v-col cols="12" sm="4" md="4">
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
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="8" md="8">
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
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-switch
                            class="mt-1 ml-3 custom-checkbox"
                            label="Estado" dense inset
                            v-model="form.Estado"
                            hide-details="auto"
                            color="indigo"
                            :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')"
                            :readonly="action !='edit'"
                        ></v-switch>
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
            icon: 'mdi-account-hard-hat',
            title: 'RÉGIMEN LABORAL',
            apiResource: '/common/regimenlaboral',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdRegimenLaboral: null,
                Codigo: null,
                Descripcion: null,
                Estado: true,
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

                // if(!this.loadedMeta) await this.getMeta()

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
                    const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdRegimenLaboral}`

                    const { data } = await this.form.submit(method, url)

                    if (this.action == 'create') {
                        this.$toast('success', 'Regimen Laboral Registrado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'edit') {
                        this.$toast('success', 'Regimen Laboral Actualizado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                    } else if (this.action == 'delete') {
                        this.$toast('info', 'Regimen Laboral Eliminado!');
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
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>

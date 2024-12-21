<template>
    <v-dialog
        v-model="dialog"
        width="600"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
        >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="4" sm="3" md="3">
                        <v-text-field
                        dense outlined
                        type="number"
                        label="ID"
                        v-model="form.IdTipoComprobante"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoComprobante')"
                        :error-messages="form.errors.get('IdTipoComprobante')"
                        :loading="loadingMeta"
                        :readonly="idCampo"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="8" sm="9" md="9">
                        <v-text-field
                        dense clearable
                        outlined
                        type="text"
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details="auto"
                        :error="form.errors.has('Descripcion')"
                        :error-messages="form.errors.get('Descripcion')"
                        :loading="loadingMeta"
                        :clearable="clearable"
                        :readonly="readonly"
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
            icon: 'mdi-cards',
            title: 'CAJA TIPO DE COMPROBANTE',
            apiResource: '/common/tipocomprobante',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdTipoComprobante: null,
                Descripcion: null,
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
        idCampo() {
            return ['delete', 'show', 'edit'].includes(this.action)
        },
    },

    methods: {
        async open({ action, item = null }) {
        this.form.clear()
        this.form.reset()
        this.dialog = true
        this.action = action

        //   if (!this.loadedMeta) this.getMeta()

            if (action !== 'create') {

                const itemTemp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTemp)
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

            const method =
            this.action == 'edit'
                ? 'PUT'
                : (this.action == 'delete'
                ? 'DELETE'
                : 'POST')
                const url = method=='POST'
                ? `${this.apiResource}`:
                `${this.apiResource}/${this.form.IdTipoComprobante}`


            const { data } = await this.form.submit(method, url)

            if (this.action == 'create') {

            this.$toast('success', 'Tipo de Comprobante Registrado!')
            this.$emit('submited', {
                action: this.action,
                item: data.data,
                index: this.itemIndex,
            })
            } else if (this.action == 'edit') {
            this.$toast('success', 'Tipo de Comprobante Actualizado!')
            this.$emit('submited', {
                action: this.action,
                item: data.data,
                index: this.itemIndex,
            })
            } else if (this.action == 'delete') {
            this.$toast('info', 'Tipo de Comprobante Eliminado!');
            this.$emit('submited', {
                action: this.action,
                item: this.form.data(),
                index: this.itemIndex
            })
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

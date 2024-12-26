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
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Nombre"
                            v-model="form.Nombre"
                            hide-details="auto"
                            :error="form.errors.has('Nombre')"
                            :error-messages="form.errors.get('Nombre')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- IdTipoArea -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.TiposArea"
                            label="Nivel de Área"
                            v-model="form.IdTipoArea"
                            hide-details="auto"
                            item-value="IdTipoArea"
                            item-text="Descripcion"
                            :error="form.errors.has('IdTipoArea')"
                            :error-messages="form.errors.get('IdTipoArea')"
                            :loading=loadingMeta
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdPadre -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.TipoPadre"
                            label="Área Padre"
                            v-model="form.IdPadre"
                            hide-details="auto"
                            item-value="IdNodo"
                            item-text="Descripcion"
                            :error="form.errors.has('IdPadre')"
                            :error-messages="form.errors.get('IdPadre')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>


            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                    color="primary"
                    v-if="action == 'create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn
                    color="success"
                    v-if="action == 'edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn
                    color="error"
                    v-if="action == 'delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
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
            icon: 'mdi-family-tree',
            title: 'ORGANIGRAMA',
            apiResource: '/common/seguridad/organigrama',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdNodo: null,
                Nombre: null,
                IdTipoArea: null,
                IdPadre: null,
            }),
            meta: {
                    TiposArea: [],
                    TipoPadre: [],

                },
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
            }
        },

    methods: {
        async open({ action, item = null }) {
        this.form.clear()
        this.form.reset()
        this.dialog = true
        this.action = action

        if (!this.loadedMeta) this.getMeta()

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

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaOrganigramaForm',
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

            const method =
            this.action == 'edit'
                ? 'PUT'
                :  this.action == 'delete'
                ? 'DELETE'
                : 'POST';
            const url =
                method=='POST'
                ? `${this.apiResource}`:
                `${this.apiResource}/${this.form.IdNodo}`


            const { data } = await this.form.submit(method, url)

            if (this.action == 'create') {
                this.meta.TipoPadre.push({
                    IdNodo: data.data.IdNodo,
                    Descripcion: data.data.Nombre,
                });
            this.$toast('success', 'Área Registrada!')
            this.$emit('submited', {
                action: this.action,
                item: data.data,
                index: this.itemIndex,
            })

            } else if (this.action == 'edit') {
                // Actualizar información del área editada en meta.TipoPadre
            const index = this.meta.TipoPadre.findIndex(
                (item) => item.IdNodo === data.data.IdNodo
            );
            if (index !== -1) {
                this.meta.TipoPadre[index] = {
                    IdNodo: data.data.IdNodo,
                    Descripcion: data.data.Nombre,
                };
            }
            this.$toast('success', 'Área Actualizada!')
            this.$emit('submited', {
                action: this.action,
                item: data.data,
                index: this.itemIndex,
            })
            } else if (this.action == 'delete') {
                // Remover área eliminada de meta.TipoPadre
            this.meta.TipoPadre = this.meta.TipoPadre.filter(
                (item) => item.IdNodo !== this.form.IdNodo
            );
            this.$toast('info', 'Área Eliminada!');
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

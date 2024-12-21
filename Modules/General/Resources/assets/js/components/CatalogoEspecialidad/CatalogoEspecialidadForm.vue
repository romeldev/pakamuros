<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto" clearable
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- IdEspecialidadSis -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined clearable
                            :items="meta.especialidadesSis"
                            label="Código (SIS)"
                            v-model="form.IdEspecialidadSis"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdEspecialidadSis')"
                            :error-messages="form.errors.get('IdEspecialidadSis')"
                            :readonly="readonly"
                            :disabled="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdEspecialidadRefcon -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined clearable
                            :items="meta.especialidadesRefcon"
                            label="Codigo (REFCON)"
                            v-model="form.IdEspecialidadRefcon"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdEspecialidadRefcon')"
                            :error-messages="form.errors.get('IdEspecialidadRefcon')"
                            :readonly="readonly"
                            :disabled="readonly"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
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
            icon: 'mdi-sitemap',
            title: 'CATÁLOGO - ESPECIALIDAD',
            apiResource: '/common/catalogo-especialidades',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEspecialidad: null,
                Descripcion: null,
                IdEspecialidadSis: null,
                IdEspecialidadRefcon: null,
            }),

            action: null,

            meta: {
                especialidadesSis: [],
                especialidadesRefcon: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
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

        async open({action, item=null}) {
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

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaCatalogoEspecialidadForm', //PERMITE CAPTURAR LOS METADATOS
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

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEspecialidad}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Especialidad registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Especialidad actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Especialidad eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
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

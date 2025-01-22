<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Nombre -->
                    <v-col cols="8" sm="9" md="10">
                        <v-text-field dense outlined
                            label="Nombre" clearable
                            v-model="form.Nombre"
                            hide-details="auto"
                            :error="form.errors.has('Nombre')"
                            :error-messages="form.errors.get('Nombre')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="4" sm="3" md="2">
                        <v-switch inset dense
                            class="mt-1 custom-checkbox"
                            label="Activo"
                            v-model="form.Estado"
                            hide-details="auto"
                            color="indigo"
                            :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')"
                            :readonly="action !='edit'"
                        ></v-switch>
                    </v-col>

                    <!-- Cantidad -->
                    <v-col cols="12">
                        <v-card flat>
                            <v-tabs v-model="tab"
                                fixed-tabs
                                background-color="#0c3d5b"
                                dark
                            >
                                <v-tab>Módulos</v-tab>
                                <v-tab>Permisos</v-tab>
                                <v-tab>Reportes</v-tab>
                            </v-tabs>

                            <v-tabs-items v-model="tab">
                                <v-tab-item eager>
                                    <RolModulos
                                        :form="form"
                                        :catalogo="meta.modulos"
                                        ref="RolModulos"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <RolPermisos
                                        :form="form"
                                        :catalogo="meta.permisos"
                                        ref="RolPermisos"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                                <v-tab-item eager>
                                    <RolReportes
                                        :form="form"
                                        :catalogo="meta.reportes"
                                        ref="RolReportes"
                                        :readonly="readonly"
                                    />
                                </v-tab-item>
                            </v-tabs-items>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='edit'"
                >Actualizar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="loading"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import RolModulos from './RolModulos.vue'
import RolPermisos from './RolPermisos.vue'
import RolReportes from './RolReportes.vue'
export default {
    components:{
        RolModulos,
        RolPermisos,
        RolReportes,
    },

    data() {
        return {
            tab: 0,
            icon: 'mdi-tag',
            title: 'ROL',
            apiResource: '/common/seguridad/roles',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdRol: null,
                Nombre: null,
                Modulos: [],
                Permisos: [],
                Reportes: [],
                Estado: true,
            }),

            action: null,

            meta: {
                modulos: [],
                permisos: [],
                reportes: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return !['create', 'edit'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        open({action='create', item=null}){


            this.form.clear()
            this.form.reset()
            this.tab = 0
            this.dialog = true
            this.action = action
            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.getItem(item.IdRol)
            }

            this.$nextTick(() => {
                this.$refs.RolModulos.resetItemForm()
                this.$refs.RolPermisos.resetItemForm()
                this.$refs.RolReportes.resetItemForm()
            })

        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaRolForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                this.form.fill(data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdRol}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Rol registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Rol actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Rol eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>

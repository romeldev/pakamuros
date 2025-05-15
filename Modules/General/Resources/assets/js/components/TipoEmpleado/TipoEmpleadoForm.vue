<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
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
                            :clearable="clearable"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- TipoEmpleadoSis -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.tiposPersonalSis"
                            :clearable="clearable"
                            :readonly="readonly"
                            :label="`Codigo (SIS) ${form.TipoEmpleadoSis || ''}`"
                            v-model="form.TipoEmpleadoSis"
                            hide-details="auto"
                            :error="form.errors.has('TipoEmpleadoSis')"
                            :error-messages="form.errors.get('TipoEmpleadoSis')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- TipoEmpleadoHis -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.profesionesHis"
                            label="Profesiones (HIS)"
                            v-model="form.TipoEmpleadoHis"
                            hide-details="auto"
                            :clearable="clearable"
                            :readonly="readonly"
                            :error="form.errors.has('TipoEmpleadoHis')"
                            :error-messages="form.errors.get('TipoEmpleadoHis')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- TipoEmpleadoRefcon -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.profesionesRefcon"
                            label="Profesiones Refcon"
                            v-model="form.CodigoProfesionRefcon"
                            hide-details="auto"
                            :clearable="clearable"
                            :readonly="readonly"
                            :error="form.errors.has('CodigoProfesionRefcon')"
                            :error-messages="form.errors.get('CodigoProfesionRefcon')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- EsColegiatura -->
                    <v-col cols="6" sm="6">
                        <v-checkbox outlined dense
                            label="Es Colegiatura"
                            v-model="form.EsColegiatura"
                            hide-details="auto" class="custom-checkbox"
                            :error="form.errors.has('EsColegiatura')"
                            :error-messages="form.errors.get('EsColegiatura')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-checkbox>
                    </v-col>
                    <!-- EsProgramado -->
                    <v-col cols="6" sm="6">
                        <v-checkbox outlined dense
                            label="Es Programador"
                            v-model="form.EsProgramado"
                            hide-details="auto" class="custom-checkbox"
                            :error="form.errors.has('EsProgramado')"
                            :error-messages="form.errors.get('EsProgramado')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-checkbox>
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
            tab: 0,
            icon: 'mdi-account-group',
            title: 'TIPO DE EMPLEADO',
            apiResource: '/common/tipos-empleados',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdTipoEmpleado: null,
                Descripcion: null,
                TipoEmpleadoSis: null,
                TipoEmpleadoHis: null,
                EsProgramado: null,
                EsColegiatura: null,
                CodigoProfesionRefcon: null,
            }),

            action: null,

            meta: {
                tiposPersonalSis:  [],
                profesionesHis: [],
                profesionesRefcon: [],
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
                    service: 'getMetaTipoEmpleadoForm',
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdTipoEmpleado}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Profesión registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Profesión actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Profesión eliminada!')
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
<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>

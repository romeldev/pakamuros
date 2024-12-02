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
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- TipoEmpleadoSis -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined clearable
                            :items="meta.tiposPersonalSis"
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
                            :error="form.errors.has('TipoEmpleadoHis')"
                            :error-messages="form.errors.get('TipoEmpleadoHis')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- EsColegiatura -->
                    <v-col cols="12" sm="6">
                        <v-checkbox dense outlined
                            label="Es Colegiatura"
                            v-model="form.EsColegiatura"
                            hide-details="auto"
                            :error="form.errors.has('EsColegiatura')"
                            :error-messages="form.errors.get('EsColegiatura')"
                            :readonly="readonly"
                        ></v-checkbox>
                    </v-col>
                    <!-- EsProgramado -->
                    <v-col cols="12" sm="6">
                        <v-checkbox dense outlined
                            label="Es Programador"
                            v-model="form.EsProgramado"
                            hide-details="auto"
                            :error="form.errors.has('EsProgramado')"
                            :error-messages="form.errors.get('EsProgramado')"
                            :readonly="readonly"
                        ></v-checkbox>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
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
            icon: 'mdi-table',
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
            }),

            action: null,

            meta: {
                tiposPersonalSis:  [],
                profesionesHis: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delelte', 'show'].includes(this.action)
        }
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

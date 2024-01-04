<template>

    <v-dialog v-model="dialog" width="500" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">

        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- IdDiagnostico -->
                    <v-col cols="12">
                        <SelectDx
                            v-model="form.IdDiagnostico"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            ref="SelectDx"
                            :readonly="readonly"
                            :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
                        />
                    </v-col>

                    <!-- IdSubClasificacionDx -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)"
                            label="Tipo"
                            v-model="form.IdSubClasificacionDx"
                            hide-details="auto"
                            :error="form.errors.has('IdSubClasificacionDx')"
                            :error-messages="form.errors.get('IdSubClasificacionDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- Errores -->
                    <v-col cols="12" v-if="form.errors.any()">
                        <v-alert dense outlined color="error" class="mb-0">
                            <ul style="margin: 0">
                                <li v-for="(error, key) in formErrors"
                                    :key="key"
                                    v-html="error"
                                ></li>
                            </ul>
                        </v-alert>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Agregar</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Modificar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>


</template>

<script>
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        IdFuenteFinanciamiento: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
    },

    components: {
        SelectDx,
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNÓSTICO',
            apiResource: '/externa/atencion-diagnosticos',
            saving: false,
            loading: false,
            loadingMeta: false,
            dialog: false,


            form: new Form({
                IdAtencionDiagnostico: null,
                IdAtencion: null,
                IdDiagnostico: null,
                IdClasificacionDx: null,
                IdSubClasificacionDx: null,
                LabConfHis: null,
                GrupoHis: 0,
                SubGrupoHis: 0,
                IdOrdenDx: null, // siempre null
            }),

            action: 'create',

            loadedDx: false,
        }
    },

    computed: {
        readonly(){
            return this.action!='create'
        },

        formErrors() {
            if( !this.form.errors.any()) return []

            const items = this.form.errors.all()

            let messages = []
            for (const key of Object.keys(items)) {
                if(Array.isArray(items[key][0]) == false){
                    messages.push(items[key][0])
                }else {
                    messages.push(...items[key][0])
                }
            }
            return messages
        }
    },

    methods: {

        open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.action = action
            this.dialog = true

            if(action!='create'){
                this.form.fill(item)

                this.$nextTick(() => {
                    this.$refs.SelectDx.findAndSelect(item.IdDiagnostico)
                    this.loadedDx = true
                })
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = 'create'
            this.dialog = false
        },

        async onSubmit() {
            this.form.IdAtencion = this.IdAtencion
            this.form.IdClasificacionDx = this.IdClasificacionDx
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdAtencionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnóstico registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnóstico actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnóstico eliminado!')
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


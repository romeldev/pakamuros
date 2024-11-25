<template>

    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">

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
                    <v-col cols="12">
                        <v-select dense outlined
                                label="Tipo Actividad"
                                :items="meta.TiposActividad"
                                v-model="form.IdTipoActividad"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoActividad')"
                                :error-messages="form.errors.get('IdTipoActividad')"
                                :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- IdDiagnostico  -->
                    <v-col cols="12">
                        <SelectActividad
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            ref="SelectActividad"
                            :disabled="action != 'create'"
                            :IdTipoActividad="form.IdTipoActividad"
                            @change="changeDiagnostico"
                            return-object
                        />
                        
                    </v-col>

                    <!-- IdSubClasificacionDx -->
                    <v-col cols="6">
                        <v-select dense outlined
                            :items="tiposDx"
                            label="Tipo Dx"
                            v-model="form.TipoDx"
                            hide-details="auto"
                            :error="form.errors.has('TipoDx')"
                            :error-messages="form.errors.get('TipoDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- campo lab -->
                    <v-col cols="6">
                        <v-autocomplete dense outlined clearable
                            :loading="loadingMeta"
                            :items="meta.hisLab"
                            label="Lab 1"
                            v-model="form.IdHisLab"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab')"
                            :error-messages="form.errors.get('IdHisLab')"
                            :readonly="readonly"
                        >
                        </v-autocomplete>
                    </v-col>

                    <!-- campo lab2 -->
                    <v-col cols="6">
                        <v-autocomplete dense outlined clearable
                            :items="meta.hisLab"
                            label="Lab 2"
                            v-model="form.IdHisLab2"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab2')"
                            :error-messages="form.errors.get('IdHisLab2')"
                            :readonly="readonly"
                        >
                        </v-autocomplete>
                    </v-col>

                    <!-- campo lab3 -->
                    <v-col cols="6">
                        <v-autocomplete dense outlined clearable
                            :items="meta.hisLab"
                            label="Lab 3"
                            v-model="form.IdHisLab3"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab3')"
                            :error-messages="form.errors.get('IdHisLab3')"
                            :readonly="readonly"
                        >
                        </v-autocomplete>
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

                    <v-col cols="12" v-if="_diagnosticosRelacionados.length">
                        <v-alert outlined type="warning" prominent border="left">

                            Ya existe diagnosticos asociados ({{ _diagnosticosRelacionados.map(x => x.Codigo).join(',') }})  al diagnostico ingresado. Verifique y elija solo uno de los diagnósticos. <br>
                            <span class="font-italic">Regla: Duplicidad de codigo SIS</span>
                            <!-- {{  _diagnosticosRelacionados }} -->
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

            </v-card-actions>
        </v-card>
    </v-dialog>


</template>

<script>
import SelectActividad from './SelectActividad.vue';

export default {
    props: {
        items: { type: Array, default: () => [] },
        meta: { type: Object},
        IdHis: { type: Number, default: null},
        tiposDx: {type: Array, default: () => []}
    },

    components: {
        SelectActividad,
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'ACTIVIDAD',
            apiResource: '/his/atenciones-his',
            saving: false,
            loading: false,
            loadingMeta: false,
            dialog: false,


            form: new Form({
                IdHis: null,
                IdTipoActividad: null,
                Codigo: null,
                TipoDx: null,
                Descripcion: null,
                IdHisLab: null,
                IdHisLab2: null,
                IdHisLab3: null,
                TipoItem: null,

                Orden: null, 

            }),

            action: 'create',

            loadedDx: false,

            /*tipos : [
                    { value : 'CP', text:'Procedimiento'},
                    { value : 'CX', text:'Diagnóstico'}
                ],*/

            loadedMeta: false,
        }
    },

    computed: {
        readonly(){
            return this.action =='delete'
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
        },

        _diagnosticosRelacionados() {
            const diagnosticos = this.items.filter(x => x.IdDiagnostico!=this.form.IdDiagnostico && x.CodigoSis && (x.CodigoSis == this.form.CodigoSis) )
            return diagnosticos;
        }

        
    },

    mounted(){
        //this.getMeta()
        //console.log('meta::'+JSON.stringify(this.meta));
        
    },

    methods: {

        changeDiagnostico(data) {

            if(data) {
                this.form.Codigo = data.Codigo
                this.form.Descripcion = data.Nombre
                this.form.TipoItem = data.Tipo.Tipo 
            }else {
                this.form.Codigo = null
                this.form.Descripcion = null
                this.form.TipoItem = null
            }
        },

        open({action='create', item=null}){
            
            this.form.clear()
            this.form.reset()
            this.action = action
            this.dialog = true

            this.$nextTick(() => {
                this.$refs.SelectActividad.reset()
            })

            if(action!='create'){
                this.form.fill(item)

                /*this.$nextTick(() => {
                    this.$refs.SelectDx.findAndSelect(item.IdDiagnostico)
                    this.loadedDx = true
                })*/
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = 'create'
            this.dialog = false
        },

        onSubmit(){
            this.$emit('selected', this.form.data())

            this.dialog = false

        },
        /*async onSubmit() {

            this.form.IdHis = this.IdHis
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
        },*/

    }
}
</script>


<template>

    <v-dialog v-model="dialog" width="500" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">

        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdDiagnostico  -->
                    <v-col cols="12">
                        <SelectDx
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            ref="SelectDx"
                            :readonly="readonly"
                            :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
                            @change="changeDiagnostico"
                            return-object
                        />
                    </v-col>

                    <!-- IdSubClasificacionDx -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="_subClasificacionesDx"
                            label="Tipo"
                            v-model="form.IdSubClasificacionDx"
                            hide-details="auto"
                            :error="form.errors.has('IdSubClasificacionDx')"
                            :error-messages="form.errors.get('IdSubClasificacionDx')"
                        ></v-select>
                    </v-col>
                    <!-- LABS -->
                    <LabForm :meta="meta" :form="form" v-if="HisProgramas"/>
                    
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
                >Actualizar</v-btn>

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
import { mapState } from 'vuex'
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'
import LabForm from './LabForm.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        IdFuenteFinanciamiento: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        items: { type: Array, default: () => [] },
        OtrasActividades: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
    },

    components: {
        SelectDx,LabForm
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNÓSTICO',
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
                IdHisLab: null,
                IdHisLab2: null,
                IdHisLab3: null,
                GrupoHis: 0,
                SubGrupoHis: 0,
                IdOrdenDx: null, // siempre null
                CodigoSis: null,
                LabNumeric: null,
                Lab2Numeric: null,
                Lab3Numeric: null,

                IdOrden: null,
            }),

            CodigoSis: null,

            action: 'create',

            loadedDx: false,

            meta: {
                hisLab: []
            },
            COD_LAB_NUMERICO: 999999
        }
    },

    computed: {
        ...mapState({
            orden: (state) => state.procedimiento.orden.orden,
        }),

        readonly() {
            return ['delete', 'show', 'edit'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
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
        _subClasificacionesDx(){
            return this.SubClasificacionesDx.filter(item => item.IdClasificacionDx== this.IdClasificacionDx)
        },

        _diagnosticosRelacionados() {
            const diagnosticos = this.items.filter(x => x.IdDiagnostico!=this.form.IdDiagnostico && x.CodigoSis && (x.CodigoSis == this.form.CodigoSis) )
            return diagnosticos;
        },

        apiResource(){
            if (this.orden.IdTipoServicio == 1) return '/externa/atencion-diagnosticos'
            else return '/procedimiento/atencion-diagnosticos'
        }
    },

    mounted(){
        //this.getMeta();
    },

    methods: {

        changeDiagnostico(data) {
            if(data) {
                this.form.IdDiagnostico = data.IdDiagnostico
                this.form.CodigoSis = data.CodigoSis
            }else {
                this.form.IdDiagnostico = null
                this.form.CodigoSis = null
            }
        },

        open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.action = action
            this.dialog = true

            this.$nextTick(() => {
                this.$refs.SelectDx.reset()
            })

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

            if(this.OtrasActividades.length > 0){
                this.$store.dispatch("SWAL_MESSAGE", {
                    title: "",
                    message: 'La Atención tiene registrada actividades his, para registrar diagnóstico, esas actividades deberán ser registradas en los procedimientos',
                    });
                return false;
            }

            this.form.IdAtencion = this.IdAtencion
            this.form.IdClasificacionDx = this.IdClasificacionDx
            this.form.IdOrden = this.orden.IdOrden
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
        },
    }
}
</script>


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
                    <!-- IdDiagnostico  -->
                    <v-col cols="12">
                        <SelectDx
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            ref="SelectDx"
                            :disabled="action != 'create'"
                            :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
                            @change="changeDiagnostico"
                            return-object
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
                    <template v-if="HisProgramas"> <!-- LABS -->
                        <!-- campo lab -->
                        <v-col :sm="isLabNumeric(form.IdHisLab) ? 9 : 12" :md="isLabNumeric(form.IdHisLab) ? 9 : 12">
                            <v-autocomplete dense outlined clearable
                                :loading="loadingMeta"
                                :items="meta.hisLab"
                                label="Lab 1"
                                v-model="form.IdHisLab"
                                hide-details="auto"
                                :error="form.errors.has('IdHisLab')"
                                :error-messages="form.errors.get('IdHisLab')"
                                :readonly="readonly"
                                @change="changeLab()"
                            >
                            </v-autocomplete>
                            
                        </v-col>
                        <v-col cols="3" v-if="isLabNumeric(form.IdHisLab)">
                            <v-text-field 
                                label="Número"
                                v-model="form.LabNumeric"
                                hide-details="auto"
                                dense outlined
                                :error="form.errors.has('LabNumeric')"
                                :error-messages="form.errors.get('LabNumeric')" 
                            />
                        </v-col>
                        
                        <!-- campo lab2 -->
                        <v-col :sm="isLabNumeric(form.IdHisLab2) ? 9 : 12" :md="isLabNumeric(form.IdHisLab2) ? 9 : 12">
                            <v-autocomplete dense outlined clearable
                                :items="meta.hisLab"
                                label="Lab 2"
                                v-model="form.IdHisLab2"
                                hide-details="auto"
                                :error="form.errors.has('IdHisLab2')"
                                :error-messages="form.errors.get('IdHisLab2')"
                                :readonly="readonly"
                                @change="changeLab()"
                            >
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="3" v-if="isLabNumeric(form.IdHisLab2)">
                            <v-text-field
                                label="Número"
                                v-model="form.Lab2Numeric"
                                hide-details="auto"
                                dense outlined
                                :error="form.errors.has('Lab2Numeric')"
                                :error-messages="form.errors.get('Lab2Numeric')"  
                            />
                        </v-col>

                        <!-- campo lab3 -->
                        <v-col :sm="isLabNumeric(form.IdHisLab3) ? 9 : 12" :md="isLabNumeric(form.IdHisLab3) ? 9 : 12">
                            <v-autocomplete dense outlined clearable
                                :items="meta.hisLab"
                                label="Lab 3"
                                v-model="form.IdHisLab3"
                                hide-details="auto"
                                :error="form.errors.has('IdHisLab3')"
                                :error-messages="form.errors.get('IdHisLab3')"
                                :readonly="readonly"
                                @change="changeLab()"
                            >
                            </v-autocomplete>
                            
                        </v-col>
                        <v-col cols="3" v-if="isLabNumeric(form.IdHisLab3)">
                            <v-text-field
                                label="Número"
                                v-model="form.Lab3Numeric"
                                hide-details="auto"
                                dense outlined
                                :error="form.errors.has('Lab3Numeric')"
                                :error-messages="form.errors.get('Lab3Numeric')"  
                            />
                        </v-col>
                    
                    </template>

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
        items: { type: Array, default: () => [] },
        OtrasActividades: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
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
        },
    },

    mounted(){
        this.getMeta();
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

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaLabList"};
                const { data } = await this.form.get("/externa/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

        isLabNumeric(IdHisLab){ 
            return this.meta.hisLab.find(item => item.value == IdHisLab)?.data.Codigo == this.COD_LAB_NUMERICO
        },

        changeLab(){
            if(!this.isLabNumeric(this.form.IdHisLab)) this.form.LabNumeric = null
            if(!this.isLabNumeric(this.form.IdHisLab2)) this.form.Lab2Numeric = null
            if(!this.isLabNumeric(this.form.IdHisLab3)) this.form.Lab3Numeric = null
        }
    }
}
</script>


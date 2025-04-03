<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                    <v-col cols="12">
                        <v-row>
                            <!-- Fecha -->
                            <v-col cols="12" sm="9">
                                <SelectProcedimiento v-model="form.IdProducto" label="Procedimiento"
                                    :error="form.errors.has('IdProducto')" 
                                    :error-messages="form.errors.get('IdProducto')"
                                    ref="SelectProcedimiento" :readonly="readonly"
                                />
                            </v-col>
                            <!-- tipo diagnostico -->
                            <v-col cols="12" sm="3">
                                <v-select dense outlined 
                                    :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)" 
                                    label="Tipo Dx" :readonly="readonly"
                                    v-model="form.IdSubclasificacionDx"
                                    hide-details="auto" 
                                    :error="form.errors.has('IdSubclasificacionDx')"
                                    :error-messages="form.errors.get('IdSubclasificacionDx')">
                                </v-select>
                            </v-col>

                            <!-- LABS -->
                            <LabForm :meta="meta" :form="form" />
                            <!--v-col cols="12" sm="5">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.hisLab"
                                    label="Lab 1"
                                    v-model="form.IdHisLab"
                                    hide-details="auto"
                                    :error="form.errors.has('IdHisLab')"
                                    :error-messages="form.errors.get('IdHisLab')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                >
                                </v-autocomplete>
                            </v-col>

                            <v-col cols="12" sm="5">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.hisLab"
                                    label="Lab 2"
                                    v-model="form.IdHisLab2"
                                    hide-details="auto"
                                    :error="form.errors.has('IdHisLab2')"
                                    :error-messages="form.errors.get('IdHisLab2')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                >
                                </v-autocomplete>
                            </v-col>

                            <v-col cols="12" sm="5">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.hisLab"
                                    label="Lab 3"
                                    v-model="form.IdHisLab3"
                                    hide-details="auto"
                                    :error="form.errors.has('IdHisLab3')"
                                    :error-messages="form.errors.get('IdHisLab3')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                >
                                </v-autocomplete>
                            </v-col-->
                        </v-row>
                    </v-col>
                </v-row>
                
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import SelectProcedimiento from './SelectProcedimiento.vue'
import LabForm from '../../../../../../ConsultaExterna/Resources/assets/js/components/Diagnostico2/LabForm.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        Diagnosticos: { type: Array, default: () => [] },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
    },
    components:{
        SelectProcedimiento,LabForm
    },

    data() {
        return {
            icon: 'mdi-clipboard-list',
            title: 'REGISTRAR ACTIVIDAD',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/his/otra-actividad',

            form: new Form({
                Id: null,
                IdAtencion: null,
                IdMedico: null,
                IdProducto: null,
                IdSubclasificacionDx: null,
                IdHisLab: null,
                IdHisLab2: null,
                IdHisLab3: null,

                LabNumeric: null,
                Lab2Numeric: null,
                Lab3Numeric: null,
            }),

            index: null,
            action: null,

            meta: {
                hisLab: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            procHeaders: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Procedimiento', value: 'Descripcion' },
                { text: '', value: 'action' },
            ],
            expanded: [],
            singleExpand: false,
        }
    },

    mounted() {
        this.getMeta()
        //console.log('diagnosticos::'+JSON.stringify(this.Diagnosticos));
    },
    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },
    },

    methods: {

        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdMedico = item.IdMedico
            }else{
                this.$nextTick(() => {
                    this.$refs.SelectProcedimiento.findAndSelect(item.IdProducto)
                })
                this.form.Id = item.Id
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }

            if(!this.loadedMeta){
                await this.getMeta()
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async onSubmit() {
            try {

                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.Id}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Actividad registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Actividad actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Actividad eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                if(error.response && error.response.status != 422){
                    this.$toast('error', error.message)
                }
                
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                const params = {service: "getMetaLabList"};
                const { data } = await this.form.get("/externa/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                //this.loadingMeta = false;
            }
        },
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }

    .custom-table >>> .v-data-table__expanded__content {
        box-shadow: none !important;
    }
</style>

<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>                
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdProducto -->
                    <v-col cols="12" sm="12">
                        <SelectProcedimiento v-model="form.IdProducto" label="Procedimiento"
                            :error="form.errors.has('IdProducto')" :error-messages="form.errors.get('IdProducto')"
                            ref="SelectProcedimiento" :IdTipoFinanciamiento="IdTipoFinanciamiento"
                            :IdPuntoCarga="IdPuntoCarga" 
                            :readonly="readonly" :clearable="clearable"/>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined item-value="IdDiagnostico"
                            :item-text="x => `${x.Codigo} - ${x.Diagnostico}`" :items="diagnosticos" label="Diagnóstico"
                            v-model="form.IdDiagnostico" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            @change="selectDx(diagnosticos, $event)"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>

                    <!-- tipo diagnostico -->
                    <v-col cols="12" v-if="HisProgramas" sm="2">
                        <v-select dense outlined 
                            :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)" 
                            label="Tipo"
                            v-model="form.IdSubclasificacionDx"
                            hide-details="auto" 
                            :error="form.errors.has('IdSubclasificacionDx')"
                            :error-messages="form.errors.get('IdSubclasificacionDx')"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>

                    <!-- CantidadSolicitada -->
                    <v-col cols="12" :sm="HisProgramas ? 2 : 3">
                        <v-text-field dense outlined type="number" min="1" label="Cant.Solicitada"
                            v-model="form.CantidadSolicitada" hide-details="auto"
                            :error="form.errors.has('CantidadSolicitada')"
                            :error-messages="form.errors.get('CantidadSolicitada')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>

                    <!-- CantidadEjecutada -->
                    <v-col cols="12" :sm="HisProgramas ? 2 : 3">
                        <v-text-field dense outlined type="number" min="1" label="Cant.Ejecutada"
                            v-model="form.CantidadEjecutada" hide-details="auto"
                            :error="form.errors.has('CantidadEjecutada')"
                            :error-messages="form.errors.get('CantidadEjecutada')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>
                     <!-- campo lab 1 -->
                     <v-col cols="12" sm="4" v-if="HisProgramas">
                        <v-autocomplete dense outlined
                            :items="meta.hisLab"
                            label="Lab 1"
                            v-model="form.IdHisLab"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab')"
                            :error-messages="form.errors.get('IdHisLab')"
                        :readonly="readonly" :clearable="clearable">
                        </v-autocomplete>
                    </v-col>

                    <!-- campo lab 2 -->
                    <v-col cols="12" sm="4" v-if="HisProgramas">
                        <v-autocomplete dense outlined
                            :items="meta.hisLab"
                            label="Lab 2"
                            v-model="form.IdHisLab2"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab2')"
                            :error-messages="form.errors.get('IdHisLab2')"
                        :readonly="readonly" :clearable="clearable">
                        </v-autocomplete>
                    </v-col>

                    <!-- campo lab 3 -->
                    <v-col cols="12" sm="4" v-if="HisProgramas">
                        <v-autocomplete dense outlined
                            :items="meta.hisLab"
                            label="Lab 3"
                            v-model="form.IdHisLab3"
                            hide-details="auto"
                            :error="form.errors.has('IdHisLab3')"
                            :error-messages="form.errors.get('IdHisLab3')"
                            :readonly="readonly" :clearable="clearable">
                        </v-autocomplete>
                    </v-col>

                    <!-- Resultado -->
                    <v-col cols="12">
                        <v-text-field dense outlined type="text" min="1" label="Resultado"
                            v-model="form.Resultado" hide-details="auto" maxlength="50"
                            :error="form.errors.has('Resultado')"
                            :error-messages="form.errors.get('Resultado')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>

                    <!-- Observacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2" auto-grow :items="diagnosticos" label="Observación"
                            v-model="form.Observacion" hide-details="auto" :error="form.errors.has('Observacion')"
                            :error-messages="form.errors.get('Observacion')"
                            :readonly="readonly" :clearable="clearable"></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <span><sup>*PUNTO CARGA: {{ IdPuntoCarga }}</sup></span>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" v-if="action == 'create'">Agregar</v-btn>

                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Actualizar</v-btn>

                <v-btn color="error" @click="onSubmit()" :loading="saving" v-if="action == 'delete'">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import SelectProcedimiento from './SelectProcedimiento.vue'

export default {
    props: {
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
    },

    components: {
        SelectProcedimiento,
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTO',
            apiResource: '/externa/atencion-procedimientos',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencionProcedimiento: null,
                IdAtencion: null,
                IdProducto: null,
                IdDiagnostico: null,
                CantidadSolicitada: null,
                CantidadEjecutada: null,
                Observacion: null,
                IdEvolucion: null,
                Resultado:null,

                IdSubclasificacionDx: null,
                IdHisLab: null,
                IdHisLab2: null,
                IdHisLab3: null,
            }),

            action: null,
            meta: {
                hisLab: []
            }
        }
    },

    created(){
        this.getMeta()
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
        open({ action = 'create', item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if (action != 'create') {
                this.form.fill(item)


                this.$nextTick(() => {
                    this.$refs.SelectProcedimiento.findAndSelect(item.IdProducto)
                })
            } else {
                this.form.IdAtencion = item.IdAtencion
                this.form.CantidadSolicitada = 1
                this.form.CantidadEjecutada = 1
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            // this.$refs.SelectProcedimiento.initFocus()
        },

        selectDx(diagnosticos, event){
            const diagnostico = diagnosticos.find( dx => dx.IdDiagnostico==event)
            this.form.IdSubclasificacionDx = diagnostico.IdSubClasificacionDx;
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdAtencionProcedimiento}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Procedimiento Registrado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Procedimiento Actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Procedimiento Eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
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

<style></style>

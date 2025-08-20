<template>
    <v-dialog v-model="dialog" width="920" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }} 
                <!-- - {{ IdTipoFinanciamiento }} -->
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>                
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdProducto -->
                    <v-col cols="12" :sm="HisProgramas ? 9 : 12">
                        <SelectProcedimiento v-model="form.IdProducto" label="Procedimiento"
                            :error="form.errors.has('IdProducto') || hasNullPriceError" 
                            :error-messages="form.errors.get('IdProducto') || (hasNullPriceError ? 'Este procedimiento no tiene precio' : '')"
                            ref="SelectProcedimiento" :IdTipoFinanciamiento="IdTipoFinanciamiento"
                            :IdPuntoCarga="IdPuntoCarga" :IdServicioIngreso="IdServicioIngreso"
                            :readonly="readonly" :clearable="clearable" @change="changeProcedimiento"/>
                    </v-col>
                    <!-- tipo diagnostico -->
                    <v-col cols="12" v-if="HisProgramas" sm="3">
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

                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined item-value="IdDiagnostico"
                            :item-text="x => `${x.Codigo} - ${x.Diagnostico}`" :items="diagnosticos" label="Diagnóstico"
                            v-model="form.IdDiagnostico" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>


                    <!-- CantidadSolicitada -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined type="number" min="1" label="Cant.Solicitada"
                            v-model="form.CantidadSolicitada" hide-details="auto"
                            :error="form.errors.has('CantidadSolicitada')"
                            :error-messages="form.errors.get('CantidadSolicitada')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>

                    <!-- CantidadEjecutada -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined type="number" min="1" label="Cant.Ejecutada"
                            v-model="form.CantidadEjecutada" hide-details="auto"
                            :error="form.errors.has('CantidadEjecutada')"
                            :error-messages="form.errors.get('CantidadEjecutada')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>
                    <!-- LABS -->
                    <LabForm :meta="meta" :form="form" v-if="HisProgramas" :clearable="clearable" :readonly="readonly"/>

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
import LabForm from './LabForm.vue'

export default {
    props: {
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
        IdServicioIngreso: { type: Number},
    },

    components: {
        SelectProcedimiento,LabForm
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTO',
            apiResource: '/externa/atencion-procedimientos',
            dialog: false,
            saving: false,
            loading: false,
hasNullPriceError: false,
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

                LabNumeric: null,
                Lab2Numeric: null,
                Lab3Numeric: null,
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
        changeProcedimiento(data) {
            if (!data) {
                this.selectedProcedimiento = null;
                this.hasNullPriceError = false;
                return;
            }

            // Guardar el objeto completo del procedimiento seleccionado
            this.selectedProcedimiento = data;
            
            // Verificar si el precio es null, undefined, vacío o 0
            const precio = parseFloat(data.Precio);
            if (isNaN(precio) || precio <= 0) {
                this.hasNullPriceError = true;
                this.$toast("warning", "Este Procedimiento no tiene Precio para este financiamiento", { timeout: 5000 });
                
                // Limpiar el campo después de un breve delay
                setTimeout(() => {
                    this.form.IdProducto = null;
                    this.hasNullPriceError = false;
                    
                    // Limpiar el campo del autocomplete
                    if (this.$refs.SelectProcedimiento && this.$refs.SelectProcedimiento.$refs.autocomplete) {
                        this.$refs.SelectProcedimiento.$refs.autocomplete.internalValue = null;
                    }
                }, 100);
            } else {
                this.hasNullPriceError = false;
            }
        },
        open({ action = 'create', item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.selectedProcedimiento = null; 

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

        /*selectDx(diagnosticos, event){
            const diagnostico = diagnosticos.find( dx => dx.IdDiagnostico==event)
            this.form.IdSubclasificacionDx = diagnostico.IdSubClasificacionDx;
        },*/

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

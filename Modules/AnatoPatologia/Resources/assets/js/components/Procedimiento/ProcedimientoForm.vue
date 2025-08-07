<template>
    <v-dialog v-model="dialog" width="920" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }} 
                <!-- {{ this.form.IdDiagnostico }} -->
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
                            :IdPuntoCarga="IdPuntoCarga" :clearable="clearable" :readonly="readonly"/>
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="8">
                        <v-text-field dense outlined label="Diagnóstico" 
                            v-model="diagnosticoDisplay" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            readonly>
                        </v-text-field>
                    </v-col>

                    <!-- tipo diagnostico -->
                    <v-col cols="12" sm="4">
                        <v-select dense outlined 
                            :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)" 
                            label="Tipo" :clearable="clearable" :readonly="readonly"
                            v-model="form.IdSubclasificacionDx"
                            hide-details="auto" 
                            :error="form.errors.has('IdSubclasificacionDx')"
                            :error-messages="form.errors.get('IdSubclasificacionDx')">
                        </v-select>
                    </v-col>

                    <!-- CantidadSolicitada -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined type="number" min="1" label="Cantidad Solicitada"
                            v-model="form.CantidadSolicitada" hide-details="auto"
                            :error="form.errors.has('CantidadSolicitada')"
                            :error-messages="form.errors.get('CantidadSolicitada')"
                            readonly></v-text-field>
                    </v-col>

                    <!-- CantidadEjecutada -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined type="number" min="1" label="Cantidad Ejecutada"
                            v-model="form.CantidadEjecutada" hide-details="auto"
                            :error="form.errors.has('CantidadEjecutada')"
                            :error-messages="form.errors.get('CantidadEjecutada')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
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
    },

    components: {
        SelectProcedimiento,
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTO',
            apiResource: '/anatopatologia/atencion-procedimientos',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencionProcedimiento: null,
                IdAtencion: null,
                IdProducto: null,
                IdDiagnostico: null,
                CodigoDx: null,
                DescripcionDx: null,
                CantidadSolicitada: null,
                CantidadEjecutada: null,
                Observacion: null,
                IdEvolucion: null,
                Resultado:null,

                IdSubclasificacionDx: null,
            }),

            action: null,
        }
    },

    created(){
        // this.getMeta()
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        diagnosticoDisplay: {
            get() {
                return `${this.form.CodigoDx} - ${this.form.DescripcionDx}`;
            },
            set() {} // No hace nada (solo lectura)
        }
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

        // async getMeta() {
        //     try {
        //         const params = {service: "getMetaLabList"};
        //         const { data } = await this.form.get("/externa/common", { params });
        //         this.meta = data;
        //     } catch (error) {
        //         this.$toast("error", error.message);
        //     } finally {
        //         //this.loadingMeta = false;
        //     }
        // },
    }
}
</script>

<style></style>

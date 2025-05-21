<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdProducto -->
                    <v-col cols="12" sm="12">
                        <SelectProcedimiento v-model="form.IdProducto" label="Procedimiento"
                            :error="form.errors.has('IdProducto')" :error-messages="form.errors.get('IdProducto')"
                            ref="SelectProcedimiento" :IdTipoFinanciamiento="IdTipoFinanciamiento"
                            :IdPuntoCarga="IdPuntoCarga"
                            :IdServicio="IdServicio" :readonly="readonly" :clearable="clearable"
                            />
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined item-value="IdDiagnostico"
                            :item-text="x => `${x.Codigo} - ${x.Diagnostico}`" :items="diagnosticos" label="Diagnóstico"
                            v-model="form.IdDiagnostico" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')" :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>

                    <!-- CantidadSolicitada -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined type="number" min="1" label="Cant. Solicitada"
                            v-model="form.CantidadSolicitada" hide-details="auto"
                            :error="form.errors.has('CantidadSolicitada')"
                            :error-messages="form.errors.get('CantidadSolicitada')"
                            readonly
                            ></v-text-field>
                    </v-col>

                    <!-- CantidadEjecutada -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined type="number" min="1" label="Cant. Ejecutada"
                            v-model="form.CantidadEjecutada" hide-details="auto"
                            :error="form.errors.has('CantidadEjecutada')" :readonly="readonly" :clearable="clearable"
                            :error-messages="form.errors.get('CantidadEjecutada')"></v-text-field>
                    </v-col>

                    <!-- Observacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3" auto-grow :items="diagnosticos" label="Observación" :readonly="readonly" 
                            v-model="form.Observacion" hide-details="auto" :error="form.errors.has('Observacion')" :clearable="clearable"
                            :error-messages="form.errors.get('Observacion')"></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <span><sup>*PUNTO CARGA: {{ IdPuntoCarga }}</sup></span>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" v-if="action == 'create'">Crear</v-btn>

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
        IdServicio: { type: Number },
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
            }),

            action: null,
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

    watch: {
        'form.CantidadEjecutada': {
            immediate: true,
            handler(value) {
                this.form.CantidadSolicitada = value
            }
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
                this.form.IdEvolucion = item.IdEvolucion
                // this.form.CantidadSolicitada = 1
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
        }
    }
}
</script>

<style></style>

<template>

    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdProducto -->
                    <v-col cols="12" sm="12">
                        <SelectProcedimiento ref="SelectProcedimiento"
                            v-model="form.IdProducto"
                            label="Procedimiento" clearable
                            :error="form.errors.has('IdProducto')"
                            :error-messages="form.errors.get('IdProducto')"
                            :IdTipoFinanciamiento="IdTipoFinanciamiento"
                            :IdPuntoCarga="IdPuntoCarga"
                        />
                    </v-col>

                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="9">
                        <v-select dense outlined clearable
                            item-value="IdDiagnostico"
                            :item-text="x => `${x.Codigo} - ${x.Diagnostico}`"
                            :items="diagnosticos"
                            label="Diagnóstico"
                            v-model="form.IdDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                        ></v-select>
                    </v-col>

                    <!-- Cantidad -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined clearable
                            type="number" min="1"
                            :items="diagnosticos"
                            label="Cantidad"
                            v-model="form.Cantidad"
                            hide-details="auto"
                            :error="form.errors.has('Cantidad')"
                            :error-messages="form.errors.get('Cantidad')"
                        ></v-text-field>
                    </v-col>

                    <!-- Observacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined clearable
                            rows="2"
                            :items="diagnosticos"
                            label="Observación"
                            v-model="form.Observacion"
                            hide-details="auto"
                            :error="form.errors.has('Observacion')"
                            :error-messages="form.errors.get('Observacion')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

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
import SelectProcedimiento from '@moduleCommon/components/Select/SelectProcedimiento.vue'

export default {
    props: {
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        SelectProcedimiento,
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'SOLICITUD DE PROCEDIMIENTO',
            apiResource: '/common/solicitudes-procedimientos',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdSolicitudProc: null,
                IdCuenta: null,
                IdProducto: null,
                IdDiagnostico: null,
                Cantidad: null,
                Observacion: null,
            }),

            action: null,
        }
    },

    methods: {
        open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)

                this.$nextTick(() => {
                    this.$refs.SelectProcedimiento.findAndSelect(this.form.IdProducto)
                })
            }else {
                this.form.IdCuenta = item.IdCuenta
            }
        },

        close(){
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

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitudProc}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Procedimiento Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Procedimiento Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Procedimiento Eliminado!')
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

<style>

</style>

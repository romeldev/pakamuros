<template>

    <v-dialog v-model="dialog" width="850" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                    <v-col cols="12" sm="12" md="4">
                        <v-card outlined color="blue lighten-4">
                            <v-card-text>
                                <v-icon left small>mdi-calendar</v-icon> {{ form.Fecha? $moment(form.Fecha).format('DD/MM/YYYY HH:mm'): '' }} <br>
                                <v-icon left small>mdi-account</v-icon> {{ form.Empleado }} <br>
                                <v-icon left small>mdi-monitor</v-icon> {{ form.NombrePc }} <br>

                                <v-icon left small>mdi-gesture-tap-button</v-icon> Acción: {{ form.Accion }} <br>
                                <v-icon left small>mdi-table</v-icon> Tabla: {{ form.Tabla }} <br>
                                <v-icon left small>mdi-numeric</v-icon> Registro: {{ form.IdRegistro }} <br>

                                <span v-if="form.Observaciones">
                                    Observaciones: {{ form.Observaciones }} <br>
                                </span>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="12" md="8">
                        <v-card outlined color="#2F2F2F" >
                            <v-card-text >
                                <pre class="white--text" >{{ form.Payload }}</pre>
                            </v-card-text>
                        </v-card>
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
export default {
    data() {
        return {
            icon: 'mdi-database-eye',
            title: 'AUDITORÍA',
            apiResource: '/common/auditorias',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAuditoria: null,
                Fecha: null,
                Tabla: null,
                IdRegistro: null,
                Accion: null,
                IdEmpleado: null,
                IdListItem: null,
                NombrePc: null,
                Pbservaciones: null,
                Payload: null,
                Empleado: null,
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
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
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

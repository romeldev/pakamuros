<template>
    <v-dialog v-model="dialog" width="360" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Hora -->
                    <v-col cols="6">
                        <v-text-field dense outlined type="time"
                            label="Hora"
                            v-model="form.Hora"
                            hide-details="auto"
                            :error="form.errors.has('Hora')"
                            :error-messages="form.errors.get('Hora')"
                        ></v-text-field>
                    </v-col>
                    <!-- Cantidad -->
                    <v-col cols="6">
                        <v-text-field dense outlined
                            label="Cantidad"
                            v-model="form.Cantidad"
                            hide-details="auto"
                            :error="form.errors.has('Cantidad')"
                            :error-messages="form.errors.get('Cantidad')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" text
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >REGISTRAR</v-btn>
                <v-btn color="error" text
                    @click="onDelete()"
                    v-if="action=='show'"
                    :loading="deleting"
                    :disabled="saving"
                >ELIMINAR</v-btn>
                <v-btn color="success" text
                    @click="onUpdate()"
                    v-if="action=='show'"
                    :loading="saving"
                    :disabled="deleting"
                >ACTUALIZAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calendar-outline',
            title: 'KARDEX - REGISTRO',
            dialog: false,
            saving: false,
            deleting: false,
            loading: false,
            apiResource: '/enfermeria/kardex-registros',

            form: new Form({
                IdRegistro: null,
                IdKardex: null,
                TipoRecurso: null,
                IdRecurso: null,
                IdItem: null,
                IdEmpleado: null,
                Fecha: null,
                Hora: null,
                Cantidad: null,
            }),

            index: null,
            action: null,
        }
    },

    methods: {
        async open({action, item}){
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.action = action
            // if(action==='create'){
            //     this.form.IdKardex = item.IdKardex
            //     this.form.IdKardexFecha = item.IdKardexFecha
            //     this.form.IdKardexDetalle = item.IdKardexDetalle
            //     this.form.Cantidad = item.Dosis
            //     this.form.Hora = this.$moment().format('HH:mm')
            //     this.form.IdEmpleado = this.$store.getters['GET_USER_ID']
            // }else{
            //     const itemTmp = JSON.parse(JSON.stringify(item))
            //     this.form.fill(itemTmp)
            // }

            this.form.fill(JSON.parse(JSON.stringify(item)))
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async onUpdate() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `${this.apiResource}/${this.form.IdRegistro}`
                const { data } = await this.form.submit(method, url)
                // return
                this.$toast('success', 'Kardex Actualizado!')
                this.$emit('submited', {action: 'edit', item: data.data, index: this.index })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                this.form.clear()
                const method = 'DELETE'
                const url = `${this.apiResource}/${this.form.IdRegistro}`
                const { data } = await this.form.submit(method, url)
                // return
                this.$toast('info', 'Kardex Eliminado!')
                this.$emit('submited', {action: 'delete', item: this.form.data(), index: this.index })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdRegistro}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Kardex Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Kardex Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Kardex Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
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

<style>

</style>

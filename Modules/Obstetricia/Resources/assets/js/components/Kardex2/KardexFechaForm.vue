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
                    <!-- Fecha -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdEmpleado -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Responsable"
                            v-model="form.IdEmpleado"
                            hide-details="auto"
                            :error="form.errors.has('IdEmpleado')"
                            :error-messages="form.errors.get('IdEmpleado')"
                            readonly
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn color="primary" block
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >CREAR</v-btn>
                <v-btn color="success" block
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error" block
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calendar-outline',
            title: 'KARDEX - FECHA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/kardex-fechas',

            form: new Form({
                IdKardexFecha: null,
                IdEmpleado: null,
                Fecha: null,
            }),

            index: null,
            action: null,
        }
    },

    methods: {
        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdKardex = item.IdKardex
                this.form.IdEmpleado = item.IdEmpleado
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DD')
                this.form.fill(itemTmp)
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdKardexFecha}`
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

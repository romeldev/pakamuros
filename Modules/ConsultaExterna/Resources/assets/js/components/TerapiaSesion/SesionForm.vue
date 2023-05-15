<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                    <v-col cols="12" sm="6">
                        <InfoSignosVitales
                            :Temp="form.SignosVitales.Temp"
                            :Peso="form.SignosVitales.Peso"
                            :Talla="form.SignosVitales.Talla"
                            :Pulso="form.SignosVitales.Pulso"
                            :Presion="form.SignosVitales.Presion"
                            :Sato2="form.SignosVitales.Sato2"
                            :Fc="form.SignosVitales.Fc"
                            :Fr="form.SignosVitales.Fr"
                        />

                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- Fecha -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                    disabled
                                ></v-text-field>
                            </v-col>

                            <!-- Comentario -->
                            <v-col cols="12">
                                <v-textarea dense outlined rows="3"
                                    label="Comentario"
                                    v-model="form.Comentario"
                                    hide-details="auto"
                                    :error="form.errors.has('Comentario')"
                                    :error-messages="form.errors.get('Comentario')"
                                ></v-textarea>
                            </v-col>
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
                >Registrar</v-btn>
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
export default {
    props: {
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'mdi-clipboard-edit-outline',
            title: 'SESION',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/externa/terapias-sesiones',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdSesion: null,
                IdOrden: null,
                Fecha: null,
                Comentario: null,
                SignosVitales: {},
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
                this.form.IdOrden = item.IdOrden
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)

                console.log('form', this.form.data())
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSesion}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Sesión registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Sesión actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Sesión eliminada!')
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

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>

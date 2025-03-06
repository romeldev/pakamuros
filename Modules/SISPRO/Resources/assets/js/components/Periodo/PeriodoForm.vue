<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="month"
                            label="Periodo"
                            v-model="form.Periodo"
                            hide-details="auto"
                            :error="form.errors.has('Periodo')"
                            :error-messages="form.errors.get('Periodo')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="number"
                            label="Correlativo"
                            v-model="form.Correlativo"
                            hide-details="auto"
                            :error="form.errors.has('Correlativo')"
                            :error-messages="form.errors.get('Correlativo')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'delete'"
                    :disabled="loading"
                >Eliminar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'edit'"
                    :disabled="loading"
                >Actualizar</v-btn>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'create'"
                    :disabled="loading"
                >Crear</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            tab: 0,
            icon: 'mdi-calendar',
            title: 'PERIODOS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/periodos',
            loadingFuas: false,

            form: new Form({
                IdPeriodo: null,
                Periodo: null,
                Correlativo: '00001',
            }),


            action: 'create',

            fuas: [],

            fuaHeaders: [
                { text: 'FUA', value: 'Numero' },
                { text: 'FECHA', value: 'FechaAtencion' },
                { text: 'PACIENTE', value: 'Paciente' },
                { text: 'SERVICIO', value: 'Servicio' },
                { text: 'PERIODO', value: 'Periodo' },
                { text: 'ESTADO', value: 'Estado' },
                { text: 'OPCIONES', value: '' },
            ],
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

    methods: {
        async open({action, item}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action=action

            if(action!='create'){
                this.form.fill(item)
            }else {
                this.form.Periodo = this.$moment().format('YYYY-MM')
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
            this.fuas = []
        },

        async getFuas() {
            if( !(this.form.Anio && this.form.Mes)) return false

            try {
                this.loadingFuas = true
                const params = {
                    Anio: this.form.Anio,
                    Mes: this.form.Mes,
                }
                const {data} = await axios.get(`/sis/fuas/listado/pendientes-envio`, {params})
                this.fuas = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar fuas pendientes de envio')
            } finally {
                this.loadingFuas = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdPeriodo}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Periodo generado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Periodo actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Periodo eliminado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }
                this.close()
            } catch (error) {
                if(error.response?.status!==422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title class="d-flex pa-0">
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
            </v-card-title>
            <v-card-text>
                mostrar trama
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn class="orange" dark
                    v-if="this.form.IdSolicitud && !form.Enviado && action=='edit'"
                    :loading="sending"
                >
                    <v-icon left>mdi-send</v-icon>
                    Enviar
                </v-btn>
            </v-card-actions>
        </v-card>


    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-code-json',
            title: 'ATENCIÓN - TRAMA',
            apiResource: '/fhir/renhice/atenciones',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencion: null,
                IdCuenta: null,
            }),

            action: null,


            sending: false,
        }
    },


    methods: {

        async open({action, item=null}) {
            this.dialog = true
            this.action = action
            this.tab = 'datos'

            if(!this.loadedMeta) await this.getMeta()
        },


        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReferenciaForm',
                }
                const {data} = await this.form.get('/refcon/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitud}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Contrareferencia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Contrareferencia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    },

}
</script>



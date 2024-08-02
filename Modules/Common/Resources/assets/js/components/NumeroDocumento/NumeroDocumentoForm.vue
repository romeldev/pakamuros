<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>

                    <!-- IdCajaCaja -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined clearable
                            :items="meta.CajaCaja"
                            label="Id Caja"
                            v-model="form.IdCajaCaja"
                            hide-details="auto"
                            :error="form.errors.has('IdCajaCaja')"
                            :error-messages="form.errors.get('IdCajaCaja')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoComprobante-->
                    <v-col cols="12">
                        <v-autocomplete dense outlined clearable
                            :items="meta.TipoComprobante"
                            label="Tipo de Comprobante"
                            v-model="form.IdTipoComprobante"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoComprobante')"
                            :error-messages="form.errors.get('IdTipoComprobante')"
                        ></v-autocomplete>
                    </v-col>


                    <!-- nroserie -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° de Serie"
                            v-model="form.nroSerie"
                            hide-details="auto"
                            :error="form.errors.has('nroSerie')"
                            :error-messages="form.errors.get('nroSerie')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- nrodocumento -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° de Documento"
                            v-model="form.nroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('nroDocumento')"
                            :error-messages="form.errors.get('nroDocumento')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <!-- nrodocinicial -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° de Documento Inicial"
                            v-model="form.nroDocInicial"
                            hide-details="auto"
                            :error="form.errors.has('nroDocInicial')"
                            :error-messages="form.errors.get('nroDocInicial')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- nroDocFinal -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° de Documento Final"
                            v-model="form.nroDocFinal"
                            hide-details="auto"
                            :error="form.errors.has('nroDocFinal')"
                            :error-messages="form.errors.get('nroDocFinal')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- seImprime -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Se Imprime"
                            v-model="form.seImprime"
                            hide-details="auto"
                            :error="form.errors.has('seImprime')"
                            :error-messages="form.errors.get('seImprime')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- facturaSinIGV -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Factura Sin IGV"
                            v-model="form.facturaSinIGV"
                            hide-details="auto"
                            :error="form.errors.has('facturaSinIGV')"
                            :error-messages="form.errors.get('facturaSinIGV')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-note-text',
            title: 'Numero de Documento',
            apiResource: '/common/numerodocumento',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                idNumDocumento: null,
                IdCajaCaja: null,
                IdTipoComprobante: null,

                nroSerie: null,
                nroDocumento: null,
                nroDocInicial: null,
                nroDocFinal: null,
                seImprime: null,
                facturaSinIGV: null,

            }),

            action: null,

            meta: {
                CajaCaja: [],
                TipoComprobante: [],

            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delelte', 'show'].includes(this.action)
        }
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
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
                    service: 'getMetaNroDocumentoForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log(this.meta)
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.idNumDocumento}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'N° de Documento registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'N° de Documento actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'N° de Documento eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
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

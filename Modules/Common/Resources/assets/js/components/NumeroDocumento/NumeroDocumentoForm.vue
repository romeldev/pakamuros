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
                            label="Caja"
                            v-model="form.IdCaja"
                            hide-details="auto"
                            :error="form.errors.has('IdCaja')"
                            :error-messages="form.errors.get('IdCaja')"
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
                            v-model="form.NroSerie"
                            hide-details="auto"
                            :error="form.errors.has('NroSerie')"
                            :error-messages="form.errors.get('NroSerie')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- nrodocumento -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="N° de Documento"
                            v-model="form.NroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <!-- nrodocinicial -->
                    <v-col cols="6">
                        <v-text-field dense outlined
                            label="N° de Documento Inicial"
                            v-model="form.NroDocumentoInicial"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumentoInicial')"
                            :error-messages="form.errors.get('NroDocumentoInicial')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- nroDocFinal -->
                    <v-col cols="6">
                        <v-text-field dense outlined
                            label="N° de Documento Final"
                            v-model="form.NroDocumentoFinal"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumentoFinal')"
                            :error-messages="form.errors.get('NroDocumentoFinal')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- seImprime -->
                    <!-- <v-col cols="12">
                        <v-text-field dense outlined
                            label="Se Imprime"
                            v-model="form.SeImprime"
                            hide-details="auto"
                            :error="form.errors.has('SeImprime')"
                            :error-messages="form.errors.get('SeImprime')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col> -->
                    <!-- facturaSinIGV PUEDES MOSTRARLA SI GUSTAS-->
                    <!-- <v-col cols="12">
                        <v-text-field dense outlined
                            label="Factura Sin IGV"
                            v-model="form.FacturaSinIGV"
                            hide-details="auto"
                            :error="form.errors.has('FacturaSinIGV')"
                            :error-messages="form.errors.get('FacturaSinIGV')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col> -->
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
                IdNumDocumento: null,
                IdCaja: null,
                IdTipoComprobante: null,

                NroSerie: null,
                NroDocumento: null,
                NroDocumentoInicial: null,
                NroDocumentoFinal: null,
                SeImprime: null,
                FacturaSinIGV: 0,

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
            return ['delete', 'show'].includes(this.action)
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdNumDocumento}`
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

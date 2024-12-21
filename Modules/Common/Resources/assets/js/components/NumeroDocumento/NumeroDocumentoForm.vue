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
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>

                    <!-- IdCajaCaja -->
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined clearable
                            :items="meta.CajaCaja"
                            label="Caja"
                            v-model="form.IdCaja"
                            hide-details="auto"
                            :error="form.errors.has('IdCaja')"
                            :error-messages="form.errors.get('IdCaja')"
                            :readonly="readonly"
                            :disabled="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoComprobante-->
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined clearable
                            :items="meta.TipoComprobante"
                            label="Tipo de Comprobante"
                            v-model="form.IdTipoComprobante"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoComprobante')"
                            :error-messages="form.errors.get('IdTipoComprobante')"
                            :readonly="readonly"
                            :disabled="readonly"
                        ></v-autocomplete>
                    </v-col>


                    <!-- nroserie -->
                    <v-col cols="12" sm="12" md="6">
                        <v-text-field dense outlined
                            label="N° de Serie"
                            v-model="form.NroSerie"
                            hide-details="auto" clearable
                            :error="form.errors.has('NroSerie')"
                            :error-messages="form.errors.get('NroSerie')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- nrodocumento -->
                    <v-col cols="12" sm="12" md="6">
                        <v-text-field dense outlined
                            label="N° de Documento"
                            v-model="form.NroDocumento"
                            hide-details="auto" clearable
                            :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- nrodocinicial -->
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined
                            label="N° de Documento Inicial"
                            v-model="form.NroDocumentoInicial"
                            hide-details="auto" clearable
                            :error="form.errors.has('NroDocumentoInicial')"
                            :error-messages="form.errors.get('NroDocumentoInicial')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- nroDocFinal -->
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined
                            label="N° de Documento Final"
                            v-model="form.NroDocumentoFinal"
                            hide-details="auto" clearable
                            :error="form.errors.has('NroDocumentoFinal')"
                            :error-messages="form.errors.get('NroDocumentoFinal')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- seImprime -->
                    <v-col cols="6" sm="6" md="6">
                        <v-checkbox
                            dense class="custom-checkbox"
                            label="Se Imprime"
                            v-model="form.SeImprime"
                            hide-details="auto"
                            :true-value="1"
                            :false-value="0"
                            :error="form.errors.has('SeImprime')"
                            :error-messages="form.errors.get('SeImprime')"
                            :disabled="readonly"
                        ></v-checkbox>
                    </v-col>
                    <!-- facturaSinIGV PUEDES MOSTRARLA SI GUSTAS-->
                    <v-col cols="6" sm="6" md="6">
                        <v-checkbox
                            dense class="custom-checkbox"
                            label="Factura Sin IGV"
                            :true-value="1"
                            :false-value="0"
                            v-model="form.FacturaSinIGV"
                            hide-details="auto"
                            :error="form.errors.has('FacturaSinIGV')"
                            :error-messages="form.errors.get('FacturaSinIGV')"
                            :disabled="readonly"
                        />
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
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
            title: 'CAJA N° DE DOCUMENTO',
            apiResource: '/common/numerodocumento',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                // IdNumDocumento: null,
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
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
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
                this.saving = true;
                this.form.clear()

                // Determina el método según la acción
                const method = this.action === 'edit' ? 'PUT' : (this.action === 'delete' ? 'DELETE' : 'POST');

                // Construye la URL
                const url = method === 'POST'
                    ? `${this.apiResource}`
                    : `${this.apiResource}/${this.form.IdCaja}/${this.form.IdTipoComprobante}`;

                // Verifica que IdCaja e IdTipoComprobante tengan valores válidos
                if (method !== 'POST' && (!this.form.IdCaja || !this.form.IdTipoComprobante)) {
                    this.$toast('error', 'IdCaja y IdTipoComprobante son requeridos para actualizar o eliminar.');
                    return;
                }
                console.log(this.form);
                // Envío de datos
                const { data } = await this.form.submit(method, url);

                // Mensajes de éxito según la acción
                if (this.action === 'create') {
                    this.$toast('success', 'N° de Documento registrada!');
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex });
                } else if (this.action === 'edit') {
                    this.$toast('success', 'N° de Documento actualizada!');
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex });
                } else if (this.action === 'delete') {
                    this.$toast('info', 'N° de Documento eliminada!');
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex });
                }

                this.close(); // Cierra el diálogo después de un envío exitoso
            } catch (error) {
                console.error(error);
                this.$toast('error', error.message);
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>
<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>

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
                    <!-- Codigo -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Codigo"
                            v-model="form.codigo"
                            hide-details="auto"
                            :error="form.errors.has('codigo')"
                            :error-messages="form.errors.get('codigo')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripción"
                            v-model="form.descripcion"
                            hide-details="auto"
                            :error="form.errors.has('descripcion')"
                            :error-messages="form.errors.get('descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>

                    <!-- loginPC -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Login PC"
                            v-model="form.loginPC"
                            hide-details="auto"
                            :error="form.errors.has('loginPC')"
                            :error-messages="form.errors.get('loginPC')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- impresoraDefault -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Impresora Default"
                            v-model="form.impresoraDefault"
                            hide-details="auto"
                            :error="form.errors.has('impresoraDefault')"
                            :error-messages="form.errors.get('impresoraDefault')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- impresora2 -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Impresora 02"
                            v-model="form.impresora2"
                            hide-details="auto"
                            :error="form.errors.has('impresora2')"
                            :error-messages="form.errors.get('impresora2')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>


                    <!-- IdTipoComprobante -->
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

                    <!-- serieImpresoraDefault
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Serie Impresora Default"
                            v-model="form.serieImpresoraDefault"
                            hide-details="auto"
                            :error="form.errors.has('serieImpresoraDefault')"
                            :error-messages="form.errors.get('serieImpresoraDefault')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                     serieImpresora2
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Serie Impresora 02"
                            v-model="form.serieImpresora2"
                            hide-details="auto"
                            :error="form.errors.has('serieImpresora2')"
                            :error-messages="form.errors.get('serieImpresora2')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>-->
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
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
            icon: 'mdi-codepen',
            title: 'Caja - Caja',
            apiResource: '/common/cajacaja',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                idcaja: null,
                codigo: null,
                descripcion: null,
                loginPC: null,
                impresoraDefault: null,
                impresora2: null,
                IdTipoComprobante: null,
                serieImpresoraDefault: null,
                serieImpresora2: null,

            }),

            action: null,

            meta: {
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
                    service: 'getMetaCajaCajaForm',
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.idcaja}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Caja registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Caja actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Caja eliminada!')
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

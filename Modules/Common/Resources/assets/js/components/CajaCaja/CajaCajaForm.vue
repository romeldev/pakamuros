<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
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
                    <!-- Codigo -->
                    <v-col cols="12" sm="12" md="6">
                        <v-text-field dense outlined
                            label="Código"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Codigo')"
                            :error-messages="form.errors.get('Codigo')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Descripcion -->
                    <v-col cols="12" sm="12" md="6">
                        <v-text-field dense outlined
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- loginPC -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Login PC"
                            v-model="form.loginPC"
                            hide-details="auto"
                            :error="form.errors.has('loginPC')"
                            :error-messages="form.errors.get('loginPC')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- impresoraDefault -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Impresora Default"
                            v-model="form.ImpresoraDefault"
                            hide-details="auto"
                            :error="form.errors.has('ImpresoraDefault')"
                            :error-messages="form.errors.get('ImpresoraDefault')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- impresora2 -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Impresora 02"
                            v-model="form.Impresora2"
                            hide-details="auto"
                            :error="form.errors.has('Impresora2')"
                            :error-messages="form.errors.get('Impresora2')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>


                    <!-- IdTipoComprobante -->
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined
                            :items="meta.TipoComprobante"
                            label="Tipo de Comprobante"
                            v-model="form.idTipoComprobante"
                            hide-details="auto"
                            :error="form.errors.has('idTipoComprobante')"
                            :error-messages="form.errors.get('idTipoComprobante')"
                            :clearable="clearable"
                            :disabled="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- SerieImpresoraDefault -->
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Serie Impresora Default"
                            v-model="form.SerieImpresoraDefault"
                            hide-details="auto"
                            :error="form.errors.has('SerieImpresoraDefault')"
                            :error-messages="form.errors.get('SerieImpresoraDefault')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- SerieImpresora2 -->
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Serie Impresora 02"
                            v-model="form.SerieImpresora2"
                            hide-details="auto"
                            :error="form.errors.has('SerieImpresora2')"
                            :error-messages="form.errors.get('SerieImpresora2')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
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
            icon: 'mdi-codepen',
            title: 'CAJA AJUSTES',
            apiResource: '/common/cajacaja',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdCaja: null,
                Codigo: null,
                Descripcion: null,

                loginPC: null,

                ImpresoraDefault: null,
                Impresora2: null,
                idTipoComprobante: null,
                SerieImpresoraDefault: null,
                SerieImpresora2: null,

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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdCaja}`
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

<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Tipo -->
                    <v-col cols="12" sm="12" md="6">
                        <v-text-field dense outlined
                            label="Tipo"
                            v-model="form.Tipo"
                            hide-details="auto"
                            :error="form.errors.has('Tipo')"
                            :error-messages="form.errors.get('Tipo')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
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
                    <!-- ValorTexto -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Valor Texto"
                            v-model="form.ValorTexto"
                            hide-details="auto"
                            :error="form.errors.has('ValorTexto')"
                            :error-messages="form.errors.get('ValorTexto')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- ValorInt -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Valor Int"
                            v-model="form.ValorInt"
                            hide-details="auto"
                            :error="form.errors.has('ValorInt')"
                            :error-messages="form.errors.get('ValorInt')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    
                    <!-- ValorFloat -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Valor Float"
                            v-model="form.ValorFloat"
                            hide-details="auto"
                            :error="form.errors.has('ValorFloat')"
                            :error-messages="form.errors.get('ValorFloat')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="1"
                            label="Descripción" auto-grow
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-textarea>
                    </v-col>

                    <!-- Grupo -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.grupos"
                            label="Grupo"
                            v-model="form.Grupo"
                            hide-details="auto"
                            :error="form.errors.has('Grupo')"
                            :error-messages="form.errors.get('Grupo')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>
             
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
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
            tab: 0,
            icon: 'mdi-alpha-p-circle',
            title: 'PARÁMETRO',
            apiResource: '/common/parametros',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdParametro: null,
                Tipo: null,
                Codigo: null,
                ValorTexto: null,
                ValorInt: null,
                ValorFloat: null,
                Descripcion: null,
                Grupo: null,
            }),

            action: null,

            meta: {
                grupos: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly(){
            return ['delete', 'show'].includes(this.action)
        },
        clearable(){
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

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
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
                    service: 'getMetaParametroForm',
                }
                const {data} = await this.form.get('/common', {params})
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdParametro}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Parametro registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Parametro actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Parametro eliminado!')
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
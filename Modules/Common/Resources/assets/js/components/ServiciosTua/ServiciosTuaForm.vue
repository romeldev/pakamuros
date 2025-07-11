<template>
    <v-dialog
        v-model="dialog" width="550" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-2">
                <v-row>
                    <!-- Campo para el nombre -->
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Nombre"
                            v-model="form.Nombre"
                            hide-details="auto"
                            :error="form.errors.has('Nombre')"
                            :error-messages="form.errors.get('Nombre')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>  
                    <!-- IdAgrupacionServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.GrupoServiciosTua"
                            label="Servicio Grupo"
                            v-model="form.IdAgrupacionServicio"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdAgrupacionServicio')"
                            :error-messages="form.errors.get('IdAgrupacionServicio')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-autocomplete>
                    </v-col>

                    <!-- campo para la hora -->
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="time"
                            label="Hora"
                            v-model="form.Hora"
                            hide-details="auto"
                            :error="form.errors.has('Hora')"
                            :error-messages="form.errors.get('Hora')"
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
            icon: 'mdi-hospital-box-outline',
            title: 'Servicios TUA',
            apiResource: '/common/serviciostua',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdServicio: null,
                Nombre: null,
                IdAgrupacionServicio: null,
                Hora: null,
            }),
            action: null,

            meta: {
                GrupoServiciosTua: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            };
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

            async open({ action, item=null}) {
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
                    service: 'getMetaGrupoServiciosTuaForm', //PERMITE CAPTURAR LOS METADATOS
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                //console.log(this.meta)
            } catch (error) {
                //console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

            async onSubmit() {
                try {
                    this.saving = true
                    this.form.clear()

                    const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                    const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdServicio}`

                    const { data } = await this.form.submit(method, url)

                    if (this.action == 'create') {
                        console.log("zzzzz")
                        this.$toast('success', 'Registrado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.index, })
                    } else if (this.action == 'edit') {
                        this.$toast('success', ' Actualizado!')
                        this.$emit('submited', { action: this.action, item: data.data, index: this.index, })
                    } else if (this.action == 'delete') {
                        this.$toast('info', 'Eliminado!');
                        this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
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

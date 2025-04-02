<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="800"
        persistent
        :loading="loadingMeta"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}&nbsp;
                <v-chip small dark color="warning">{{ form.CodigoMuestra }}</v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="12" class="mb-n2">
                            <div class="alert alert-info text-center">
                                <h5 class="mb-0">{{form.nombreSolicitud}}</h5>
                            </div>
                    </v-col>

                    <template v-if="[1, 2, 3, 4, 5, 6].includes(this.form.IdTipoSolicitud)">
                        <template v-if="[1, 4].includes(this.form.IdTipoSolicitud)">
                            <v-col cols="12" sm="6">
                                <v-checkbox
                                    v-model="form.detallesSub.Tejido"
                                    label="Procesador de Tejidos"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioTejido != null"
                                    :error="form.errors.has('detallesSub.Tejido')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Tejido')" 
                                ></v-checkbox>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Tejido"
                                    v-model="form.detallesSub.UserTejido" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserTejido')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserTejido')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                            <v-col cols="12" sm="6" v-if="this.form.detallesSub.UsuarioTejido != null">
                                <v-checkbox
                                    v-model="form.detallesSub.Inclusion"
                                    label="Inclusión"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioInclusion != null"
                                    :error="form.errors.has('detallesSub.Inclusion')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Inclusion')" 
                                ></v-checkbox>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Inclusion"
                                    v-model="form.detallesSub.UserInclusion" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserInclusion')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserInclusion')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                        </template>
                        <template v-if="[2, 6].includes(this.form.IdTipoSolicitud) || ([1, 4].includes(this.form.IdTipoSolicitud) && this.form.detallesSub.UsuarioInclusion != null)">
                            <v-col cols="12" sm="6">
                                <v-checkbox
                                    v-model="form.detallesSub.Corte"
                                    label="Corte"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioCorte != null"
                                    :error="form.errors.has('detallesSub.Corte')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Corte')" 
                                ></v-checkbox>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Corte"
                                    v-model="form.detallesSub.UserCorte" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserCorte')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserCorte')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                        </template>
                        
                        <template v-if="([3, 5].includes(this.form.IdTipoSolicitud)) || 
                                    ([1, 2, 4, 6].includes(this.form.IdTipoSolicitud) && this.form.detallesSub.UsuarioCorte != null)">
                            <v-col cols="12" sm="6">
                                <v-checkbox
                                    v-model="form.detallesSub.Coloracion"
                                    label="Coloración y Montaje"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioColoracion != null" 
                                    :error="form.errors.has('detallesSub.Coloracion')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Coloracion')" 
                                ></v-checkbox>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Coloración"
                                    v-model="form.detallesSub.UserColor" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserColor')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserColor')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                        </template>
                        <template v-if="[3].includes(this.form.IdTipoSolicitud) && this.form.detallesSub.UsuarioColoracion != null">
                            <v-col cols="12" sm="2">
                                <v-checkbox
                                    v-model="form.detallesSub.Prelectura"
                                    label="Pre Lectura"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioPrelectura != null"
                                    :error="form.errors.has('detallesSub.Prelectura')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Prelectura')" 
                                ></v-checkbox>
                            </v-col>
                            <v-col cols="12" sm="4" v-if="this.form.detallesSub.Prelectura == true">
                                <v-textarea dense outlined rows="1" label="Descripción"
                                    v-model="form.detallesSub.DescripcionPrelectura" hide-details="auto"
                                    :error="form.errors.has('detallesSub.DescripcionPrelectura')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.DescripcionPrelectura')"
                                    :readonly="readonly || this.form.detallesSub.UsuarioPrelectura != null" :clearable="clearable"
                                ></v-textarea>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Pre Lectura"
                                    v-model="form.detallesSub.UserLectura" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserLectura')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserLectura')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                        </template>
                        <template v-if="(this.form.IdTipoSolicitud == 3 && this.form.detallesSub.UsuarioPrelectura != null) || 
                                    ([1, 2, 4, 5, 6].includes(this.form.IdTipoSolicitud) && this.form.detallesSub.UsuarioColoracion != null)">
                            <v-col cols="12" sm="6">
                                <v-checkbox
                                    v-model="form.detallesSub.Lamina"
                                    label="Entrega de Láminas"
                                    dense hide-details
                                    class="custom-checkbox"
                                    :readonly="readonly || this.form.detallesSub.UsuarioLamina != null"
                                    :error="form.errors.has('detallesSub.Lamina')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.Lamina')" 
                                ></v-checkbox>
                            </v-col>
                            <!-- <v-col cols="12" sm="6" v-if="action != 'create'">
                                <v-textarea dense outlined rows="1" label="Usuario Revisa Lámina"
                                    v-model="form.detallesSub.UserLamina" hide-details="auto"
                                    :error="form.errors.has('detallesSub.UserLamina')" auto-grow
                                    :error-messages="form.errors.get('detallesSub.UserLamina')"
                                    readonly
                                ></v-textarea>
                            </v-col> -->
                        </template>
                    </template>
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
            icon: 'mdi-chart-gantt',
            title: 'SUBPROCESOS',
            apiResource: '/anatopatologia/subprocesos',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                detallesSub: {
                    Tejido: null,
                    Inclusion: null,
                    Corte: null,
                    Coloracion: null,
                    Lamina: null,
                    Prelectura: null,
                    DescripcionPrelectura: null,
                },
                EstadoPro: 1,

            IdTipoSolicitud: null,
            nombreSolicitud: null,
            CodigoMuestra: null,

            }),

            action: null,
            paciente: {},
            atencion: {},

            loadingMeta: false,
            // loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            // if(!this.loadedMeta) await this.getMeta()

            if(this.action !== 'create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdInforme}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Informe registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Informe actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Informe eliminado!')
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
<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
<template>
    <v-dialog
        v-model="dialog"
        scrollable
        persistent
        width="420"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon class="mr-2" large color="red darken-3">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()"
                    v-if="_canClose"
                >
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-container style="height: 150px;">
                    <v-row
                        class="fill-height"
                        align-content="center"
                        justify="center"
                    >
                        <!-- inicio -->
                        <v-col cols="12" class="text-center" v-if="!status">
                            <v-btn
                                dark
                                @click="onSignature()"
                                color="red darken-3"
                                :loading="signing"
                                class="mx-auto"
                            >
                                Firmar
                                <v-icon right>mdi-pen</v-icon>
                            </v-btn>
                        </v-col>

                        <!-- success -->
                        <v-col cols="12" class="text-center" v-else-if="status === 'ok'">
                            <v-icon size="52" color="green">mdi-check-bold</v-icon>
                            <br>
                            <span class="text-subtitle-1 font-weight-bold">Documento(s) firmados!</span>
                        </v-col>

                        <!-- cancel -->
                        <v-col cols="12" class="text-center" v-else-if="status === 'cancel'">
                            <v-icon size="52" color="error">mdi-close-thick</v-icon>
                            <br>
                            <span class="text-subtitle-1 font-weight-bold">Firma cancelada</span>
                        </v-col>

                        <!-- progress -->
                        <v-col cols="12" v-else>
                            <v-row>
                                <v-col cols="12" class="text-subtitle-1 text-center">
                                    {{ message }}
                                </v-col>
                                <v-col cols="12">
                                    <v-progress-linear
                                        color="red darken-3"
                                        indeterminate
                                        rounded
                                        height="8"
                                    ></v-progress-linear>
                                </v-col>
                            </v-row>
                        </v-col>

                    </v-row>
                </v-container>

                <div id="workspace"></div>
            </v-card-text>

            <!-- <v-card-actions>
                {{ status }}
            </v-card-actions> -->
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        closeAfterSignature: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            icon: 'mdi-seal-variant',
            title: 'FIRMAR DIGITAL',
            apiResource: '/firma/firmar',
            dialog: false,
            saving: false,

            form: new Form({
                id: null
            }),

            token: null,
            loadingToken: false,

            loadingWorkspace: false,
            loadingConfig: false,

            chanelName: null,

            status: null,
            message: null,
            signing: false,

            configToken: {
                // meta: {
                //     docs: [
                //         { TipoReporte: 'FORMATO_CE', IdReporte: 780077, Source: 'http://pakamuros.test/firma/atenciones-historias?IdAtencion=780077' },
                //         { TipoReporte: 'RECETA', IdReporte: 203957, Source: 'http://pakamuros.test/common/receta-farms/203957/prescripcion' },
                //     ]
                // },
                // param: {
                //     oneByOne: true, // cuando se firma uno por uno
                // }
            }
        }
    },

    mounted() {
        const userId = this.$user().IdEmpleado
        this.chanelName = `signature.${userId}`
        // this.open()
    },

    computed: {
        _canClose() {
            return this.status === 'ok' || this.status === 'cancel' || this.status === null
        }
    },

    methods: {
        setStatus(status, message) {
            this.status = status
            this.message = message

            if(status === 'cancel' || status === 'ok') {
                this.signing = false
            }
        },


        async onSignature() {
            this.signing = true

            this.setStatus('token', 'Obteniendo token...')

            await this.getToken()

            if(!this.token) {
                this.setStatus('cancel', 'Error al obtener token')
                return
            }

            this.setStatus('workspace', 'Conectando con el servidor...')

            await this.startSignature()
        },

        async getToken() {
            try {
                this.loadingToken = true
                this.destroyIframe()
                this.token = null
                const {data} = await axios.post('/firma/process/token', this.configToken)
                this.token = data.token
            } catch (error) {
                console.error(`getToken() -> ${error.message}`)
            } finally {
                this.loadingToken = false
            }
        },

        async startSignature() {
            try {
                this.loadingWorkspace = true
                this.destroyIframe()
                await this.createIframe(this.token)
            } catch (error) {
                this.$toast('error', error.message)                
            } finally {
                this.loadingWorkspace = false
            }
        },

        createIframe(token) {
            return new Promise((resolve, reject) => {
                const iframe = document.createElement('iframe');
                iframe.id = 'workspace-iframe';
                iframe.src = `/firma/workspace/${token}`;
                iframe.width = '100%';
                iframe.height = '50px';
                iframe.style.display = 'none';

                // Agregar evento para cuando el iframe se cargue
                iframe.onload = () => {
                    resolve(iframe); // Resuelve la promesa con el elemento iframe
                };

                // Agregar evento para manejar errores de carga
                iframe.onerror = () => {
                    reject(new Error('Failed to load iframe'));
                };

                document.getElementById('workspace').appendChild(iframe);
            });
        },

        destroyIframe() {
            const iframe = document.getElementById('workspace-iframe')
            if (iframe) {
                iframe.parentNode.removeChild(iframe)
            }
        },

        startChanel() {
            Echo.private(this.chanelName)
            .listen('.signature.start', (e) => {
                this.setStatus('start', 'Iniciando proceso...')
            })
            .listen('.signature.param', (e) => {
                this.setStatus('param', 'Firmando...')
            })
            .listen('.signature.upload', (e) => {
                this.setStatus('upload', 'Subiendo archivos...')
            })
            .listen('.signature.ok', (e) => {
                this.setStatus('ok', 'Documentos firmados!')
                // TODO: firma finalizada cerrar formulario
                this.$emit('signature:ok', { docs: e.signed_docs})
            })
            .listen('.signature.cancel', (e) => {
                this.setStatus('cancel', 'La firma se canceló')
            })
        },

        leaveChanel() {
            Echo.leave(this.chanelName)
        },

        async onSendParam() {
            // crear un iframe dentro del div con id workspace
            const iframe = document.createElement('iframe')
            iframe.id = 'workspace-iframe'
            iframe.src = '/firma/workspace'
            iframe.width = '100%'
            iframe.height = '200px'
            // iframe.style.display = 'none'
            document.getElementById('workspace').appendChild(iframe)
        },

        open(config) {
            this.startChanel()
            this.form.clear()
            this.form.reset()
            this.dialog = true


            this.configToken = config.token

            if(config.onSignature === true) {
                this.onSignature()
            }
        },

        close() {
            this.destroyIframe()
            this.leaveChanel()
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.status = null
            this.message = null
            this.signing = false
        },
    }
}
</script>

<style>

</style>

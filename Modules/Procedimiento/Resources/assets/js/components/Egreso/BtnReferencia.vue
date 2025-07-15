<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <label class="pt-1">
                <span class="font-weight-bold text--blue">{{ title }}</span>
                
           
                <span
                    v-if="_isSent"
                    class="text-caption"
                >({{Referencia.Numero}})</span>

                <span
                    v-if="_hasIdSolicitud && !_isSent"
                    class="text-caption font-weight-bold"
                    style="color: #FF6060;"
                >(PENDIENTE)</span>
                
                <v-chip
                    class="ml-3 text-white text-uppercase"
                    x-small
                    v-if="_hasIdSolicitud"
                    :color="Referencia.Estado.Color"
                >{{ Referencia.Estado.Descripcion }}</v-chip>

            </label>

            <v-spacer></v-spacer>

            <v-btn x-small fab
                elevation="0"
                title="Generar"
                @click="onGenerate"
                color="blue"
                v-if="!_hasIdSolicitud && EsAutor"
                class="heartbeat"
            >
                <v-icon small class="text-white">mdi-auto-fix</v-icon>
            </v-btn>

            <v-btn x-small fab
                elevation="0"
                title="Enviar"
                @click="onSend"
                v-if="_hasIdSolicitud && !_isSent && EsAutor"
                color="refcon"
                :loading="sending"
            >
                <v-icon small class="text-white">mdi-send</v-icon>
            </v-btn>

            <v-btn x-small fab
                elevation="0"
                title="Firmar referencia"
                @click="onSign"
                v-if="_isSent && !_isSigned && EsAutor"
                color="firma"
            >
                <v-icon small class="text-white">mdi-draw</v-icon>
            </v-btn>

            <v-icon color="firma"
                v-if="_isSigned"
                title="Referencia firmada"
            >mdi-seal-variant</v-icon>

            <v-menu offset-y>
                <template v-slot:activator="{ on, attrs }">
                    <v-btn
                        color="grey darken-1"
                        dark
                        v-bind="attrs"
                        v-on="on"
                        icon
                        small
                        class="ml-3"
                        v-show="_hasIdSolicitud"
                        :loading="deleting"
                    >
                        <v-icon>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <v-list dense class="py-0">
                    <v-list-item @click="onReport" v-if="_hasIdSolicitud">
                        <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-file</v-icon>
                                            Reporte
                                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="onEdit" v-if="_hasIdSolicitud && !_isSent && EsAutor">
                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="onAnular" v-if="_hasIdSolicitud && !_isSent && EsAutor">
                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-arrow-left-top-bold</v-icon>
                                            Anular
                                        </v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-card-subtitle>
        <!-- <v-card-text>
            <pre>{{ Contrareferencia }}</pre>
        </v-card-text> -->

        <ReferenciaForm
            ref="ReferenciaForm"
            @submited="handleReferenciaForm"
        />

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </v-card>
</template>
<script>
import ReferenciaForm from '@moduleRefcon/components/Referencia/ReferenciaForm.vue';
export default {

    props: {
        IdCuenta: { type: Number },
        Referencia: { type: Object, default: {} },
        EsAutor: { type: Boolean, default: false },
    },

    components: {
        ReferenciaForm,
    },

    data() {
        return {
            icon: 'mdi-folder-arrow-right',
            title: 'REFERENCIA',
            sending: false,
            signing: false,
            deleting: false,
            // 1. Generar, 2. Enviar, 3. Anular (solo si no esta enviado), Firmar (solo si esta enviado)
        }
    },

    computed: {
        _hasIdSolicitud() {
            return !!this.Referencia.IdSolicitud
        },

        _isSent() {
            return this.Referencia.IsSent===true
        },

        _isSigned() {
            return this.Referencia.IsSigned===true
        },
    },
    
    methods: {
        open() {
            this.onGenerate()
        },

        onGenerate() {
            this.$refs.ReferenciaForm.open({
                action: 'create',
                item: {
                    IdCuenta: this.IdCuenta,
                }
            })
        },

        onEdit() {
            this.$refs.ReferenciaForm.open({
                action: 'edit',
                item: {
                    IdSolicitud: this.Referencia.IdSolicitud,
                }
            })
        },

        onSign() {
            this.signing = true
            const id = this.Referencia.IdSolicitud
            const originUrl = window.location.origin
            const config = {
                onSignature: true,
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'REFERENCIA', IdReporte: id, Source: `${originUrl}/reporte/hoja-referencia/${id}` },
                        ]
                    },
                    param: {
                        certificationSignature: true, // Unico firmante
                        visiblePosition : false,
                        positionx: 20,
                        positiony: 800,
                        stampWordWrap: 60,
                        //signatureStyle: 2,

                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },

        async onSend() {
            this.sending = true;
            await this.$refs.ReferenciaForm.onSend(this.Referencia.IdSolicitud);
            this.sending = false;
        },

        async onAnular() {
            this.deleting = true;
            await this.$refs.ReferenciaForm.onDelete(this.Referencia.IdSolicitud);
            this.deleting = false;
        },

        async onClose() {
            this.$refs.ReferenciaForm.onClose()
        },

        onReport() {
            window.open(`/reporte/hoja-referencia/${this.Referencia.IdSolicitud}`, '_blank')
        },

        handleReferenciaForm({action, item}) {
            if(action === 'create' || action === 'update') {
                const data = {
                    IdSolicitud: item.IdSolicitud,
                    IdRefcon: item.IdRefcon,
                    Numero: item.Numero,
                    IdEstado: item.IdEstado,
                    Estado: item.Estado,
                    IsSent: item.IsSent,
                }
                this.$store.commit('procedimiento/orden/SET_REFERENCIA', data)
            }
            
            if(action === 'delete') {
                this.$store.commit('procedimiento/orden/SET_REFERENCIA', {}) // default = {}
            }

            if(action === 'send') {
                const data = {
                    IdSolicitud: item.IdSolicitud,
                    IdRefcon: item.IdRefcon,
                    Numero: item.Numero,
                    IdEstado: item.IdEstado,
                    Estado: item.Estado,
                    IsSent: item.IsSent,
                }
                this.$store.commit('procedimiento/orden/SET_REFERENCIA', data)
            }

            this.$emit('submited', {action, item})
        },

        handleSignatureOk({docs}) {
            // console.warn('handleSignatureOk', docs);
            this.signing = false
            const data = JSON.parse(JSON.stringify(this.Referencia))
            data.IsSigned = true
            this.$store.commit('procedimiento/orden/SET_REFERENCIA', data)
            this.$refs.FirmaDigital.close()
        },
    }
}
</script>

<style>
@keyframes heartbeat {
    0% {
        transform: scale(1);
        /* background-color: red; */
    }

    50% {
        transform: scale(1.2);
        /* background-color: yellow; */
    }

    100% {
        transform: scale(1);
        /* background-color: blue; */
    }
}

.heartbeat {
    animation: heartbeat 1s infinite;
}
</style>
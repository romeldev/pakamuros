<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>CONTRAREFERENCIA</b>
            <v-spacer></v-spacer>

            <v-btn-toggle v-model="btnGroup" borderless>
                <!-- <v-btn small
                    title="Generar"
                    @click="onGenerar"
                    :disabled="_hasIdSolicitud"
                >
                    <v-icon small>mdi-auto-fix</v-icon>
                </v-btn> -->
                <v-btn small
                    title="Anular"
                    @click="onAnular"
                    :disabled="!_hasIdSolicitud"
                >
                    <v-icon small>mdi-delete</v-icon>
                </v-btn>
                <v-btn small
                    title="Editar"
                    @click="onEditar"
                    :disabled="!_hasIdSolicitud"
                >
                    <v-icon small>mdi-pencil</v-icon>
                </v-btn>
                <!-- <v-btn small
                    title="Enviar"
                    @click="onSend"
                    :disabled="!_hasIdSolicitud"
                >
                    <v-icon small>mdi-send</v-icon>
                </v-btn> -->
                <!-- <v-btn small
                    title="Firmar"
                    @click="onFirmar"
                    :disabled="!_hasIdSolicitud"
                >
                    <v-icon small>mdi-draw</v-icon>
                </v-btn> -->
                <v-btn small
                    title="Reporte"
                    @click="onReporte"
                    :disabled="!_hasIdSolicitud"
                >
                    <v-icon small>mdi-file-document</v-icon>
                </v-btn>
            </v-btn-toggle>
            
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-1">


            <v-btn
                small
                class="primary"
                v-if="!_hasIdSolicitud"
                @click="onGenerar"
            >
                <v-icon small left>mdi-auto-fix</v-icon>
                Generar
            </v-btn>


            <v-btn
                small
                color="refcon"
                v-if="_hasIdSolicitud"
                @click="onSend"
            >
                <v-icon small left>mdi-send</v-icon>
                Enviar
            </v-btn>

            <v-btn
                small
                color="firma"
                v-if="_isSent"
                @click="onSend"
            >
                <v-icon small left>mdi-draw</v-icon>
                Firmar
            </v-btn>

            <v-chip
                small dark label
                :color="Contrareferencia.Estado?.Color"
                v-if="Contrareferencia.IdSolicitud"
            >
                {{ Contrareferencia.Estado?.Descripcion }}
            </v-chip>

            <!-- <v-icon color="orange" title="Documento firmado">mdi-seal-variant</v-icon> -->

            
        </v-card-text>
        <v-card-actions>
            <pre>{{ Contrareferencia }}</pre>
        </v-card-actions>

        <ContrareferenciaForm
            ref="ContrareferenciaForm"
            @submited="handleContrareferenciaForm"
        />
    </v-card>
</template>
<script>
import ContrareferenciaForm from '@moduleRefcon/components/Contrareferencia/ContrareferenciaForm.vue';
export default {

    props: {
        IdCuenta: { type: Number },
        Contrareferencia: { type: Object, default: {} },
    },

    components: {
        ContrareferenciaForm,
    },

    computed: {
        _hasIdSolicitud() {
            return !!this.Contrareferencia.IdSolicitud
        },

        _isSent() {
            return this.Contrareferencia.IsSent===true
        }
    },
    
    data() {
        return {
            dialog: false,
            btnGroup: null,

            // 1. Generar, 2. Enviar, 3. Anular (solo si no esta enviado), Firmar (solo si esta enviado)
        }
    },

    methods: {
        openDialog() {
            this.dialog = true

            
        },
     
        onGenerar() {
            this.$refs.ContrareferenciaForm.open({
                action: 'create',
                item: {
                    IdCuenta: this.IdCuenta,
                }
            })
        },

        onEditar() {
            this.$refs.ContrareferenciaForm.open({
                action: 'edit',
                item: {
                    IdSolicitud: this.Contrareferencia.IdSolicitud,
                }
            })
        },

        onSend() {
            this.$refs.ContrareferenciaForm.onSend(this.Contrareferencia.IdSolicitud);
        },

        async onAnular() {
            this.$refs.ContrareferenciaForm.onDelete(this.Contrareferencia.IdSolicitud);
        },

        onFirmar() {
            console.log('onFirmar')
        },

        onReporte() {
            console.log('onReporte')
        },

        handleContrareferenciaForm({action, item}) {
            if(action === 'create' || action === 'update') {
                const data = {
                    IdSolicitud: item.IdSolicitud,
                    IdRefcon: item.IdRefcon,
                    Numero: item.Numero,
                    IdEstado: item.IdEstado,
                    Estado: item.Estado,
                }
                this.$store.commit('externa/atencion/SET_CONTRAREFERENCIA', data)
            }else if(action === 'delete') {
                this.$store.commit('externa/atencion/SET_CONTRAREFERENCIA') // default = {}
            }
        },
    }
}
</script>

<style>

</style>
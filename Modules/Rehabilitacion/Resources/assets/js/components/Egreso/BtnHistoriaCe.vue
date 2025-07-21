<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <label class="pt-1">
                <span class="font-weight-bold">{{ title }}</span>

                <span
                    class="text-caption"
                >({{ IdCuenta }})</span>
            </label>

            <v-spacer></v-spacer>

            <v-btn x-small fab
                elevation="0"
                title="Firmar Reporte"
                @click="onSign"
                v-if="!_isSigned && EsAutor"
                color="firma"
            >
                <v-icon small class="text-white">mdi-draw</v-icon>
            </v-btn>

            <v-icon color="firma"
                v-if="_isSigned"
                title="Reporte firmado"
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
                    >
                        <v-icon>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <v-list dense class="py-0">
                    <v-list-item @click="onReport">
                        <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-file</v-icon>
                                            Reporte
                                        </v-list-item-title>
                    </v-list-item>
                    <!-- <v-list-item @click="onAnular" v-if="_isSigned">
                        <v-list-item-title>
                            Anular
                        </v-list-item-title>
                    </v-list-item> -->
                </v-list>
            </v-menu>
        </v-card-subtitle>
        <!-- <v-card-text>
            <pre>{{ Contrareferencia }}</pre>
        </v-card-text> -->

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </v-card>
</template>
<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        ReporteReh: { type: Object, default: {} },
        EsAutor: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'REPORTE TÓPICO',
            signing: false,
        }
    },

    computed: {
        _hasIdDoc() {
            return !!this.ReporteReh.IdDoc
        },

        _isSigned() {
            return this.ReporteReh.IsSigned===true
        }
    },
    
    methods: {
        onSign() {
            this.signing = true
            const originUrl = window.location.origin
            const config = {
                onSignature: true,
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'REPORTE_REH', IdReporte: this.IdAtencion, Source: `${originUrl}/rehabilitacion/reportes/${this.IdAtencion}/formato` },
                        ]
                    },
                    param: {
                        certificationSignature: true, // Unico firmante
                        visiblePosition : false,
                        positionx: 20,
                        positiony: 800,
                        stampWordWrap: 60,
                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },

        async onAnular() {

        },

        onReport() {
            // window.open(`/reporte/formato-ce/${this.IdAtencion}`, '_blank')
            window.open(`/rehabilitacion/reportes/${this.IdAtencion}/formato`, '_blank')
        },

        handleSignatureOk({docs}) {
            this.signing = false
            const data = JSON.parse(JSON.stringify(this.ReporteReh))
            data.IsSigned = true
            this.$store.commit('rehabilitacion/atencion/SET_INFORME_REH', data)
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
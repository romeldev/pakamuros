<template>
    <div>
        <v-btn-toggle
            borderless
            class="elevation-1"
            style="top: 3px;"
            ref="btnToggle"
        >
            <v-btn small
                :loading="deleting"
                @click="verHistoria()"
            >
                <v-icon left color="orange" v-if="atencion.IdReporteHistoriaCe">mdi-file-lock-open</v-icon>
                <v-icon left v-else>mdi-file-document-outline</v-icon>
                HISTORIA
            </v-btn>

            <v-btn small
                :loading="deleting"
                @click="firmarHistoria()"
                title="Firmar historia"
                color="orange"
                style="min-width: 32px; padding: 0 8px"
                v-if="tieneEgreso && !atencion.IdReporteHistoriaCe"
            >
                <v-icon small color="white">mdi-draw</v-icon>
            </v-btn>

            
        </v-btn-toggle>

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'

export default {

    data() {
        return {
            deleting: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
        }),

        tieneEgreso()
        {
            return this.atencion.Egreso.TieneEgreso
        }
    },

    methods: {

        handleSignatureOk({docs}) {
            const IdDoc = docs[0].IdDoc
            this.$store.commit('externa/atencion/SET_ATENCION_PROP', {
                prop: 'IdReporteHistoriaCe',
                value: IdDoc
            })
        },

        verHistoria() {
            window.open(`/reporte/formato-ce/${this.atencion.IdAtencion}`, '_blank')
        },

        firmarHistoria() {
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'HISTORIA_CE', IdReporte: this.atencion.IdAtencion, Source: `${originUrl}/reporte/formato-ce/${this.atencion.IdAtencion}` },
                            // { TipoReporte: 'SAMPLE', IdReporte: 1, Source: 'https://pdfobject.com/pdf/sample.pdf' },
                            // { TipoReporte: 'DUMMY', IdReporte: 1, Source: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf' },
                        ]
                    },
                    param: {
                        // oneByOne: true, // true: Firmar un documento a la vez (cuando hay varios documentos)
                        certificationSignature: true, // Unico firmante

                        // para especificar la posicion de la firma visiblePosition debe ser false
                        visiblePosition : false,
                        positionx: 20,
                        positiony: 800,
                        stampWordWrap: 60,
                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },

        async anularFirma() {
            try {
                this.deleting = true
                const {data} = await axios.delete(`/firma/docs/${this.atencion.IdReporteHistoriaCe}`)
                this.$store.commit('externa/atencion/SET_ATENCION_PROP', {
                    prop: 'IdReporteHistoriaCe',
                    value: null
                })
            } catch (error) {
                this.$toast('error', 'Error al anular firma')
            } finally {
                this.deleting = false
            }
        },
    }
}
</script>

<style>

</style>
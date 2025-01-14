<template>
    <div>
        <v-btn
            small
            @click.stop="firmarHistoria"
            title="Firmar historia"
            color="orange"
            style="min-width: 32px; padding: 0 8px;"
        >
            <v-icon small color="white">mdi-draw</v-icon>
        </v-btn>

        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'

export default {

    props: {
        solicitud: { type: Object}
    },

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
            return  true;//this.atencion.Egreso.TieneEgreso
        },

        _canFirmar() {
            return true
            /*
            return this.tieneEgreso
                && !this.atencion.IdReporteHistoriaCe
                && this.$user().IdMedico === this.atencion.IdMedicoIngreso*/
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

        firmarHistoria() {
            const originUrl = window.location.origin
            console.log(`url::${originUrl}/reporte/solicitud-sop/${this.solicitud.id}`);
            
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'HISTORIA_CE', IdReporte: this.atencion.IdAtencion, Source: `${originUrl}/reporte/solicitud-sop/${this.solicitud.id}` },
                            // { TipoReporte: 'SAMPLE', IdReporte: 1, Source: 'http://pakamuros.test/HISTORIA_CE_EXAMPLE.pdf' },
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
                        // positiony: 780,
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
                    // value: null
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

<style scoped>
    v-list-item {
        display: flex;
        align-items: center;
        cursor: pointer;
        padding: 8px;
        transition: background-color 0.2s;
    }
    .v-list-item:hover {
        background-color: rgba(0, 0, 0, 0.04);
    }
</style>
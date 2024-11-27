<template>
    <div class="d-inline-block">
        <v-btn-toggle dense>
            <v-btn
                :color="hasFirma? 'orange': ''"
                :class="hasFirma? 'white--text': ''"
                @click="onReport()"
                :loading="deleting"
            >
                <v-icon :class="hasFirma? 'white--text': ''" left>{{ hasFirma? 'mdi-file-lock-outline': 'mdi-file-outline' }}</v-icon>
                {{ title }}
            </v-btn>
            <v-menu offset-y left>
                <template v-slot:activator="{ on, attrs }">
                    <v-btn
                        v-bind="attrs"
                        v-on="on"
                    >
                        <v-icon>mdi-menu-down</v-icon>
                    </v-btn>
                </template>
                <v-list class="py-0">
                    <v-list-item @click="onFirmar()" v-if="!hasFirma">
                        <v-list-item-title>Firmar</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="onAnularFirma()" v-if="hasFirma" :disabled="deleting">
                        <v-list-item-title>Anular firmado</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-btn-toggle>
    <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk" 
        />
    </div>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number, required: true },
        IdFormatoCe: { type: String },
    },

    data() {
        return {
            title: 'FORMATO CE',
            deleting: false,
        }
    },

    computed: {
        hasFirma() {
            return !!this.IdFormatoCe
        }
    },

    methods: {
        handleSignatureOk({docs}) {
            const IdDoc = docs[0].IdDoc
            this.$store.commit('externa/atencion/SET_ATENCION_PROP', {
                prop: 'IdFormatoCe',
                value: IdDoc
            })
        },

        onFirmar() {
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'FORMATO_CE', IdReporte: this.IdAtencion, Source: `${originUrl}/externa/reportes/${this.IdAtencion}/formato` },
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

        async onAnularFirma() {
            try {
                this.deleting = true
                const {data} = await axios.delete(`/firma/docs/${this.IdFormatoCe}`)
                this.$store.commit('externa/atencion/SET_ATENCION_PROP', {
                    prop: 'IdFormatoCe',
                    value: null
                })
            } catch (error) {
                this.$toast('error', 'Error al anular firma')
            } finally {
                this.deleting = false
            }
        },

        onReport() {
            if(this.IdFormatoCe) {
                window.open(`/firma/docs/${this.IdFormatoCe}`, '_blank')
            }else {
                window.open(`/externa/reportes/${this.IdAtencion}/formato`, '_blank')
            }
        }
    }
}
</script>

<style>

</style>
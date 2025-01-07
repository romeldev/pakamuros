<template>

    <div class="ma-3">
        <v-btn @click="openFirmaDigital">Open</v-btn>
        <firma-digital ref="FirmaDigital" @signature:ok="handleSignatureOk" />
    </div>
</template>

<script>

export default {
    data() {
        return {

        }
    },

    methods: {
        handleSignatureOk({docs}) {
            console.log('Signature OK', docs)
        },

        openFirmaDigital() {
            const config = {
                onSignature: false, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'FORMATO_CE', IdReporte: 780077, Source: 'http://pakamuros.test/externa/reportes/780077/formato' },
                        ]
                    },
                    param: {
                        oneByOne: true, // true: Firmar un documento a la vez (cuando hay varios documentos)
                    }
                }
            }
            this.$refs.FirmaDigital.open(config)
        }
    }
}
</script>

<style>

</style>
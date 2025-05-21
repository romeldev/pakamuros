<template>
    <v-btn-toggle dense>
        <v-btn @click="generateReporte()">
            <v-icon left>mdi-file-document-outline</v-icon>
            {{ title }}
        </v-btn>
        <v-btn 
            :color="isSigned ? 'red' : 'firma'"
            @click="isSigned ? anularFirma() : firmar()"
            >
            <v-icon color="white"> {{ isSigned ? 'mdi-pencil-remove' : 'mdi-draw' }}</v-icon>
        </v-btn>
        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk"
        />
    </v-btn-toggle>
</template>

<script>

export default {

    props: {
        item: { type: Object},
        title: { type: String},
        tipoReporte: { type: String },
        url: { type: String },
        pageSize: { type: String, default : 'A4'},
        px: { type : Number, default : 20},
        py: { type : Number }
    },

    data() {
        return {
            deleting: false,
        }
    },

    computed: {

        _pageSize(){
            switch (this.pageSize) {
                case 'A4':
                    return 800
                case 'A5':
                    return 370
                default:
                    return 800;
            }
        },

        isSigned(){
            return this.item?.Firma.EstaFirmado || false
        }

        
    },

    methods: {

        handleSignatureOk({docs}) {
            const IdDoc = docs[0].IdDoc
            this.item.Firma.IdDoc = IdDoc
            this.item.Firma.EstaFirmado = true            
            this.$emit("submited", this.item)
        },

        firmar() {
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: this.tipoReporte, IdReporte: this.item.Firma.IdReporte, Source: `${originUrl}/reporte/${this.url}/${this.item.Firma.IdReporte}` },
                        ]
                    },
                    param: {
                        // oneByOne: true, // true: Firmar un documento a la vez (cuando hay varios documentos)
                        certificationSignature: true, // Unico firmante

                        // para especificar la posicion de la firma visiblePosition debe ser false
                        visiblePosition : false,
                        positionx: this.px,
                        positiony: this.py ?? this._pageSize,
                        // positiony: 780,
                        stampWordWrap: 60,
                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },
        async anularFirma(){
            const message = `Está seguro de anular Firma?`
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "",
                message: message,
                callback: () => {
                    this.anular()
                },
            });
        },

        async anular() {
            try {
                this.deleting = true
                const {data} = await axios.delete(`/firma/docs/${this.item.Firma.IdDoc}`)
                this.item.Firma.IdDoc = null
                this.item.Firma.EstaFirmado = false
                this.$emit("submited", this.item)
                this.$toast('success', "Firma anulada")
            } catch (error) {
                this.$toast('error', 'Error al anular firma')
            } finally {
                this.deleting = false
            }
        },

        generateReporte() {
            window.open(`/reporte/${this.url}/${this.item.Firma.IdReporte}`, '_blank')
        },
    }
}
</script>

<style scoped>

</style>
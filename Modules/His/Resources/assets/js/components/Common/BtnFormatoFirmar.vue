<template>
    <v-btn-toggle dense>
        <v-btn @click="generateReporte()">
            <v-icon left>mdi-file-document-outline</v-icon>
            {{ title }}
        </v-btn>
        <v-btn
            :disabled="disabled"
            :loading="loading"
            loader-color="white" 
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
        disabled: { type: Boolean, default: false},
        url: { type: String },
        pageSize: { type: String, default : 'A4'},
        px: { type : Number, default : 20},
        py: { type : Number }
    },

    data() {
        return {
            loading: false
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

        doc(){
            return this.item.Doc
        },

        isSigned(){
            return this.doc.IsSigned || false
        }

        
    },

    methods: {

        handleSignatureOk({docs}) {
            const IdDoc = docs[0].IdDoc
            this.doc.IdDoc = IdDoc
            this.doc.IsSigned = true            
            this.$emit("submited", this.item)
        },

        async firmar() {
            // await this.generarHojaHis()
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: this.doc.TipoReporte, IdReporte: this.doc.IdReporte, Source: `${originUrl}/reporte/${this.url}/${this.doc.IdReporte}` },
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
            this.$store.dispatch("DIALOG_CONFIRM", {
                title: "FIRMA",
                message: message,
                callback: () => {
                    this.anular()
                },
            });
        },

        async generarHojaHis(){
            try {
                const {data} = await axios.get(`/his/genera-hoja/${this.doc.IdReporte}`)
            } catch (error) {
                this.$toast('error', 'Error al generar hoja his')
            }
        },

        async anular() {
            try {
                this.loading = true
                const {data} = await axios.delete(`/firma/docs/${this.doc.IdDoc}`)
                this.doc.IdDoc = null
                this.doc.IsSigned = false
                this.$emit("submited", this.item)
                this.$toast('success', "Firma anulada")
            } catch (error) {
                this.$toast('error', 'Error al anular firma')
            } finally {
                this.loading = false
            }
        },

        generateReporte() {
            window.open(`/reporte/${this.url}/${this.doc.IdReporte}`, '_blank')
        },
    }
}
</script>

<style scoped>

</style>
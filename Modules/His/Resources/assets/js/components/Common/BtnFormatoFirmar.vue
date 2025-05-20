<template>
    <v-btn-toggle dense>
        <v-btn @click="generateReporte()">
            <v-icon left>mdi-file-document-outline</v-icon>
            {{ title }}
        </v-btn>
        <v-btn :color="isSigned ? 'red' : 'firma'">
            <v-icon color="white"> {{ isSigned ? 'mdi-pencil-remove' : 'mdi-draw' }}</v-icon>
        </v-btn>
    </v-btn-toggle>
    <!--div class="ml-1">
        <v-btn-toggle>
            <v-btn
                v-if="!estaFirmado && item.IdUsuario == $user().IdEmpleado"
                x-small
                @click.stop="firmar"
                :title="title"
                color="firma"
                style="min-width: 23px; padding: 0 1px;"
            >
                <v-icon small color="white">mdi-draw</v-icon>
            </v-btn>
            <v-btn
                v-if="estaFirmado && item.IdUsuario == $user().IdEmpleado"
                x-small
                @click.stop="anularFirma"
                title="Anular Firma"
                color="red"
                style="min-width: 23px; padding: 0 1px;"
            >
                <v-icon small color="white">mdi-pencil-remove</v-icon>
            </v-btn>

            
        </v-btn-toggle>
        <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk"
        />
    </div-->
</template>

<script>

export default {

    props: {
        id: { type: Number},
        item: { type: Object},
        title: { type: String},
        tipoReporte: { type: String },
        url: { type: String },
        pageSize: { type: String, default : 'A4'},
    },

    data() {
        return {
            deleting: false,
            isSigned: true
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

        estaFirmado(){
            return this.item.Firma.EstaFirmado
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
                        positionx: 20,
                        positiony: this._pageSize, //370,//800,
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
            window.open(`/reporte/${this.url}/${this.id}`, '_blank')
        },
    }
}
</script>

<style scoped>

</style>
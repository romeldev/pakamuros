<template>
    <div>
        <v-btn-toggle>
            <v-btn
                v-if="!idDoc"
                small
                @click.stop="firmar"
                :title="title"
                :disabled="item.IdUsuario != $user().IdEmpleado"
                color="orange"
                style="min-width: 32px; padding: 0 8px;"
            >
                <v-icon small color="white">mdi-draw</v-icon>
            </v-btn>
            <v-btn
                v-if="idDoc"
                small
                @click.stop="anularFirma"
                title="Anular Firma"
                :disabled="item.IdUsuario != $user().IdEmpleado"
                color="red"
                style="min-width: 32px; padding: 0 8px;"
            >
                <v-icon small color="white">mdi-pencil-remove</v-icon>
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

    props: {
        item: { type: Object},
        idDoc: { type: String},
        title: { type: String},
        tipoReporte: { type: String },
        idReporte: { type: Number },
        url: { type: String },
        pageSize: { type: String, default : 'A4'},
        disabled: { type: Boolean, default: false}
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
        },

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

        _canFirmar(){
            return !!this.idDoc
        }

        
    },

    methods: {

        handleSignatureOk({docs}) {
            const IdDoc = docs[0].IdDoc
            this.item.Firma.IdDoc = IdDoc
            this.$emit("submited", this.item)
        },

        firmar() {
            const originUrl = window.location.origin
            //console.log(`url::${originUrl}/reporte/${this.url}/${this.idReporte}`);
            
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: this.tipoReporte, IdReporte: this.item.IdReporte, Source: `${originUrl}/reporte/${this.url}/${this.item.IdReporte}` },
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
            //this.saving = true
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
                const {data} = await axios.delete(`/firma/docs/${this.idDoc}`)
                console.log('firma eliminada')
                this.item.Firma.IdDoc = null
                this.$emit("submited", this.item)
                this.$toast('success', "Firma anulada")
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
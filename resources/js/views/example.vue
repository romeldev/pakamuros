<template>

    <div class="ma-3">
        <v-btn @click="openFirmaDigital">Open</v-btn>
        <firma-digital ref="FirmaDigital" @signature:ok="handleSignatureOk" />

        <AdmisionForm ref="AdmisionForm" />
    </div>
</template>

<script>
import AdmisionForm from '../../../Modules/ConsultaExterna/Resources/assets/js/components/Admision/AdmisionForm.vue';
export default {
    components: {
        AdmisionForm,
    },

    data() {
        return {

        }
    },

    mounted() {
        this.openAdmisionCe()
    },

    methods: {

        openAdmisionCe() {
            this.$refs.AdmisionForm.open({
                action: 'create',
                items: {
                    "IdCita": null,
                    "IdProgramacion": 66630,
                    "Fecha": "2025-01-28",
                    "HoraInicio": "08:00",
                    "HoraFin": "08:15",
                    "IdMedico": 2604,
                    "IdServicio": 289,
                    "IdEspecialidad": 1
                }
            })
        },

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
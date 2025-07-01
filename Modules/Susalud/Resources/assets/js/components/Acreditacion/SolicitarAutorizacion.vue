<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <InfoPaciente />
                <InfoPaciente class="mt-3" />
                <InfoPaciente class="mt-3" />
                <InfoPaciente class="mt-3" />
                <InfoPaciente class="mt-3" />
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn class="primary" @click="solicitarAutorizacion">Autorizar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InfoPaciente from './InfoPaciente.vue'

export default {
    components: {
        InfoPaciente,
    },
    data() {
        return {
            icon: 'mdi-file-document',
            title: 'DATOS DEL ASEGURADO',
            dialog: false,
            saving: false,
        }
    },

    mounted() {
        this.open(this.demoPreviewData())
    },

    methods: {
        async open(data) {
            this.dialog = true

            console.log(data)
        },

        close() {
            this.dialog = false
        },

        async solicitarAutorizacion() {
            try {
                this.saving = true
                const {data} = await this.form.post('/susalud/siteds/solicita-autorizacion', {})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        demoPreviewData() {
            return {
                "asegurado": {
                    "caPaciente": "1",
                    "apPaternoPaciente": "CHAVEZ",
                    "noPaciente": "JOSE DAVID",
                    "coAfPaciente": "2-71949473",
                    "apMaternoPaciente": "RODRIGUEZ",
                    "coEsPaciente": "1",
                    "tiDoPaciente": "1",
                    "nuDoPaciente": "71949473",
                    "nuContratoPaciente": "2-71949473",
                    "coProducto": "01",
                    "coDescripcion": "SIS GRATUITO",
                    "nuSCTR": "",
                    "coParentesco": "1",
                    "nuPlan": "2",
                    "feNacimiento": "20010412",
                    "genero": "1",
                    "esMarital": "",
                    "tiCaContratante": "",
                    "noPaContratante": "CHAVEZ",
                    "noContratante": "JOSE DAVID",
                    "noMaContratante": "RODRIGUEZ",
                    "tiDoContratante": "1",
                    "idReContratante": "XX5",
                    "coReContratante": "71949473",
                    "_codigoAsegurado": "2-71949473",
                    "_contratante": "71949473",
                    "_producto": "SIS GRATUITO",
                    "_nacimiento": "12/04/2001",
                    "_parentesco": "TITULAR",
                    "_estado": "VIGENTE",
                    "_genero": "MASCULINO",
                    "_aseguradora": "SIS"
                },
                "codigo": {
                    "noTransaccion": "271_CON_COD",
                    "idRemitente": "10001",
                    "idReceptor": "00004210",
                    "feTransaccion": "20250701",
                    "hoTransaccion": "045322",
                    "idCorrelativo": "000000001",
                    "idTransaccion": "271",
                    "tiFinalidad": "11",
                    "caRemitente": "2",
                    "userRemitente": "",
                    "passRemitente": "",
                    "feUpFoto": "",
                    "caReceptor": "2",
                    "nuRucReceptor": "20230089630",
                    "caPaciente": "1",
                    "apPaternoPaciente": "CHAVEZ",
                    "noPaciente": "JOSE DAVID",
                    "coAfPaciente": "2-71949473",
                    "apMaternoPaciente": "RODRIGUEZ",
                    "coEsPaciente": "1",
                    "tiDoPaciente": "1",
                    "nuDoPaciente": "71949473",
                    "nuIdenPaciente": "2-71949473",
                    "nuContratoPaciente": "2-71949473",
                    "nuPoliza": "2-71949473",
                    "nuCertificado": "",
                    "coTiPoliza": "1",
                    "coProducto": "01",
                    "deProducto": "SIS GRATUITO",
                    "nuPlan": "2-71949473",
                    "tiPlanSalud": "2",
                    "coMoneda": "1",
                    "coParentesco": "1",
                    "soBeneficio": "",
                    "nuSoBeneficio": "",
                    "feNacimiento": "20010412",
                    "genero": "1",
                    "esMarital": "",
                    "feIniVigencia": "20170315",
                    "feFinVigencia": "",
                    "tiCaContratante": "1",
                    "noPaContratante": "CHAVEZ",
                    "noContratante": "JOSE DAVID",
                    "noMaContratante": "RODRIGUEZ",
                    "tiDoContratante": "1",
                    "idReContratante": "XX5",
                    "coReContratante": "71949473",
                    "caTitular": "1",
                    "noPaTitular": "CHAVEZ",
                    "noTitular": "JOSE DAVID",
                    "coAfTitular": "2-71949473",
                    "noMaTitular": "RODRIGUEZ",
                    "tiDoTitular": "1",
                    "nuDoTitular": "71949473",
                    "feInsTitular": "20170315",
                    "nuControl": null,
                    "nuControlST": null,
                    "inConCod271Detalles": [
                        {
                            "infBeneficio": "1",
                            "nuCobertura": "8",
                            "beMaxInicial": "999999",
                            "moCobertura": "100.00",
                            "coInRestriccion": "0",
                            "canServicio": "",
                            "idProducto": "",
                            "coTiCobertura": "8",
                            "coSubTiCobertura": "P01",
                            "msgObs": "",
                            "msgConEspeciales": "",
                            "coTiMoneda": "1",
                            "coPagoFijo": "0.0",
                            "coCalServicio": "01",
                            "canCalServicio": "0",
                            "coPagoVariable": "100.00",
                            "flagCaGarantia": "0",
                            "deflagCaGarantia": "SIS GRATUITO: PEAS + PLANES COMPLEMENTARIO",
                            "feFinCarencia": "",
                            "feFinEspera": ""
                        }
                    ],
                    "detalles": [
                        {
                            "infBeneficio": "1",
                            "nuCobertura": "8",
                            "beMaxInicial": "999999",
                            "moCobertura": "100.00",
                            "coInRestriccion": "0",
                            "canServicio": "",
                            "idProducto": "",
                            "coTiCobertura": "8",
                            "coSubTiCobertura": "P01",
                            "msgObs": "",
                            "msgConEspeciales": "",
                            "coTiMoneda": "1",
                            "coPagoFijo": "0.0",
                            "coCalServicio": "01",
                            "canCalServicio": "0",
                            "coPagoVariable": "100.00",
                            "flagCaGarantia": "0",
                            "deflagCaGarantia": "SIS GRATUITO: PEAS + PLANES COMPLEMENTARIO",
                            "feFinCarencia": "",
                            "feFinEspera": ""
                        }
                    ]
                }
            };
        },
    },
}
</script>
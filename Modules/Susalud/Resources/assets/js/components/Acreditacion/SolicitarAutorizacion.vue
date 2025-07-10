<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon color="susalud" left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>

                <v-btn @click="onConsultaCodigoAsegurado" small>consulta codigo</v-btn>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12">
                        <InfoGeneral :codigo="codigo || {}" :nuAutorizacion="nuAutorizacion" />
                    </v-col>
                    <v-col cols="12">
                        <InfoPaciente :codigo="codigo || {}"/>
                    </v-col>
                    <v-col cols="12">
                        <InfoRegAfi :codigo="codigo || {}" ref="InfoRegAfi"  :regafi.sync="regafi" />
                    </v-col>
                    <v-col cols="12">
                        <InfoTitular :codigo="codigo || {}"/>
                    </v-col>
                    <v-col cols="12">
                        <InfoBeneficios :items="codigo?.detalles || []"/>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn @click="goReport" v-if="idAcreditacion">
                    <v-icon color="red" dark>mdi-file-pdf-box</v-icon>
                    Reporte
                </v-btn>
                
                <v-spacer></v-spacer>
                <v-btn class="susalud"
                    :loading="saving"
                    @click="solicitarAutorizacion"
                    :disabled="!enableAutorizar"
                >
                    <v-icon color="green" dark>mdi-check-bold</v-icon>
                    Autorizar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InfoBeneficios from './InfoBeneficios.vue'
import InfoGeneral from './InfoGeneral.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoRegAfi from './InfoRegAfi.vue'
import InfoTitular from './InfoTitular.vue'

export default {
    components: {
        InfoGeneral,
        InfoPaciente,
        InfoRegAfi,
        InfoTitular,
        InfoBeneficios,
    },
    data() {
        return {
            icon: 'mdi-card-account-details',
            title: 'DATOS DEL ASEGURADO',
            dialog: false,
            saving: false,
            loading: false,
            solicitud: null,

            codigo: {},
            regafi: {},
            nuAutorizacion: null,
            idAcreditacion: null,
        }
    },

    mounted() {
        // this.open(null, null)
    },

    computed: {
        enableAutorizar() {
            return !!this.codigo.coAfPaciente && !!this.regafi.coPaciente
        }
    },

    methods: {
        async open(idReceptor, asegurado) {
            this.dialog = true
            const reqConsultaCodigo = this.buildRequestConsultaAseguradoCodigo(idReceptor, asegurado)
            this.onConsultaCodigoAsegurado(reqConsultaCodigo)
            // this.onConsultaCodigoAsegurado(this.demoRequestConsultaAseguradoCodigo())
        },

        close() {
            this.dialog = false
            this.codigo = {}
            this.regafi = {}
            this.nuAutorizacion = null
            this.idAcreditacion = null
        },

        async onConsultaCodigoAsegurado(data) {
            this.loading = true

            // consult codigo de asegurado a la iafa
            const resCodigo = await this.consultaAseguradoCodigo(data)

            // consultar paciente al regafi
            this.$refs.InfoRegAfi.consultaPacienteRegafi({
                nuDocumento: resCodigo.nuDoPaciente,
                tiDocumento: resCodigo.tiDoPaciente,
            });

            this.loading = false
            this.codigo = resCodigo
        },

        async consultaAseguradoCodigo(body) {
            let response = null
            try {
                const {data} = await axios.post('/susalud/siteds/consulta-asegurado-codigo', body)
                response = data.data
            } catch (error) {
                console.log('error', error.message)
            }
            return response;
        },

        async solicitarAutorizacion() {
            let solicitud = this.buildSolicitud(this.codigo, this.regafi)
            try {
                this.saving = true
                const {data} = await axios.post('/susalud/siteds/solicita-autorizacion', solicitud)
                this.nuAutorizacion = data.data.nuAutorizacion
                this.idAcreditacion = data.data.idAcreditacion

                console.warn('idAcreditacion:', this.idAcreditacion)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        goReport() {
            window.open(`/susalud/acreditaciones/${this.idAcreditacion}/reporte`, '_blank')
        },
        
        buildSolicitud(codigo, regafi) {

            const detalle = codigo.detalles[0] || {}

            const solicitud = {
                // Afiliacion
                'idReceptor': codigo.idRemitente,
                'apPaternoPaciente': codigo.apPaternoPaciente,
                'noPaciente': codigo.noPaciente,
                'coAfPaciente': codigo.coAfPaciente,
                'apMaternoPaciente': codigo.apMaternoPaciente,
                'coEsPaciente': codigo.coEsPaciente,
                'tiDoPaciente': codigo.tiDoPaciente,
                'nuDoPaciente': codigo.nuDoPaciente,
                'nuIdenEmpleador': codigo.nuIdenEmpleador,
                'nuContratoPaciente': codigo.nuContratoPaciente,
                'nuPoliza': codigo.nuPoliza,
                'nuCertificado': codigo.nuCertificado,
                'coTiPolizaAfiliacion': codigo.coTiPoliza,
                'coProducto': codigo.coProducto,
                'deProducto': codigo.deProducto,
                'nuPlan': codigo.nuPlan,
                'tiPlanSalud': codigo.tiPlanSalud,
                'coMoneda': codigo.coMoneda,
                'coParentesco': codigo.coParentesco,
                'soBeneficio': codigo.soBeneficio,
                'nuSoBeneficio': codigo.nuSoBeneficio,
                'coEspecialidad': codigo.coEspecialidad,
                'feNacimiento': codigo.feNacimiento,
                'genero': codigo.genero,
                'esMarital': codigo.esMarital,
                'feIniVigencia': codigo.feIniVigencia,
                'feFinVigencia': codigo.feFinVigencia,

                // Accidente
                'esCobertura': codigo.coEsPaciente,
                'nuDecAccidente': '',
                'idInfAccidente': '',
                'deTiAccidente': '',
                'feAfiliacion': '',
                'feOcuAccidente': '',

                // derivación de farmacia
                'nuAtencion': '',
                'idDerFarmacia': '',
                'tiProducto': '',
                'deProductoDeFarmacia': '',
                'feAtencion': '',

                // Cobertura
                'nuCobertura': detalle.nuCobertura,
                'obsCobertura': '',
                'msgObs': '',
                'msgConEspeciales': '',
                
                // Contratante
                'caContratante': codigo.tiCaContratante,
                'noPaContratante': codigo.noPaContratante,
                'noContratante': codigo.noContratante,
                'noMaContratante': codigo.noMaContratante,
                'tiDoContratante': codigo.tiDoContratante,
                'idReContratante': codigo.idReContratante,
                'coReContratante': codigo.coReContratante,

                // Titular
                'caTitular': codigo.caTitular,
                'noPaTitular': codigo.noPaTitular,
                'noTitular': codigo.noTitular,
                'coAfTitular': codigo.coAfTitular,
                'noMaTitular': codigo.noMaTitular,
                'tiDoTitular': codigo.tiDoTitular,
                'idReTitular': codigo.idReTitular || '', // no found
                'nuDoTitular': codigo.nuDoTitular,
                'feIncTitular': codigo.feInsTitular,
            
                // Coberturas/PreExistencias
                'nuCobPreExistencia': detalle.nuCobertura,
                'beMaxInicial': detalle.beMaxInicial,
                'canServicio': detalle.canServicio,
                'idDeProducto': detalle.idProducto,
                'coTiCobertura': detalle.coTiCobertura,
                'coSubTiCobertura': detalle.coSubTiCobertura,
                'msgObsPre': detalle.msgObs,
                'msgConEspecialesPre': detalle.msgConEspeciales,
                'coTiMoneda': detalle.coTiMoneda,
                'coPagoFijo': detalle.coPagoFijo,
                'coCalServicio': detalle.coCalServicio,
                'canCalServicio': detalle.canCalServicio,
                'coPagoVariable': detalle.coPagoVariable,
                'flagCG': detalle.flagCaGarantia,
                'deflagCG': detalle.deflagCaGarantia,
                'feFinCarencia': detalle.feFinCarencia,
                'feFinEspera': detalle.feFinEspera,
                
                // Regafi
                'caRegafi': regafi.caPaciente || '',
                'noPaRegafi': regafi.apPaternoPaciente || '',
                'noRegafi': regafi.noPaciente || '',
                'coAfRegafi': regafi.coPaciente || '',
                'noMaRegafi': regafi.apMaternoPaciente || '',
                'tiDoRegafi': regafi.tiDocumentoPaciente || '',
                'idReRegafi': regafi.idReContratante || 'XX5',
                'nuDoRegafi': regafi.nuDocumentoPaciente || '',
                'feNaRegafi': regafi.feNacePaciente || '',
                'geRegafi': regafi.gePaciente || '',
                'coPaisRegafi': regafi.coPaisPaciente || '',
            }

            solicitud.meta = {
                codigo,
                regafi
            }

            return solicitud;
        },

        buildRequestConsultaAseguradoCodigo(idReceptor, asegurado)
        {
            const data = {
                "idReceptor": idReceptor,
                "apPaternoPaciente": asegurado.apPaternoPaciente,
                "noPaciente": asegurado.noPaciente,
                "coAfPaciente": asegurado.coAfPaciente,
                "apMaternoPaciente": asegurado.apMaternoPaciente,
                "tiDocumento": asegurado.tiDoPaciente,
                "nuDocumento": asegurado.nuDoPaciente,
                "coProducto": asegurado.coProducto,
                "deProducto": asegurado.coDescripcion,
                "coInProducto": "",
                "nuCobertura": "",
                "deCobertura": "",
                "caServicio": "",
                "coCalservicio": "",
                "beMaxInicial": "",
                "coTiCobertura": "",
                "coSuTiCobertura": "",
                "coAplicativoTx": "",
                "coEspecialidad": "",
                "coParentesco": asegurado.coParentesco,
                "nuPlan": asegurado.nuPlan,
                "nuAutOrigen": "",
                "tiAccidente": "",
                "feAccidente": "",
                "tiCaContratante": asegurado.tiCaContratante || '',
                "noPaContratante": asegurado.noPaContratante,
                "noContratante":asegurado.noContratante,
                "noMaContratante": asegurado.noMaContratante,
                "tiDoContratante": asegurado.tiDoContratante,
                "idReContratante": asegurado.idReContratante,
                "coReContratante": asegurado.coReContratante
            }

            return data;
        },

        demoRequestConsultaAseguradoCodigo()
        {
            return {
                "idReceptor": "10001",
                "apPaternoPaciente": "CHAVEZ",
                "noPaciente": "JOSE DAVID",
                "coAfPaciente": "2-71949473",
                "apMaternoPaciente": "RODRIGUEZ",
                "tiDocumento": "1",
                "nuDocumento": "71949473",
                "coProducto": "01",
                "deProducto": "SIS GRATUITO",
                "coInProducto": "",
                "nuCobertura": "",
                "deCobertura": "",
                "caServicio": "",
                "coCalservicio": "",
                "beMaxInicial": "",
                "coTiCobertura": "",
                "coSuTiCobertura": "",
                "coAplicativoTx": "",
                "coEspecialidad": "",
                "coParentesco": "1",
                "nuPlan": "2",
                "nuAutOrigen": "",
                "tiAccidente": "",
                "feAccidente": "",
                "tiCaContratante": "",
                "noPaContratante": "CHAVEZ",
                "noContratante": "JOSE DAVID",
                "noMaContratante": "RODRIGUEZ",
                "tiDoContratante": "1",
                "idReContratante": "XX5",
                "coReContratante": "71949473"
            }
        },
    },
}
</script>
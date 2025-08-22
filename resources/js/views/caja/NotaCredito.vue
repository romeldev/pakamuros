<template>
    <v-card class="elevation-0">
        <v-card-text>
            <v-row dense>
                <v-col cols="12" v-if="mostrarFragmentoPagina === 0">
                    <div class="alert alert-info">
                        Tiene que tener una caja aperturada para poder registrar una nota de crédito. <br>
                        Por favor, aperture una caja con su usuario en el sistema SIHCE y vuelva a cargar esta opción.
                    </div>
                </v-col>
                <v-col cols="12" v-if="mostrarFragmentoPagina > 0">
                    <div class="alert alert-info">
                        La caja aperturada en la cual se guardará la nota de crédito es: {{ gestionCaja.Descripcion }} <br>
                        El número de gestión de caja es: {{ gestionCaja.IdGestionCaja }}
                    </div>
                </v-col>
            </v-row>
            <v-row class="pt-0 mt-0">
                <v-col cols="12" v-if="mostrarFragmentoPagina > 0">
                    <v-card>
                        <v-card-title>
                            <v-icon left>mdi-file</v-icon><b>EMITIR NOTA DE CRÉDITO</b>
                        </v-card-title>
                        <v-divider class="ma-0 mb-2"></v-divider>
                        <v-card-text class="pt-3">
                            <v-row>
                                <v-col cols="12" sm="5" md="4" lg="3">
                                    <v-text-field type="text" outlined dense clearable v-model="serie" label="Ingrese serie" :error-messages="errors.get('IdComprobantePago')"/>
                                </v-col>
                                <v-col cols="10" sm="5" md="4" lg="3">
                                    <v-text-field type="number" outlined dense clearable v-model="correlativo" label="Ingrese correlativo" />
                                </v-col>
                                <v-col cols="auto">
                                    <v-btn :loading="loadingBuscarComprobante === 1" title="Ver detalle" color="primary" fab small dark
                                        @click="buscarComprobante()">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>
                                </v-col>
                                <template v-if="mostrarFragmentoPagina === 2">
                                <v-col cols="12">
                                    <table class="table table-bordered table-hover">
                                        <tr class="bg bg-info">
                                            <th class="text-center" width="50%">Concepto</th>
                                            <th class="text-center" width="50%">Descripción</th>
                                        </tr>
                                        <tr>
                                            <td>Serie</td>
                                            <td>{{ comprobante.NroSerie }}</td>
                                        </tr>
                                        <tr>
                                            <td>Correlativo</td>
                                            <td>{{ comprobante.NroDocumento }}</td>
                                        </tr>
                                        <tr>
                                            <td>Razón Social / Paciente</td>
                                            <td>{{ comprobante.RazonSocial }}</td>
                                        </tr>
                                        <tr>
                                            <td>Imprimir formato 50mm</td>
                                            <td>
                                                <template v-if="comprobante.UrlEmisionFactControl">
                                                    <a :href="`${comprobante.UrlEmisionFactControl}/ticket_50`" target="_blank">Click aquí</a>
                                                </template>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Imprimir formato 80MM</td>
                                            <td>
                                                <template v-if="comprobante.UrlEmisionFactControl">
                                                    <a :href="`${comprobante.UrlEmisionFactControl}/ticket`" target="_blank">Click aquí</a>
                                                </template>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Imprimir formato A4</td>
                                            <td>
                                                <template v-if="comprobante.UrlEmisionFactControl">
                                                    <a :href="`${comprobante.UrlEmisionFactControl}/a4`" target="_blank">Click aquí</a>
                                                </template>
                                            </td>
                                        </tr>
                                    </table>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-select label="Tipo de nota de crédito" v-model="opcionTipoNota" :items="opcionesTipoNota" 
                                        item-value="id" item-text="nombre" outlined dense hide-details clearable></v-select>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-text-field type="text" v-model="motivoNota" outlined dense hide-details clearable 
                                        label="Motivo de nota de crédito" />
                                </v-col>
                                <v-col cols="12" class="d-flex align-center justify-center">
                                    <v-btn :loading="loadingRegistrarNota" title="Registrar nota de crédito" color="primary" dark
                                        @click="registrarNotaCredito()">Registrar
                                    </v-btn>
                                </v-col>
                                <v-col cols="12" v-if="mostrarFragmentoPagina === 3">
                                    <h5>Datos de nota de crédito generada</h5><hr>
                                    <table class="table table-bordered table-hover">
                                        <tr class="bg bg-success">
                                            <th>Concepto</th>
                                            <th>Descripción</th>
                                        </tr>
                                        <tr>
                                            <td>Comprobante</td>
                                            <td>{{ comprobante.NotaCreditoNumero }}</td>
                                        </tr>
                                        <tr>
                                            <td>Archivo generado para SUNAT</td>
                                            <td>{{ comprobante.NotaCreditoFilename }}</td>
                                        </tr>
                                        <tr>
                                            <td>Imprimir formato 50mm</td>
                                            <td><a :href="comprobante.NotaCreditoUrl + '/ticket_50'" target="_blank">Click aquí</a></td>
                                        </tr>
                                    </table>
                                </v-col>
                                </template>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
export default {
    components: {},
    data: () => ({
        opcionesTipoNota: [],
        opcionTipoNota: null,
        motivoNota: '',

        loadingBuscarComprobante: false,
        loadingRegistrarNota: false,
        mostrarFragmentoPagina: 0,
        serie: null,
        correlativo: null,
        errors: new Errors(),
        gestionCaja: {
            IdGestionCaja: '',
            IdCaja: '',
            IdCajero: '',
            EstadoLote: '',
            Descripcion: '',
        },
        comprobante: {
            NroSerie: '',
            NroDocumento: '',
            RazonSocial: '',
            Total: '',
            UrlEmisionFactControl: '',
            NotaCreditoNumero: null,
            NotaCreditoFilename: null,
            NotaCreditoUrl: null,
        },
    }),
    created() {
        this.cargarCampos();
        this.verificarCaja();
    },
    methods: {

        cargarCampos() {
            this.opcionesTipoNota = [
                { id: "06", nombre: "Devolución total" },
                { id: "01", nombre: "Anulación de la operación" },
            ];
        },

        verificarCaja() {
            let url = "/api/caja/caja-aperturada";
            axios.post(url, {
                IdEmpleado: this.$store.getters.GET_USER_ID,
            })
                .then(({ data }) => {
                    if (data.status === 200) {
                        this.gestionCaja = data.resultado;
                        this.mostrarFragmentoPagina = 1;
                    } else {
                        this.toastError(data.message);
                    }
                })
        },

        buscarComprobante() {
            if (!this.serie) {
                this.toastError("No ha indicado número de serie.");
                return;
            }
            if (!this.correlativo) {
                this.toastError("No ha indicado número de correlativo.");
                return;
            }

            this.motivoNota = '';

            this.loadingBuscarComprobante = true;
            // Buscar comprobante
            let url = "/api/caja/buscar-comprobante";
            axios.post(url, {
                serie: this.serie,
                correlativo: this.correlativo,
                IdEmpleado: this.$store.getters.GET_USER_ID,
            })
                .then(({ data }) => {
                    if (data.status === 200) {
                        this.comprobante = data.resultado;
                        this.mostrarFragmentoPagina = 2;
                        this.toastSuccess("Comprobante identificado satisfactoriamente");
                    } else {
                        if (data.data && data.data.respuesta) {
                            this.comprobante = data.data.respuesta;
                            this.mostrarFragmentoPagina = 3;
                        }
                        this.toastError(data.message);
                    }
                })
                .finally(() => {
                    this.loadingBuscarComprobante = false;
                });

        },

        registrarNotaCredito() {
            if (this.opcionTipoNota == null) {
                this.toastError("Debe seleccionar un tipo de nota de crédito.");
                return;
            }

            if (this.motivoNota.length <= 0) {
                this.toastError("Debe indicar un motivo para la emisión de la nota de crédito.");
                return;
            }


            let confirmar = confirm("¿Está seguro de continuar? Esta operación no puede ser revertida.");
            if (confirmar) {
                this.loadingRegistrarNota = true;
                let url = "/caja/document/registrar-notacredito";
                axios.post(url, {
                    IdEmpleado: this.$store.getters.GET_USER_ID,
                    IdComprobantePago: this.comprobante.IdComprobantePago,
                    IdGestionCaja: this.gestionCaja.IdGestionCaja,
                    IdTipoNota: this.opcionTipoNota,
                    motivoNota: this.motivoNota
                })
                    .then(({ data }) => {
                        if (data.status === 200) {
                            this.comprobante = data.resultado;
                            this.mostrarFragmentoPagina = 3;
                            this.toastSuccess(data.message);
                        } else {
                            this.toastError(data.message);
                        }
                    })
                    .catch((error) => {
                        this.$toast2('error', error);
                        if (error.response && error.response.status === 422) {
                            this.errors.set(this.extractErrors(error.response));
                        }
                    })
                    .finally(() => {
                        this.loadingBuscarComprobante = false;
                        this.loadingRegistrarNota = false;
                    });
            }
            else {
                this.loadingRegistrarNota = false;
            }

        },

        // ************************
        // MENSAJES
        // ************************
        toastError(message) {
            Toast.fire({
                icon: "error",
                title: message,
            });
        },
        toastSuccess(message) {
            Toast.fire({
                icon: "success",
                title: message,
            });
        }
    }
}
</script>

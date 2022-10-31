<template>
    <div class="container-fluid mt-4">

        <div class="row" v-if="mostrarFragmentoPagina === 0">
            <div class="col-12">
                <div class="alert alert-info">
                    Tiene que tener una caja aperturada para poder registrar una nota de crédito. <br>
                    Por favor, aperture una caja con su usuario en el sistema SISGALENPLUS y vuelva a cargar esta opción.
                </div>
            </div>
        </div>

        <div class="row" v-if="mostrarFragmentoPagina > 0">
            <div class="col-12">
                <div class="alert alert-info">
                    La caja aperturada en la cual se guardará la nota de crédito es: {{ gestionCaja.Descripcion }} <br>
                    El número de gestión de caja es: {{ gestionCaja.IdGestionCaja }}
                </div>
            </div>
        </div>

        <div class="row" v-if="mostrarFragmentoPagina > 0">
            <div class="col-12">
                <h5>EMITIR NOTA DE CRÉDITO</h5>
                <hr>
            </div>
        </div>

        <div class="row mt-0 pt-0" v-if="mostrarFragmentoPagina > 0">
            <div class="col-5">
                <v-text-field
                    type="text"
                    v-model="serie"
                    label="Ingrese serie:"
                />
            </div>
            <div class="col-5">
                <v-text-field
                    type="number"
                    v-model="correlativo"
                    label="Ingrese correlativo:"
                />
            </div>
            <div class="col-2">
                <v-btn
                    :loading="loadingBuscarComprobante === 1"
                    title="Ver detalle"
                    color="primary" block dark @click="buscarComprobante()">
                    <v-icon>mdi-layers-search-outline</v-icon>
                </v-btn>
            </div>
        </div>

        <div class="row mt-0 pt-0" v-if="mostrarFragmentoPagina === 2">
            <table class="table table-bordered table-hover">
                <tr class="bg bg-info">
                    <th>Concepto</th>
                    <th>Descripción</th>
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
                        <template v-if="comprobante.urlEmisionFactControl">
                          <a :href="`${comprobante.urlEmisionFactControl}/ticket_50`" target="_blank">Click aquí</a>
                        </template>
                    </td>
                </tr>
                <tr>
                    <td>Imprimir formato 80MM</td>
                    <td>
                        <template v-if="comprobante.urlEmisionFactControl">
                          <a :href="`${comprobante.urlEmisionFactControl}/ticket`" target="_blank">Click aquí</a>
                        </template>
                    </td>
                </tr>
                <tr>
                    <td>Imprimir formato A4</td>
                    <td>
                        <template v-if="comprobante.urlEmisionFactControl">
                          <a :href="`${comprobante.urlEmisionFactControl}/a4`" target="_blank">Click aquí</a>
                        </template>
                    </td>
                </tr>
            </table>
        </div>

        <div class="row mt-0 pt-0" v-if="mostrarFragmentoPagina === 2">
            <div class="col-6">
                <v-select
                    label="Tipo de nota de crédito"
                    v-model="opcionTipoNota"
                    :items="opcionesTipoNota"
                    item-value="id"
                    item-text="nombre"
                ></v-select>
            </div>
            <div class="col-6">
                <v-text-field
                    type="text"
                    v-model="motivoNota"
                    label="Indique motivo de nota de crédito:"
                />
            </div>
        </div>

        <div class="row mt-0 pt-0" v-if="mostrarFragmentoPagina === 2">
            <div class="col-4 offset-8">
                <v-btn
                    :loading="loadingRegistrarNota"
                    title="Registrar nota de crédito"
                    color="primary" block dark @click="registrarNotaCredito()">
                    Registrar nota de crédito
                </v-btn>
            </div>
        </div>

        <div class="row mt-0 pt-0" v-if="mostrarFragmentoPagina === 3">
            <div class="col-12">
                <h5>Datos de nota de crédito generada</h5>
                <hr>
                <table class="table table-bordered table-hover">
                    <tr class="bg bg-success">
                        <th>Concepto</th>
                        <th>Descripción</th>
                    </tr>
                    <tr>
                        <td>Comprobante</td>
                        <td>{{ notaCredito.data.number }}</td>
                    </tr>
                    <tr>
                        <td>Archivo generado para SUNAT</td>
                        <td>{{ notaCredito.data.filename }}</td>
                    </tr>
                    <tr>
                        <td>Imprimir formato 50mm</td>
                        <td><a :href="notaCredito.url+'print/document/'+notaCredito.data.external_id+'/ticket_50'" target="_blank">Click aquí</a></td>
                    </tr>
                </table>
            </div>
        </div>


    </div>
</template>

<script>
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
        errors: [],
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
            urlEmisionFactControl: '',
        },
        notaCredito: {
            data: {
                number: '',
                filename: '',
                external_id: '',
                hash: '',
            },
            url: ''
        }
    }),
    created() {
        this.cargarCampos();
        this.verificarCaja();
    },
    methods: {

        cargarCampos() {
            this.opcionesTipoNota = [
                {id: "06", nombre: "Devolución total"},
                {id: "01", nombre: "Anulación de la operación"},
            ];
        },

        verificarCaja() {
            let url = "/api/caja/caja-aperturada";
            axios.post(url, {
                IdEmpleado: this.$store.getters.GET_USER_ID,
            })
                .then(({data}) => {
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
                .then(({data}) => {
                    if (data.status === 200) {
                        this.comprobante = data.resultado;
                        this.mostrarFragmentoPagina = 2;
                        this.toastSuccess("Comprobante identificado satisfactoriamente");
                    } else {
                        if (data.data && data.data.respuesta) {
                            this.notaCredito = data.data.respuesta;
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
            if(this.opcionTipoNota == null)
            {
                this.toastError("Debe seleccionar un tipo de nota de crédito.");
                return;
            }

            if(this.motivoNota.length <= 0)
            {
                this.toastError("Debe indicar un motivo para la emisión de la nota de crédito.");
                return;
            }


            let confirmar = confirm("¿Está seguro de continuar? Esta operación no puede ser revertida.");
            if(confirmar)
            {
                this.loadingRegistrarNota = true;
                let url = "/api/caja/registrar-notacredito";
                axios.post(url, {
                    IdEmpleado: this.$store.getters.GET_USER_ID,
                    IdComprobantePago: this.comprobante.IdComprobantePago,
                    IdGestionCaja: this.gestionCaja.IdGestionCaja,
                    IdTipoNota: this.opcionTipoNota,
                    motivoNota: this.motivoNota
                })
                    .then(({data}) => {
                        if (data.status === 200) {
                            this.notaCredito = data.resultado;
                            this.mostrarFragmentoPagina = 3;
                            this.toastSuccess(data.message);
                        } else {
                            this.toastError(data.message);
                        }
                    })
                    .finally(() => {
                        this.loadingBuscarComprobante = false;
                        this.loadingRegistrarNota = false;
                    });
            }
            else
            {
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

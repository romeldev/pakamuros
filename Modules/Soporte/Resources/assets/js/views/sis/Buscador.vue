<template>
    <v-container fluid>
        <v-row class="align-items-end">
            <v-col cols="12" sm="12" md="12">
                <v-radio-group
                    v-model="rbSeleccion"
                    row
                >
                    <v-col cols="12" sm="6" md="6">
                        <v-radio
                            label="Buscar por DNI / Carnet de extranjería"
                            value="radio-nrodocumento"
                        ></v-radio>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                        <v-radio
                            label="Buscar por afiliación"
                            value="radio-afiliacion"
                        ></v-radio>
                    </v-col>
                </v-radio-group>
            </v-col>

            <v-col cols="12" sm="6" md="6">
                <v-form :disabled="disableFormNroDocumento" @submit.prevent="buscarPorNroDocumento"
                        id="form-buscarPorNroDocumento">
                    <v-alert prominent text type="info" class="mb-11">
                        Si la búsqueda retorna resultados, el sistema automáticamente buscará la
                        afiliación para cargar los datos al sistema SISGalenPlus.
                    </v-alert>

                    <v-select
                        v-model="tipoDocumentoSelected"
                        item-text="value"
                        item-value="id" clearable
                        :items="tiposDocumento"
                        label="Tipo de documento"
                        outlined dense
                    ></v-select>

                    <v-text-field
                        type="number" clearable
                        v-model="nroDocumento"
                        label="Número de documento"
                        outlined dense
                    ></v-text-field>
                    <v-btn class="text-center" block type="submit" form="form-buscarPorNroDocumento" color="primary" :loading = "loadingButtons.formNroDocumento">
                        N° Documento<v-icon class="ml-1">mdi-magnify</v-icon>
                    </v-btn>
                </v-form>
            </v-col>

            <v-col cols="12" sm="6" md="6">
                <v-form :disabled="!disableFormNroDocumento" id="form-buscarPorNroContrato" @submit.prevent="buscarPorNroContrato">
                    <v-select
                        v-model="codigoTablaSelected"
                        item-text="value"
                        item-value="id" clearable
                        :items="codigoTablas"
                        label="Aseguramiento"
                        outlined dense
                    ></v-select>

                    <v-text-field
                        v-model="disa" clearable
                        label="Código DISA"
                        outlined dense
                    ></v-text-field>

                    <v-text-field
                        v-model="tipoFormato" clearable
                        label="Tipo de formato"
                        outlined dense
                    ></v-text-field>

                    <v-text-field
                        type="number" clearable
                        v-model="nroContrato"
                        label="Número de contrato"
                        outlined dense
                    ></v-text-field>

                    <v-text-field
                        type="number" clearable
                        v-model="correlativo"
                        label="Correlativo"
                        outlined dense
                    ></v-text-field>

                    <v-btn class="text-center" block type="submit" form="form-buscarPorNroContrato" color="primary" :loading = "loadingButtons.formNroContrato">
                        N° Afiliación<v-icon class="ml-1">mdi-magnify</v-icon>
                    </v-btn>

                </v-form>
            </v-col>

            <v-col cols="12">
                <v-btn block color="error" @click="limpiarTodo()">
                    <v-icon>mdi-broom</v-icon> Limpiar todo
                </v-btn>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="12" sm="6" md="6">
                <h5>Resultados (N° Doc)</h5>
                <!-- <hr> -->
                <v-simple-table dense>
                    <template v-slot:default>
                        <thead>
                        <tr>
                            <th class="text-center">
                                CAMPO
                            </th>
                            <th class="text-center">
                                VALOR
                            </th>
                        </tr>
                        </thead>
                        <tbody v-if="resultadoAseguradoNroDoc.apePat === null">
                        <tr>
                            <td class="text-center" colspan="2">Sin resultados.</td>
                        </tr>
                        </tbody>

                        <tbody v-else>
                        <tr>
                            <td>Apellido paterno</td>
                            <td>{{ resultadoAseguradoNroDoc.apePat }}</td>
                        </tr>

                        <tr>
                            <td>Apellido materno</td>
                            <td>{{ resultadoAseguradoNroDoc.apeMat }}</td>
                        </tr>

                        <tr>
                            <td>Nombres</td>
                            <td>{{ resultadoAseguradoNroDoc.nombres }}</td>
                        </tr>

                        <tr>
                            <td>Código tabla</td>
                            <td>{{ resultadoAseguradoNroDoc.codTabla }}</td>
                        </tr>

                        <tr>
                            <td>Tipo de formato</td>
                            <td>{{ resultadoAseguradoNroDoc.tFormato }}</td>
                        </tr>

                        <tr>
                            <td>N° Afiliación</td>
                            <td>{{ resultadoAseguradoNroDoc.nContrato }}</td>
                        </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
            <v-col cols="12" sm="6" md="6">
                <h5>Resultados (N° Afiliación)</h5>
                <!-- <hr> -->
                <v-simple-table dense>
                    <template v-slot:default>
                        <thead>
                        <tr>
                            <th class="text-center">
                                CAMPO
                            </th>
                            <th class="text-center">
                                VALOR
                            </th>
                        </tr>
                        </thead>
                        <tbody v-if="resultadoAseguradoFiliacion.Paterno === null">
                        <tr>
                            <td class="text-center" colspan="2">Sin resultados.</td>
                        </tr>
                        </tbody>

                        <tbody v-else>
                        <tr>
                            <td>IDSIASIS</td>
                            <td>{{ resultadoAseguradoFiliacion.idSiasis }}</td>
                        </tr>

                        <tr>
                            <td>Tabla</td>
                            <td>{{ resultadoAseguradoFiliacion.Codigo }}</td>
                        </tr>

                        <tr>
                            <td>Afiliación DISA</td>
                            <td>{{ resultadoAseguradoFiliacion.AfiliacionDisa }}</td>
                        </tr>

                        <tr>
                            <td>Tipo formato</td>
                            <td>{{ resultadoAseguradoFiliacion.AfiliacionTipoFormato }}</td>
                        </tr>

                        <tr>
                            <td>Tipo de formato</td>
                            <td>{{ resultadoAseguradoFiliacion.AfiliacionNroFormato }}</td>
                        </tr>

                        <tr>
                            <td>N° Afiliación</td>
                            <td>{{ resultadoAseguradoFiliacion.DocumentoTipo }}</td>
                        </tr>

                        <tr>
                            <td>C. Establecimiento Adscrip.</td>
                            <td>{{ resultadoAseguradoFiliacion.CodigoEstablAdscripcion }}</td>
                        </tr>

                        <tr>
                            <td>Afiliación fecha</td>
                            <td>{{ resultadoAseguradoFiliacion.AfiliacionFecha }}</td>
                        </tr>

                        <tr>
                            <td>A. Paterno</td>
                            <td>{{ resultadoAseguradoFiliacion.Paterno }}</td>
                        </tr>

                        <tr>
                            <td>A. Materno</td>
                            <td>{{ resultadoAseguradoFiliacion.Materno }}</td>
                        </tr>

                        <tr>
                            <td>Primer nombre</td>
                            <td>{{ resultadoAseguradoFiliacion.Pnombre }}</td>
                        </tr>

                        <tr>
                            <td>Otros nombres</td>
                            <td>{{ resultadoAseguradoFiliacion.Onombres }}</td>
                        </tr>

                        <tr>
                            <td>Género</td>
                            <td>{{ resultadoAseguradoFiliacion.Genero }}</td>
                        </tr>

                        <tr>
                            <td>F. Nacimiento</td>
                            <td>{{ resultadoAseguradoFiliacion.Fnacimiento }}</td>
                        </tr>

                        <tr>
                            <td>Ubigeo domicilio</td>
                            <td>{{ resultadoAseguradoFiliacion.IdDistritoDomicilio }}</td>
                        </tr>

                        <tr>
                            <td>Fecha de baja</td>
                            <td>{{ resultadoAseguradoFiliacion.Fbaja }}</td>
                        </tr>

                        <tr>
                            <td>N° Documento</td>
                            <td>{{ resultadoAseguradoFiliacion.DocumentoNumero }}</td>
                        </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
        </v-row>

    </v-container>
</template>

<script>
export default {
    data: () => ({
        loading: true,
        loadingButtons: {
            formNroDocumento: false,
            formNroContrato: false
        },
        rbSeleccion: "radio-nrodocumento",
        disableFormNroDocumento: false,
        codigoTablas: [],
        codigoTablaSelected: null,
        disa: null,
        tipoFormato: null,
        nroContrato: null,
        correlativo: null,
        tiposDocumento: [],
        tipoDocumentoSelected: "1",
        nroDocumento: null,
        resultadoAseguradoNroDoc:
            {
                apePat: null,
                apeMat: null,
                nombres: null,
                codTabla: null,
                tFormato: null,
                nContrato: null
            },
        resultadoAseguradoFiliacion: {
            idSiasis: null,
            Codigo: null,
            AfiliacionDisa: null,
            AfiliacionTipoFormato: null,
            AfiliacionNroFormato: null,
            DocumentoTipo: null,
            CodigoEstablAdscripcion: null,
            AfiliacionFecha: null,
            Paterno: null,
            Materno: null,
            Pnombre: null,
            Onombres: null,
            Genero: null,
            Fnacimiento: null,
            IdDistritoDomicilio: null,
            Estado: null,
            Fbaja: null,
            DocumentoNumero: null,
            MotivoBaja: null,
            FBajaOK: null,
        },
    }),
    watch: {
        codigoTablas(val) {
            if (this.codigoTablas.length > 0) {
                this.codigoTablaSelected = this.codigoTablaSelected = this.codigoTablas[8].id;
            }
        },
        rbSeleccion(val) {
            this.disableFormNroDocumento = (val != "radio-nrodocumento");
        },
    },
    created() {
        this.$store.dispatch("can", "Fua");
        this.initialize();
    },
    methods: {
        initialize() {
            this.getTiposFormato();
            this.getTiposDocumento();
        },
        getTiposFormato() {
            this.loading = true;
            axios.post("/api/sis/filiacion/tiposformatos").then(({data}) => {
                if (data.message === "OK") {
                    this.codigoTablas = data.data;
                }
                this.loading = false;
            });
        },
        getTiposDocumento() {
            this.loading = true;
            this.tiposDocumento = [
                {
                    "id": "1",
                    "value": "1 = DNI"
                },
                {
                    "id": "3",
                    "value": "3 = Carnet de extranjería"
                },
            ];
            this.loading = false;
        },
        buscarPorNroDocumento() {
            this.loadingButtons.formNroDocumento = true;
            axios
                .post("/api/sis/filiacion/buscarNroDocumento", {
                    docType: this.tipoDocumentoSelected,
                    nroDoc: this.nroDocumento,
                })
                .then(({data}) => {
                    if (data.status == "200") {
                        if (data.message === "OK")
                        {
                            console.log('busca por nro doc')
                            // Capturar datos de interes
                            let resultado = data.asegurado;
                            this.resultadoAseguradoNroDoc.apePat = resultado[2];
                            this.resultadoAseguradoNroDoc.apeMat = resultado[3];
                            this.resultadoAseguradoNroDoc.nombres = resultado[4];
                            this.resultadoAseguradoNroDoc.codTabla = resultado[7].substr(0, 1);
                            this.resultadoAseguradoNroDoc.tFormato = resultado[15].split("-")[0];
                            this.resultadoAseguradoNroDoc.nContrato = resultado[15].split("-")[1];

                            // Cargar datos al siguiente formulario
                            this.codigoTablaSelected = this.resultadoAseguradoNroDoc.codTabla;
                            this.tipoFormato = this.resultadoAseguradoNroDoc.tFormato;
                            this.nroContrato = this.resultadoAseguradoNroDoc.nContrato;
                            this.buscarPorNroContrato();

                        } else
                        {
                            Toast.fire({
                                icon: "error",
                                title: data.message,
                            });
                        }
                    }

                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });
                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    } else {
                    }
                })
                .finally(() => {
                    this.loadingButtons.formNroDocumento = false;
                });

        },
        buscarPorNroContrato() {
            this.loadingButtons.formNroContrato = true;
            axios
                .post("/api/sis/filiacion/buscarNroContrato", {
                    codTabla: this.codigoTablaSelected,
                    disa: this.disa,
                    tipoFormato: this.tipoFormato,
                    nroContrato: this.nroContrato,
                    correlativo: this.correlativo,
                })
                .then(({data}) => {
                    if (data.status == "200") {
                        if (data.message === "OK")
                        {
                            // Capturar datos de interes
                            let resultado = data.asegurado;
                            this.resultadoAseguradoFiliacion.idSiasis = resultado.idSiasis;
                            this.resultadoAseguradoFiliacion.Codigo = resultado.Codigo;
                            this.resultadoAseguradoFiliacion.AfiliacionDisa = resultado.AfiliacionDisa;
                            this.resultadoAseguradoFiliacion.AfiliacionTipoFormato = resultado.AfiliacionTipoFormato;
                            this.resultadoAseguradoFiliacion.AfiliacionNroFormato = resultado.AfiliacionNroFormato;
                            this.resultadoAseguradoFiliacion.DocumentoTipo = resultado.DocumentoTipo;
                            this.resultadoAseguradoFiliacion.CodigoEstablAdscripcion = resultado.CodigoEstablAdscripcion;
                            this.resultadoAseguradoFiliacion.AfiliacionFecha = resultado.AfiliacionFecha;
                            this.resultadoAseguradoFiliacion.Paterno = resultado.Paterno;
                            this.resultadoAseguradoFiliacion.Materno = resultado.Materno;
                            this.resultadoAseguradoFiliacion.Pnombre = resultado.Pnombre;
                            this.resultadoAseguradoFiliacion.Onombres = resultado.Onombres;
                            this.resultadoAseguradoFiliacion.Genero = (resultado.Genero == "1")?"M":"F";
                            this.resultadoAseguradoFiliacion.Fnacimiento = resultado.Fnacimiento;
                            this.resultadoAseguradoFiliacion.IdDistritoDomicilio = resultado.IdDistritoDomicilio;
                            this.resultadoAseguradoFiliacion.Estado = resultado.Estado;
                            this.resultadoAseguradoFiliacion.Fbaja = resultado.Fbaja;
                            this.resultadoAseguradoFiliacion.DocumentoNumero = resultado.DocumentoNumero;
                            this.resultadoAseguradoFiliacion.MotivoBaja = resultado.MotivoBaja;
                            this.resultadoAseguradoFiliacion.FBajaOK = resultado.FBajaOK;

                        } else
                        {
                            Toast.fire({
                                icon: "error",
                                title: data.message,
                            });
                        }
                    }

                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });
                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    } else {
                    }
                })
                .finally(() => {
                    this.loadingButtons.formNroContrato = false;
                });
        },

        limpiarTodo() {
            console.log("Hola");
            this.rbSeleccion = "radio-nrodocumento";
            this.nroDocumento = null;
            this.tipoFormato = null;
            this.nroContrato = null;
            this.correlativo = null;

            for(var key in this.resultadoAseguradoNroDoc)
            {
                this.resultadoAseguradoNroDoc[key] = null;
            }

            for(var key in this.resultadoAseguradoFiliacion)
            {
                this.resultadoAseguradoFiliacion[key] = null;
            }

        },
        swalMessage(msg, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: msg,
                icon: icon,
                confirmButtonText: "OK",
            });
        },
    },
};
</script>

<style></style>

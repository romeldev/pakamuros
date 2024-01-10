<template>
    <div class="row">
        <div v-for="(subexamen, index_s) in examenes" :key="index_s"
            :class="subexamen.pruebas.divide().length > 1 ? 'col-12' : 'col-6'">
            <v-card class="mb-4" elevation="0" outlined :key="index_s">
                <v-card-title>{{ subexamen.Descripcion }} </v-card-title>
                <v-card-title>
                    <v-row>
                        <v-col cols="auto">
                            <v-text-field :disabled="deshabilitarInput(subexamen.HoraTomaPrueba, subexamen)
                                " name="txtFecha" label="FECHA DE TOMA DE MUESTRA" hide-details dense outlined type="date"
                                v-model="subexamen.FechaTomaPrueba" append-outer-icon="mdi-google-downasaur"
                                @click:append-outer="() => {
                                        subexamen.FechaTomaPrueba = addDateNow();
                                    }
                                    "></v-text-field>
                        </v-col>
                        <v-col cols="auto">
                            <div style="width: 15rem">
                                <v-text-field type="time" outlined hide-details dense :disabled="deshabilitarInput(subexamen.HoraTomaPrueba, subexamen)
                                    " label="HORA DE TOMA DE MUESTRA" v-model="subexamen.HoraTomaPrueba"
                                    append-outer-icon="mdi-google-downasaur"
                                    @click:append-outer="subexamen.HoraTomaPrueba = addTimeNow()"></v-text-field>
                            </div>
                        </v-col>
                        <v-col cols="auto">
                            <v-autocomplete dense hide-details outlined
                                :disabled="deshabilitarInput(subexamen.TipoMuestra, subexamen)" label="TIPO DE MUESTRA"
                                v-model="subexamen.TipoMuestra" :items="tiposMuestras" auto-select-first>
                            </v-autocomplete>
                        </v-col>
                    </v-row>
                </v-card-title>
                <v-card-text>
                    <table width="100%">
                        <tr>
                            <td v-for="(col, index_col) in subexamen.pruebas.divide()" :key="index_col">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Descripción</th>
                                            <th class="text-left">Resultado</th>
                                            <th v-if="subexamen.clave_e == 10124" class="text-left" width="15%">
                                                MIC
                                            </th>
                                            <th class="text-left">Resul. Previos</th>
                                            <th class="text-left">Val. Refer.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(input, index_in) in col" :key="index_in" :class="checkInput(input)">
                                            <td>
                                                <div class="text-wrap" style="width: 6rem; font-size: 0.7rem">
                                                    {{ input.Descripcion }}
                                                </div>
                                            </td>
                                            <td>
                                                <v-text-field v-if="input.TipoCampo == 'number'" type="number" :disabled="deshabilitarInput(input.Resultado, subexamen)
                                                    " v-model="input.Resultado" :rules="[(value) => !!value || 'requerido.']"></v-text-field>
                                                <v-text-field v-if="input.TipoCampo == 'string'" type="text" :disabled="deshabilitarInput(input.Resultado, subexamen)
                                                    " v-model="input.Resultado" :rules="[(value) => !!value || 'requerido.']"></v-text-field>

                                                <select v-if="input.TipoCampo == 'combo'" class="custom-select" :disabled="deshabilitarInput(input.Resultado, subexamen)
                                                    " v-model="input.Resultado">
                                                    <option selected value="">
                                                        Seleccione resultado...
                                                    </option>
                                                    <option v-for="(value, index_val) in input.DatosCombo" :key="index_val">
                                                        {{ value }}
                                                    </option>
                                                </select>
                                                <textarea class="form-control" rows="6" :disabled="deshabilitarInput(input.Resultado, subexamen)
                                                    " v-model="input.Resultado" v-if="input.TipoCampo == 'text'" placeholder="Ingrese resultado"
                                                    required></textarea>
                                            </td>
                                            <td v-if="subexamen.clave_e == 10124">
                                                <input v-model="input.adicional" :disabled="deshabilitarInput(input.Resultado, subexamen)
                                                    " type="text" class="form-control" />
                                            </td>
                                            <td v-if="input.in_sync">
                                                {{ input.previos_res }}
                                            </td>
                                            <td v-else>
                                                <v-btn tabindex="-100" icon @click="searchPreviousResul(input)">
                                                    <v-icon>mdi-eye-off</v-icon>
                                                </v-btn>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.7rem">
                                                    <div v-if="input.TieneValorReferencial">
                                                        {{ getValorReferencial(input) }}
                                                    </div>
                                                    <ul type="”A”" v-if="checkParentRef(input)">
                                                        <li v-for="(vrd, ivr) in input.parentvalrefdet
                                                            .val_ref_det" :key="ivr" v-text="formatRefDet(vrd)" />
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </table>
                </v-card-text>
                <v-card-actions>
                    <textarea class="form-control" rows="4" :disabled="deshabilitarInput(subexamen.Comentarios, subexamen)"
                        v-model="subexamen.Comentarios" placeholder="Comentario"></textarea>
                </v-card-actions>
                <v-card-actions class="my-0 py-0">
                    <v-chip class="ma-2" :color="subexamen.empleado_valido === null ? 'error' : 'green darken-3'
                        " outlined label>
                        <v-icon left>
                            {{
                                subexamen.empleado_valido === null
                                ? "mdi-close-octagon-outline"
                                : "mdi-book-check-outline"
                            }}
                        </v-icon>
                        {{
                            subexamen.empleado_valido === null
                            ? "Validación pendiente"
                            : `Validado por: ${subexamen.empleado_valido.ApellidoPaterno}
                                                ${subexamen.empleado_valido.ApellidoMaterno} ${subexamen.empleado_valido.Nombres} `
                        }}
                    </v-chip>
                    <v-spacer />
                    <v-btn v-if="subexamen.empleado_valido === null &&
                            verificarInputsExamen(subexamen)
                            " class="mr-2" color="primary" @click="saveExamen(subexamen)" :disabled="loadingGuardar"
                        :loading="loadingGuardar">
                        Guardar
                    </v-btn>
                    <v-btn v-if="cargos('Validar resultados (Laboratorio)') &&
                        subexamen.empleado_valido === null &&
                        verificarInputsExamen(subexamen)
                        " color="success" outlined :loading="loadingValidar" @click="validar(subexamen)" class="white--text mr-2"
                        title="Verifica que el resultado es correcto">Validar</v-btn>
                    <v-btn v-if="cargos('Verificar resultados (Laboratorio)') &&
                        verificarInputsExamen(subexamen) &&
                        subexamen.empleado_verifico === null
                        " color="primary" outlined :loading="loadingValidar" @click="verificar(subexamen)" class="white--text mr-2"
                        title="Verifica que el resultado es correcto">Verificar</v-btn>
                </v-card-actions>
                <v-card-actions v-if="subexamen.FechaValidacion != null ||
                    subexamen.FechaVerificacion != null
                    " class="my-0 py-0">
                    <v-chip color="green darken-3" outlined label class="ma-2" v-if="subexamen.FechaValidacion != null">
                        {{ `Fecha y hora de validación: ${formatearFechaHora(subexamen)}` }}
                    </v-chip>
                </v-card-actions>
                <v-card-actions v-if="subexamen.FechaVerificacion" class="my-0 py-0">
                    <v-chip class="ma-2" :color="subexamen.empleado_verifico === null ? 'error' : 'indigo darken-3'
                        " outlined label>
                        <v-icon left>
                            {{
                                subexamen.empleado_verifico === null
                                ? "mdi-close-octagon-outline"
                                : "mdi-book-check-outline"
                            }}
                        </v-icon>
                        {{
                            subexamen.empleado_verifico === null
                            ? "Verificación pendiente"
                            : `Verificado por: ${subexamen.empleado_verifico.ApellidoPaterno}
                                                ${subexamen.empleado_verifico.ApellidoMaterno} ${subexamen.empleado_verifico.Nombres} `
                        }}
                    </v-chip>
                </v-card-actions>
                <v-card-actions v-if="subexamen.FechaVerificacion" class="my-0 py-0">
                    <v-chip color="indigo darken-3" outlined label class="ma-2" v-if="subexamen.FechaVerificacion">
                        {{ `Fecha y hora de verificación: ${subexamen.FechaVerificacion}` }}
                    </v-chip>
                </v-card-actions>
            </v-card>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        examenes: { type: Object / Array },
        Paciente: { type: Object / Array },
        action: { type: String },
        createdAt: { type: String },
        streamVal: { type: Object, required: true },
    },
    data: () => ({
        loading: true,
        tiposMuestras: [
            "SUERO",
            "PLASMA",
            "SANGRE TOTAL",
            "ORINA",
            "LCR",
            "LIQUIDO PLEURAL",
            "LIQUIDO ASCITICO",
            "HECES",
            "SECRECION",
            "ESPUTO",
            "SEMEN",
            "RASPADO DE PIEL",
            "SECRECION FARINGEA",
            "SECRECION VAGINAL",
            "SECRECION DE HERIDA",
        ],
        loadingValidar: false,
        loadingGuardar: false,
    }),
    methods: {
        addDateNow() {
            return Moment(new Date(this.createdAt)).format("YYYY-MM-DD");
        },
        addTimeNow(temp) {
            return Moment(new Date(this.createdAt)).format("HH:mm");
        },
        async searchPreviousResul(input) {
            let idPrueba = input.IdPrueba;
            if (input.clave_p == null) return true;
            if (input.previos_res != null) return true;
            if (input.in_sync) return true;
            this.streamVal.total += 1;
            axios
                .get(
                    `/laboratorio/pruebas/resultados-previos?IdPrueba=${idPrueba}&clave_p=${input.clave_p}`,
                    { cancelToken: this.streamVal.cancelToken.token }
                )
                .then(({ data }) => {
                    input.in_sync = true;
                    input.previos_res = data.respuesta;
                    this.streamVal.loaded += 1;
                });
        },
        saveExamen(examen) {
            this.loadingGuardar = true;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            axios
                .post("/api/laboratorio/examen/completar", {
                    examen: examen,
                    IdEmpleado: id,
                })
                .then(({ data }) => {
                    if (data.status == "200") {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        /*
                        window.history.length > 1
                          ? this.$router.go(-1)
                          : this.$router.push({ name: "laboratorio.orden.index" });*/
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                        if (error.response.status == 422) {
                            //console.log(errors);
                            this.errors = error.response.data.errors;
                        } else {
                            this.close();
                        }
                    } else {
                        this.verificarConexion(error);
                    }
                    // console.log(error.config);
                })
                .finally(() => {
                    this.loadingGuardar = false;
                });
        },
        validar(examen) {
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            Swal.fire({
                title: "Estas seguro?",
                text: "Una vez validado no se podrán modificar los resultados de este examen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, validar examen!",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.loadingValidar = true;

                    this.loadingGuardar = true;
                    axios
                        .post("/api/laboratorio/examen/completar", {
                            examen: examen,
                            IdEmpleado: id,
                        })
                        .then(({ data }) => {
                            if (data.status == "200") {
                                axios
                                    .post(
                                        `/api/laboratorio/orden/examen/validar/${examen.IdExamen}`,
                                        {
                                            IdEmpleado: id,
                                        }
                                    )
                                    .then(({ data }) => {
                                        if (data.status == "200") {
                                            Toast.fire({
                                                icon: "success",
                                                title: data.message,
                                            });

                                            this.$emit("update:action", "valido");
                                        } else {
                                            this.swalMessage(data.message);
                                        }
                                    })
                                    .catch((error) => {
                                        if (error.response) {
                                            Toast.fire({
                                                icon: "error",
                                                title: error.response.data.message,
                                            });
                                            if (error.response.status == 422) {
                                                //console.log(errors);
                                                this.errors = error.response.data.errors;
                                            } else {
                                                this.close();
                                            }
                                        } else {
                                            this.verificarConexion(error);
                                        }

                                        // console.log(error.config);
                                    })
                                    .finally(() => {
                                        this.loadingValidar = false;
                                    });
                            } else {
                                this.swalMessage(data.message);
                            }
                        })
                        .catch((error) => {
                            if (error.response) {
                                Toast.fire({
                                    icon: "error",
                                    title: error.response.data.message,
                                });
                                if (error.response.status == 422) {
                                    //console.log(errors);
                                    this.errors = error.response.data.errors;
                                } else {
                                    this.close();
                                }
                            } else {
                                this.verificarConexion(error);
                            }
                            // console.log(error.config);
                        })
                        .finally(() => {
                            this.loadingGuardar = false;
                        });
                }
            });
        },
        async saveExamenAsync(examen) {
            let _state = false;
            this.loadingGuardar = true;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            axios
                .post("/api/laboratorio/examen/completar", {
                    examen: examen,
                    IdEmpleado: id,
                    IdOrdenLaboratorio: this.IdOrdenLaboratorio,
                })
                .then(({ data }) => {
                    if (data.status == "200") {
                        _state = true;
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                        if (error.response.status == 422) {
                            //console.log(errors);
                            this.errors = error.response.data.errors;
                        } else {
                            this.close();
                        }
                    } else {
                        this.verificarConexion(error);
                    }
                    // console.log(error.config);
                })
                .finally(() => {
                    this.loadingGuardar = false;
                    return _state;
                });
        },
        async verificar(examen) {
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            await this.saveExamenAsync(examen);
            this.loadingGuardar = true;
            axios
                .post(`/api/laboratorio/orden/examen/verificar/${examen.IdExamen}`, {
                    IdEmpleado: id,
                })
                .then(({ data }) => {
                    if (data.status == "200") {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        this.$emit("update:action", "valido");
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                        if (error.response.status == 422) {
                            //console.log(errors);
                            this.errors = error.response.data.errors;
                        } else {
                            this.close();
                        }
                    } else {
                        this.verificarConexion(error);
                    }

                    // console.log(error.config);
                })
                .finally(() => {
                    this.loadingValidar = false;
                });
        },
        getValorReferencial(item) {
            let tipoValorReferencial = item.TipoValorReferencial;
            let valorRef;
            switch (tipoValorReferencial) {
                case "rango":
                    valorRef = `${item.MinimoValorReferencial} A ${item.MaximoValorReferencial}`;
                    return valorRef;
                    break;
                case "menorQue":
                    valorRef = `< ${item.MaximoValorReferencial}`;
                    return valorRef;
                    break;
                case "mayorQue":
                    valorRef = `${item.MinimoValorReferencial} <`;
                    return valorRef;
                    break;

                default:
                    return "";

                    break;
            }
        },
        checkInput(item) {
            let color = "";
            let tieneValRef = item.TieneValorReferencial;
            let tipValRef = item.TipoValorReferencial;
            let tipCampo = item.TipoCampo;
            let result = item.Resultado;
            let min = item.MinimoValorReferencial;
            let max = item.MaximoValorReferencial;
            let tienevalRefDet = item.tiene_val_ref_det;
            let valRefDet = null;
            if (item.parentvalrefdet) {
                valRefDet = item.parentvalrefdet.val_ref_det;
            }
            if (tieneValRef) {
                if (result) {
                    if (tipCampo === "number" && result.length > 0) {
                        color = this.switchInput(tipValRef, result, min, max);
                    }
                }
            }
            if (tienevalRefDet) {
                if (this.checkParentRef(item)) {
                    if (result) {
                        if (tipCampo === "number" && result.length > 0) {
                            if (this.Paciente.categoria) {
                                valRefDet.every((element) => {
                                    if (element.id === this.Paciente.categoria) {
                                        color = this.switchInput(
                                            element.tipo,
                                            result,
                                            element.min,
                                            element.max
                                        );
                                        return false;
                                    }
                                    if (element.id === this.Paciente.sexo) {
                                        color = this.switchInput(
                                            element.tipo,
                                            result,
                                            element.min,
                                            element.max
                                        );
                                        return false;
                                    }
                                    return true;
                                });
                            }
                        }
                    }
                }
            }
            return color;
        },
        switchInput(tipValRef, result, min, max) {
            let _cls = "";
            switch (tipValRef) {
                case "rango":
                    if (parseFloat(result) < parseFloat(min)) {
                        _cls = "indigo--text";
                    }
                    if (parseFloat(result) > parseFloat(max)) {
                        _cls = "red--text";
                    }
                    break;
                case "menorQue":
                    if (parseFloat(result) >= parseFloat(max)) {
                        _cls = "red--text";
                    }
                    break;
                case "mayorQue":
                    if (parseFloat(result) <= parseFloat(min)) {
                        _cls = "indigo--text";
                    }
                    break;
                default:
                    _cls = "";
                    break;
            }
            return _cls;
        },
        checkParentRef(item) {
            let _state = false;
            if (item.parentvalrefdet) {
                if (item.parentvalrefdet.val_ref_det) {
                    _state = true;
                }
            }
            return _state;
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
        deshabilitarInput(input, examen) {
            let _state = false;
            if (examen.empleado_valido != null) {
                _state = true;
            } else {
                _state = false;
            }
            if (this.cargos("Respons.Laboratorio")) {
                _state = false;
            }
            return _state;
        },
        formatearFechaHora({ FechaValidacion, HoraValidacion }) {
            return `${FechaValidacion} ${HoraValidacion.slice(0, 8)}`;
        },
        verificarConexion(error) {
            let id = this.$store.getters.GET_USER_ID;
            let _texerror = JSON.stringify(error);
            let _index = _texerror.indexOf("Network Error");
            if (_index !== -1) {
                this.swalMessage(
                    "El sistema no pudo comunicarse con el servidor",
                    "Error de conexion",
                    "error"
                );
                this.$store.dispatch("STORE_LOG", {
                    accion: "error-conexion",
                    tabla: null,
                    id_referencia: null,
                    detalle: {
                        FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
                        detalles: error,
                    },
                    id_empleado: id,
                });
            }
        },
    },
};
</script>

<style scoped>
table>tr>td {
    display: table-cell;
    vertical-align: top;
}
</style>

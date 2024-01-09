<template>
    <div>
        <div class="col-md-12 col-lg-12 col-xl-12">
            <div class="row">
                <div class="col-lg-3 col-md-6 py-1">
                    <div class="form-group my-0">
                        <label class="control-label font-custom"><strong>LINEA DE TIEMPO</strong></label>
                        <template v-if="!see_more">
                            <a class="control-label font-weight-bold text-info font-custom" @click="clickSeeMore"><strong>
                                    [+ Visualizar]</strong></a>
                        </template>
                        <template v-else>
                            <a class="control-label font-weight-bold text-info font-custom" @click="clickSeeMore"><strong>
                                    [- Ocultar]</strong></a>
                        </template>
                    </div>
                </div>
                <div class="col-lg-9 col-md-6 py-1" v-if="streamVal.show()">
                    <div class="row">
                        <div class="col-md-10 col-lg-8">
                            <div style="display: flex">
                                <strong>RESULTADOS PREVIOS</strong>
                                <v-progress-linear color="teal" :buffer-value="streamVal.value()" :value="streamVal.value()"
                                    stream striped class="py-3">
                                    <template v-slot:default="{ value }">
                                        <strong>{{ Math.ceil(value) }}%</strong>
                                    </template>
                                </v-progress-linear>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <v-row v-if="loading" justify="center">
            <spinner></spinner>
        </v-row>
        <div class="col-12">
            <v-card v-for="(area, key_a, index_a) in items" :key="index_a">
                <v-card-title class="justify-center">ÁREA: {{ key_a }} </v-card-title>
                <v-card-text>
                    <div class="row">
                        <template v-for="(examen, index_e) in area">
                            <template v-if="examen.child">
                                <div :class="examen.pruebas.divide().length > 1 ? 'col-12' : 'col-6'
                                    " :key="index_e">
                                    <v-card elevation="0" outlined>
                                        <v-card-title>{{ examen.Descripcion }}
                                            <v-chip label small outlined color="primary" class="ml-2">
                                                Fecha y Hora Registro: {{ examen.fecha_creacion_text }}
                                            </v-chip>
                                            <v-chip v-if="examen.empleado_abrev != null" label small outlined
                                                color="warning" class="ml-2">
                                                {{ examen.empleado_abrev }}
                                            </v-chip>
                                            <v-btn class="ml-2" v-if="examen.automatico" outlined color="primary" small
                                                @click="interfaz_resultado(examen)">OBTENER RESUL.</v-btn>
                                        </v-card-title>
                                        <v-card-title>
                                            <v-row>
                                                <v-col cols="auto">
                                                    <v-text-field :disabled="deshabilitarInput(examen.HoraTomaPrueba, examen)
                                                        " name="txtFecha" label="FECHA DE TOMA DE MUESTRA" hide-details dense outlined type="date"
                                                        v-model="examen.FechaTomaPrueba"
                                                        append-outer-icon="mdi-google-downasaur" @click:append-outer="() => {
                                                                examen.FechaTomaPrueba = addDateNow();
                                                            }
                                                            "></v-text-field>
                                                </v-col>
                                                <v-col cols="auto">
                                                    <div style="width: 15rem">
                                                        <v-text-field type="time" outlined hide-details dense :disabled="deshabilitarInput(examen.HoraTomaPrueba, examen)
                                                            " label="HORA DE TOMA DE MUESTRA" v-model="examen.HoraTomaPrueba"
                                                            append-outer-icon="mdi-google-downasaur" @click:append-outer="
                                                                examen.HoraTomaPrueba = addTimeNow()
                                                                "></v-text-field>
                                                    </div>
                                                </v-col>
                                                <v-col cols="auto">
                                                    <v-autocomplete dense hide-details outlined :disabled="deshabilitarInput(examen.TipoMuestra, examen)
                                                        " label="TIPO DE MUESTRA" v-model="examen.TipoMuestra" :items="tiposMuestras"
                                                        auto-select-first>
                                                    </v-autocomplete>
                                                </v-col>
                                            </v-row>
                                        </v-card-title>
                                        <v-card-text>
                                            <table width="100%">
                                                <tr>
                                                    <td v-for="(col, index_col) in examen.pruebas.divide()"
                                                        :key="index_col" style="vertical-align: baseline;">
                                                        <table width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-left" width="25%">
                                                                        Descripción
                                                                    </th>
                                                                    <th class="text-left">Resultado</th>
                                                                    <th v-if="examen.clave_e == 10124" class="text-left"
                                                                        width="15%">
                                                                        MIC
                                                                    </th>
                                                                    <th class="text-left">Resul. Previos</th>
                                                                    <th class="text-left">Val. Refer.</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(input, index_i) in col" :key="index_i"
                                                                    :class="checkInput(input)">
                                                                    <td>
                                                                        <div class="text-wrap" style="font-size: 0.7rem">
                                                                            {{ input.Descripcion }}
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <v-text-field v-if="input.TipoCampo == 'number'"
                                                                            type="number" title="PRUEBA" :disabled="deshabilitarInput(
                                                                                input.Resultado,
                                                                                examen
                                                                            )
                                                                                " v-model="input.Resultado" :rules="[
        (value) => !!value || 'requerido.',
    ]"></v-text-field>
                                                                        <v-text-field v-if="input.TipoCampo == 'string'"
                                                                            type="text" :disabled="deshabilitarInput(
                                                                                input.Resultado,
                                                                                examen
                                                                            )
                                                                                " v-model="input.Resultado" :rules="[
        (value) => !!value || 'requerido.',
    ]"></v-text-field>

                                                                        <select v-if="input.TipoCampo == 'combo'"
                                                                            class="custom-select" :disabled="deshabilitarInput(
                                                                                input.Resultado,
                                                                                examen
                                                                            )
                                                                                " v-model="input.Resultado">
                                                                            <option selected value="">
                                                                                Seleccione resultado...
                                                                            </option>
                                                                            <option v-for="(
                                          value, index_v
                                        ) in input.DatosCombo" :key="index_v">
                                                                                {{ value }}
                                                                            </option>
                                                                        </select>
                                                                        <textarea class="form-control" rows="6" :disabled="deshabilitarInput(
                                                                            input.Resultado,
                                                                            examen
                                                                        )
                                                                            " v-model="input.Resultado" v-if="input.TipoCampo == 'text'"
                                                                            placeholder="Ingrese resultado"
                                                                            required></textarea>
                                                                    </td>
                                                                    <td v-if="examen.clave_e == 10124">
                                                                        <input v-model="input.adicional" :disabled="deshabilitarInput(
                                                                            input.Resultado,
                                                                            subexamen
                                                                        )
                                                                            " type="text" class="form-control" />
                                                                    </td>
                                                                    <td v-if="input.in_sync">
                                                                        {{ input.previos_res }}
                                                                    </td>
                                                                    <td v-else>
                                                                        <v-btn tabindex="-100" icon
                                                                            @click="searchPreviousResul(input)">
                                                                            <v-icon>mdi-eye-off</v-icon>
                                                                        </v-btn>
                                                                    </td>
                                                                    <td>
                                                                        <div style="font-size: 0.7rem">
                                                                            <div v-if="input.TieneValorReferencial">
                                                                                {{ getValorReferencial(input) }}
                                                                            </div>
                                                                            <ul type="”A”" v-if="checkParentRef(input)">
                                                                                <li v-for="(vrd, i) in input
                                                                                    .parentvalrefdet.val_ref_det" :key="i" v-text="formatRefDet(vrd)" />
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
                                            <textarea class="form-control" rows="4" :disabled="deshabilitarInput(examen.Comentarios, examen)
                                                " v-model="examen.Comentarios" placeholder="Comentario"></textarea>
                                        </v-card-actions>
                                        <v-card-actions class="my-0 py-0">
                                            <v-chip class="ma-2" :color="examen.empleado_valido === null
                                                    ? 'error'
                                                    : 'green darken-3'
                                                " outlined label>
                                                <v-icon left>
                                                    {{
                                                        examen.empleado_valido === null
                                                        ? "mdi-close-octagon-outline"
                                                        : "mdi-book-check-outline"
                                                    }}
                                                </v-icon>
                                                {{
                                                    examen.empleado_valido === null
                                                    ? "Validación pendiente"
                                                    : `Validado por: ${examen.empleado_valido.ApellidoPaterno}
                                                                                                ${examen.empleado_valido.ApellidoMaterno} ${examen.empleado_valido.Nombres}
                                                `
                                                }}
                                            </v-chip>
                                            <v-spacer />
                                            <v-btn v-if="examen.empleado_valido === null &&
                                                    verificarInputsExamen(examen)
                                                    " color="primary" @click="saveExamen(examen)" :disabled="loadingGuardar"
                                                :loading="loadingGuardar">
                                                Guardar
                                            </v-btn>
                                            <v-btn v-if="cargos('Validar resultados (Laboratorio)') &&
                                                examen.empleado_valido === null &&
                                                verificarInputsExamen(examen)
                                                " color="success" outlined :loading="loadingValidar" @click="validar(examen)"
                                                class="white--text"
                                                title="Verifica que el resultado es correcto">Validar</v-btn>
                                            <v-btn v-if="cargos('Verificar resultados (Laboratorio)') &&
                                                examen.empleado_verifico === null &&
                                                verificarInputsExamen(examen)
                                                " color="primary" outlined :loading="loadingValidar" @click="verificar(examen)"
                                                class="white--text"
                                                title="Verifica que el resultado es correcto">Verificar</v-btn>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaValidacion" class="my-0 py-0">
                                            <v-chip color="green darken-3" outlined label class="ma-2"
                                                v-if="examen.FechaValidacion">
                                                {{
                                                    `Fecha y hora de validación: ${formatearFechaHora(
                                                        examen
                                                    )}`
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaVerificacion" class="my-0 py-0">
                                            <v-chip class="ma-2" :color="examen.empleado_verifico === null
                                                    ? 'error'
                                                    : 'indigo darken-3'
                                                " outlined label>
                                                <v-icon left>
                                                    {{
                                                        examen.empleado_verifico === null
                                                        ? "mdi-close-octagon-outline"
                                                        : "mdi-book-check-outline"
                                                    }}
                                                </v-icon>
                                                {{
                                                    examen.empleado_verifico === null
                                                    ? "Verificación pendiente"
                                                    : `Verificado por: ${examen.empleado_verifico.ApellidoPaterno}
                                                                                                ${examen.empleado_verifico.ApellidoMaterno}
                                                                                                ${examen.empleado_verifico.Nombres} `
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaVerificacion" class="my-0 py-0">
                                            <v-chip color="indigo darken-3" outlined label class="ma-2"
                                                v-if="examen.FechaVerificacion">
                                                {{
                                                    `Fecha y hora de verificación: ${examen.FechaVerificacion}`
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                    </v-card>
                                </div>
                            </template>
                            <template v-if="!examen.child">
                                <div class="col-12" :key="index_e">
                                    <v-card class="mb-4" elevation="0" outlined>
                                        <v-card-title class="justify-center red--text">{{ examen.Descripcion }}
                                            <v-chip label small outlined color="primary" class="ml-2">
                                                Fecha y Hora Registro: {{ examen.fecha_creacion_text }}
                                            </v-chip>
                                            <v-chip v-if="examen.empleado_abrev != null" label small outlined
                                                color="warning" class="ml-2">
                                                {{ examen.empleado_abrev }}
                                            </v-chip>
                                        </v-card-title>
                                        <v-card-text>
                                            <exams-component :examenes.sync="examen.subexamenes" :Paciente.sync="Paciente"
                                                :action.sync="examsAction" :createdAt.sync="created_at"
                                                :streamVal.sync="streamVal"></exams-component>
                                        </v-card-text>
                                        <v-card-actions class="mr-8">
                                            <textarea class="form-control" rows="4" :disabled="deshabilitarInput(examen.Comentarios, examen)
                                                " v-model="examen.Comentarios" placeholder="Comentario"></textarea>
                                        </v-card-actions>
                                        <v-card-actions class="my-0 py-0 mr-8">
                                            <v-chip class="ma-2" :color="examen.empleado_valido === null
                                                    ? 'error'
                                                    : 'green darken-3'
                                                " outlined label>
                                                <v-icon left>
                                                    {{
                                                        examen.empleado_valido === null
                                                        ? "mdi-close-octagon-outline"
                                                        : "mdi-book-check-outline"
                                                    }}
                                                </v-icon>
                                                {{
                                                    examen.empleado_valido === null
                                                    ? "Validación pendiente"
                                                    : `Validado por: ${examen.empleado_valido.ApellidoPaterno}
                                                                                                ${examen.empleado_valido.ApellidoMaterno} ${examen.empleado_valido.Nombres}
                                                `
                                                }}
                                            </v-chip>
                                            <v-spacer />
                                            <v-btn v-if="examen.empleado_valido === null" color="primary"
                                                @click="saveExamen(examen)" :disabled="loadingGuardar"
                                                :loading="loadingGuardar">
                                                Guardar
                                            </v-btn>
                                            <v-btn v-if="cargos('Validar resultados (Laboratorio)') &&
                                                examen.empleado_valido === null
                                                " color="success" outlined :loading="loadingValidar" @click="validar(examen)"
                                                class="white--text"
                                                title="Verifica que el resultado es correcto">Validar</v-btn>
                                            <v-btn v-if="examen.empleado_verifico === null &&
                                                cargos('Verificar resultados (Laboratorio)')
                                                " color="primary" outlined :loading="loadingValidar" @click="verificar(examen)"
                                                class="white--text"
                                                title="Verifica que el resultado es correcto">Verificar</v-btn>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaValidacion != null" class="my-0 py-0">
                                            <v-chip color="green darken-3" outlined label class="ma-2"
                                                v-if="examen.FechaValidacion != null">
                                                {{
                                                    `Fecha y hora de validación: ${formatearFechaHora(
                                                        examen
                                                    )}`
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaVerificacion" class="my-0 py-0">
                                            <v-chip class="ma-2" :color="examen.empleado_verifico === null
                                                    ? 'error'
                                                    : 'indigo darken-3'
                                                " outlined label>
                                                <v-icon left>
                                                    {{
                                                        examen.empleado_verifico === null
                                                        ? "mdi-close-octagon-outline"
                                                        : "mdi-book-check-outline"
                                                    }}
                                                </v-icon>
                                                {{
                                                    examen.empleado_verifico === null
                                                    ? "Verificación pendiente"
                                                    : `Verificado por: ${examen.empleado_verifico.ApellidoPaterno}
                                                                                                ${examen.empleado_verifico.ApellidoMaterno}
                                                                                                ${examen.empleado_verifico.Nombres} `
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                        <v-card-actions v-if="examen.FechaVerificacion" class="my-0 py-0">
                                            <v-chip color="indigo darken-3" outlined label class="ma-2"
                                                v-if="examen.FechaVerificacion">
                                                {{
                                                    `Fecha y hora de verificación: ${examen.FechaVerificacion}`
                                                }}
                                            </v-chip>
                                        </v-card-actions>
                                    </v-card>
                                </div>
                            </template>
                        </template>
                    </div>
                </v-card-text>
            </v-card>
        </div>

        <v-card-actions fixed app class="text--accent-3 sticky-element py-3" style="height: 3rem">
            <v-btn color="error" class="mx-3" @click="back()" :disabled="loadingGuardar" :loading="loadingGuardar">
                <v-icon left dark color="white" class="mr-1">
                    mdi-arrow-left-bold-box-outline
                </v-icon>
                Atrás
            </v-btn>
            <span class="deep-orange--text accent-4" v-if="Paciente.nombre">PACIENTE:
                {{
                    `${Paciente.nombre} - ${Paciente.categoria} - ${Paciente.sexo}`
                }}</span>
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="save" :disabled="loadingGuardar" :loading="loadingGuardar">
                Guardar
            </v-btn>
        </v-card-actions>
        <time-line :showModal.sync="see_more" :idOrden="IdOrdenLaboratorio"></time-line>
    </div>
</template>

<script>
//import ExamsComponent from "./componente-examenes.vue";
import TimeLine from "./TimeLine.vue";
import { mapActions } from "vuex";
export default {
    props: ["IdOrdenLaboratorio"],
    components: {
        ExamsComponent: async () => import("./componente-examenes.vue"),
        TimeLine,
    },
    data: () => ({
        items: [],
        see_more: false,
        loading: true,
        examsAction: "",
        created_at: null,
        Paciente: "",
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
        prevRoute: null,
        streamVal: {
            cancelToken: axios.CancelToken.source(),
            total: 0,
            loaded: 0,
            value: function () {
                return (this.loaded * 100) / this.total;
            },
            show: function () {
                return this.total != this.loaded;
            },
        },
    }),
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    watch: {
        examsAction(val) {
            if (val === "valido") {
                this.searchExamenesPorIdOrden();
                this.examsAction = "";
            }
        },
    },
    created() {
        this.$store.dispatch("is", "LA");
        this.searchPacParam();
        this.searchExamenesPorIdOrden();
    },
    methods: {
        ...mapActions({
            fetch_interfaz: "FETCH_INTERFAZ_RESULTADOS",
            show_error: "SHOW_ERROR"
        }),
        clickSeeMore() {
            this.see_more = this.see_more ? false : true;
        },
        addDateNow() {
            return Moment(new Date(this.created_at)).format("YYYY-MM-DD");
        },
        addTimeNow(temp) {
            return Moment(new Date(this.created_at)).format("HH:mm");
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
        searchExamenesPorIdOrden() {
            this.loading = true;
            axios
                .post(`/api/examen/listar-por-id-orden`, {
                    IdOrdenLaboratorio: this.IdOrdenLaboratorio,
                })
                .then(({ data }) => {
                    if (data.message == "OK") {
                        //console.log(JSON.stringify(Object.keys(data.examenes["HEMATOLOGIA"][0])));
                        this.items = data.examenes;
                        this.created_at = data.created_at;
                    } else {
                        this.swalMessage(data.message);
                    }
                    this.loading = false;
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        this.verificarConexion(error);
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },
        searchPacParam() {
            axios
                .post(`/api/paciente/buscar-param`, { id: this.IdOrdenLaboratorio })
                .then(({ data }) => {
                    this.Paciente = data;
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },
        save() {
            this.loadingGuardar = true;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            axios
                .post("/api/laboratorio/orden/completar", {
                    examenes: this.items,
                    IdEmpleado: id,
                    IdOrdenLaboratorio: this.IdOrdenLaboratorio,
                })
                .then(({ data }) => {
                    if (data.status == "200") {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        this.searchExamenesPorIdOrden();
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
        saveExamen(examen) {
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
                text: "Una vez validado no se podran modificar los resultados de este examen!",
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
                            IdOrdenLaboratorio: this.IdOrdenLaboratorio,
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
                                            this.searchExamenesPorIdOrden();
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
                        this.searchExamenesPorIdOrden();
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
        async interfaz_resultado(exam) {
            try {
                let res = await this.fetch_interfaz(exam.IdExamen);
                this.searchExamenesPorIdOrden();
            } catch (error) {
                this.show_error(error);
            }
        },
        back() {
            this.streamVal.cancelToken.cancel();
            this.prevRoute.name === null
                ? this.$router.push({ name: "laboratorio.orden.index" })
                : this.$router.back();
        },
    },
};
</script>

<style scoped>
table>tr>td {
    display: table-cell;
    vertical-align: top;
}

.sticky-element {
    position: sticky;
    bottom: 0;
    z-index: 1000;
    background-color: white;
}
</style>

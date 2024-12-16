<template>
    <v-card>
        <v-card-title :class="parent ? 'justify-center red--text' : ''">
            {{ examenCmp.Descripcion }}
            <v-chip v-if="!parent" label small outlined color="primary" class="ml-2">
                Fecha y Hora Registro: {{ examenCmp.FechaCreacion }}
            </v-chip>
            <v-chip v-if="examenCmp.Registro.IdEmpleado" label small outlined color="warning" class="ml-2"
                :title="examenCmp.Registro?.ApellidosNombres">
                {{ examenCmp.Registro.Abreviatura }}
            </v-chip>
            <v-btn class="ml-2" v-if="examenCmp.Automatico" outlined color="primary" small
                @click="fetchInterfaz(examenCmp)">
                OBTENER RESUL.
            </v-btn>
        </v-card-title>
        <v-card-title v-if="!parent">
            <v-row>
                <v-col cols="auto">
                    <v-text-field :disabled="deshabilitarInput(examenCmp.HoraTomaPrueba, examenCmp)" name="txtFecha"
                        label="FECHA DE TOMA DE MUESTRA" hide-details dense outlined type="date"
                        v-model="examenCmp.FechaTomaPrueba" append-outer-icon="mdi-google-downasaur"
                        @click:append-outer="examenCmp.FechaTomaPrueba = $moment().format('YYYY-MM-DD')">
                    </v-text-field>
                </v-col>
                <v-col cols="auto">
                    <div style="width: 15rem">
                        <v-text-field type="time" outlined hide-details dense
                            :disabled="deshabilitarInput(examenCmp.HoraTomaPrueba, examenCmp)"
                            label="HORA DE TOMA DE MUESTRA" v-model="examenCmp.HoraTomaPrueba"
                            append-outer-icon="mdi-google-downasaur"
                            @click:append-outer="examenCmp.HoraTomaPrueba = $moment().format('HH:mm')"></v-text-field>
                    </div>
                </v-col>
                <v-col cols="auto">
                    <v-autocomplete dense hide-details outlined
                        :disabled="deshabilitarInput(examenCmp.TipoMuestra, examenCmp)" label="TIPO DE MUESTRA"
                        v-model="examenCmp.TipoMuestra" :items="tiposMuestras" auto-select-first>
                    </v-autocomplete>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text v-if="examenCmp.Child">
            <table width="100%">
                <tr>
                    <td v-for="(col, i) in examenCmp.Pruebas.divide()" :key="i" style="vertical-align: baseline;">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th class="text-left" width="25%">Descripción</th>
                                    <th class="text-left">Resultado</th>
                                    <th v-if="examenCmp.ClaveE == 10124" class="text-left" width="15%">
                                        MIC
                                    </th>
                                    <th class="text-left">Resul. Previos</th>
                                    <th class="text-left">Val. Refer.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(input, p) in col" :key="p" :class="checkInput(input)">
                                    <td>
                                        <div class="text-wrap" style="font-size: 0.7rem">
                                            {{ input.Descripcion }}
                                        </div>
                                    </td>
                                    <td>
                                        <PruebaValue :disabled="deshabilitarInput(input.Resultado, examenCmp)"
                                            v-model="col[p]" />
                                    </td>
                                    <td v-if="examenCmp.ClaveE == 10124">
                                        <input v-model="input.Adicional" :disabled="deshabilitarInput(input.Resultado, examenCmp)
                                            " type="text" class="form-control" />
                                    </td>
                                    <td v-if="input.InSync">
                                        {{ input.PreviosRes }}
                                    </td>
                                    <td v-else>
                                        <v-btn tabindex="-100" icon @click="searchPreviousResul(input)"
                                            :loading="input.Loading">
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
                                                    .ParentValRefDet.ValRefDet" :key="i" v-text="formatRefDet(vrd)" />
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
        <v-card-text v-if="!examenCmp.Child">
            <v-row dense>
                <v-col v-for="(exam, e) in examenCmp.Childs" :key="e"
                    :cols="exam.Pruebas.divide().length > 1 ? '12' : '6'">
                    <ExamenForm v-model="examenCmp.Childs[e]" />
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <textarea class="form-control" rows="4" :disabled="deshabilitarInput(examenCmp.Comentarios, examenCmp)
                " v-model="examenCmp.Comentarios" placeholder="Comentario">
            </textarea>
        </v-card-actions>
        <v-card-actions>
            <v-chip class="ma-2" :color="examenCmp.Valido.IdEmpleado ? 'green darken-3' : 'error'" outlined label>
                <v-icon left>
                    {{
                        examenCmp.Valido.IdEmpleado ?
                            "mdi-book-check-outline" :
                            "mdi-close-octagon-outline"
                    }}
                </v-icon>
                {{
                    !examenCmp.Valido.IdEmpleado ? "Validación pendiente" : `Validado por:
                ${examenCmp.Valido.ApellidosNombres}`
                }}
                <v-btn v-if="cargos('Respons.Laboratorio') && examenCmp.Valido.IdEmpleado" right color="error"
                    @click="rmValidation(examenCmp)" title="ELIMINAR VALIDACIÓN" icon>
                    <v-icon>
                        mdi-delete-outline
                    </v-icon>
                </v-btn>
            </v-chip>
            <v-spacer />
            <v-btn v-if="showSave" color="primary" @click="save(examenCmp)" :disabled="form.busy" :loading="form.busy">
                Guardar
            </v-btn>
            <v-btn v-if="!examenCmp.Valido.IdEmpleado && cargos('Validar resultados (Laboratorio)') && checkInputs"
                color="success" outlined :loading="form.busy" @click="validar(examenCmp)" class="white--text"
                title="Verifica que el resultado es correcto">Validar
            </v-btn>
            <v-btn v-if="!examenCmp.Verifico.IdEmpleado && cargos('Verificar resultados (Laboratorio)') && checkInputs"
                color="primary" outlined :loading="form.busy" @click="verificar(examenCmp)" class="white--text"
                title="Verifica que el resultado es correcto">Verificar
            </v-btn>
        </v-card-actions>
        <v-card-actions v-if="examenCmp.FechaValidacion" class="my-0 py-0">
            <v-chip color="green darken-3" outlined label class="ma-2">
                {{
                    `Fecha y hora de validación: ${formatearFechaHora(examenCmp)}`
                }}
            </v-chip>
        </v-card-actions>
        <v-card-actions v-if="examenCmp.FechaVerificacion" class="my-0 py-0">
            <v-chip class="ma-2" :color="!examenCmp.Verifico.IdEmpleado ? 'error' : 'indigo darken-3'" outlined label>
                <v-icon left>
                    {{
                        !examenCmp.Verifico.IdEmpleado ? "mdi-close-octagon-outline" : "mdi-book-check-outline"
                    }}
                </v-icon>
                {{
                    !examenCmp.Verifico.IdEmpleado ? "Verificación pendiente" : `Verificado por:
                ${examenCmp.Verifico.ApellidosNombres}`
                }}
                <v-btn v-if="cargos('Respons.Laboratorio') && examenCmp.Verifico.IdEmpleado" right color="error"
                    @click="rmVerificacion(examenCmp)" title="ELIMINAR VERIFICACIÓN" icon>
                    <v-icon>
                        mdi-delete-outline
                    </v-icon>
                </v-btn>
            </v-chip>
        </v-card-actions>
        <v-card-actions v-if="examenCmp.FechaVerificacion" class="my-0 py-0">
            <v-chip color="indigo darken-3" outlined label class="ma-2" v-if="examenCmp.FechaVerificacion">
                {{
                    `Fecha y hora de verificación: ${examenCmp.FechaVerificacion}`
                }}
            </v-chip>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapActions } from "vuex";
import PruebaValue from "./PruebaValue.vue";
import ExamenForm from "./ExamenForm.vue";
export default {
    name: "ExamenForm",
    props: {
        value: { type: Object, require: true },
        parent: { type: Boolean, default: false },
        busy: { type: Boolean, default: false },
        paciente: { type: Object, default: () => ({}) },
    },
    components: {
        PruebaValue,
        ExamenForm
    },
    data: () => ({
        original: null,
        form: new Form(),
        exams: [],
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
            "SECRECION DE MAMA",
            "JUGO GASTRICO",
        ],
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
    computed: {
        examenCmp: {
            get: function () {
                return this.value;
            },
            set: function (val) {
                this.$emit("input", val);
            },
        },
        altered() {
            return this.original != JSON.stringify(this.value);
        },
        checkInputs() {
            return this.parent ? true : (this.verificarInputsExamen(this.value)
                || this.value.Comentarios
                || this.value.FechaTomaPrueba
                || this.value.HoraTomaPrueba
                || this.value.TipoMuestra);
        },
        showSave() {
            return this.altered && (this.value.Valido.IdEmpleado ? this.cargos('Validar resultados (Laboratorio)') : true)
                && this.checkInputs
        }
    },
    mounted() {
        this.original = JSON.stringify(this.value);
    },
    methods: {
        ...mapActions({
            show_error: "SHOW_ERROR"
        }),
        deshabilitarInput(input, examen) {
            if (!examen.Valido.IdEmpleado || this.cargos("Respons.Laboratorio")) return false;
            return true;
        },
        async geMeta() {
        },
        async searchPreviousResul(input) {
            let idPrueba = input.IdPrueba;
            if (this.isNull(input.IdPlantilla)) return;
            if (input.PreviosRes != null) return;
            if (input.InSync) return;
            this.streamVal.total += 1;
            input.Loading = true;
            try {
                let { data } = await axios.get(`/laboratorio/pruebas/resultados-previos?IdPrueba=${idPrueba}&clave_p=${input.ClaveP}`, { cancelToken: this.streamVal.cancelToken.token });
                input.InSync = true;
                input.PreviosRes = data.respuesta;
                this.streamVal.loaded += 1;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                input.Loading = false;
            }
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
        checkParentRef(item) {
            if (item.ParentValRefDet && item.ParentValRefDet.ValRefDet?.length > 0) return true;
            return false;
        },

        formatearFechaHora({ FechaValidacion, HoraValidacion }) {
            return `${FechaValidacion} ${HoraValidacion.slice(0, 8)}`;
        },

        async verificar(examen) {
            try {
                await this.save(examen);
                var { data } = await this.form.put(`/lab/orden/examen/verificar/${examen.IdExamen}`)
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
                Toast.fire({ icon: "success", title: 'Examen verificado' });
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        async validar(examen) {
            try {
                let result = await Swal.fire({
                    title: "Estas seguro?",
                    text: "Una vez validado no se podran modificar los resultados de este examen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, validar examen!",
                    cancelButtonText: "Cancelar",
                });
                if (!result.isConfirmed) return;
                await this.save(examen);
                var { data } = await this.form.put(`/lab/orden/examen/validar/${examen.IdExamen}`)
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
                Toast.fire({ icon: "success", title: 'Examen validado' });
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        async save(examen) {
            try {
                var { data } = await this.form.put(`/lab/orden/examen/${examen.IdExamen}`, { data: examen });
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        async fetchInterfaz(exam) {
            try {
                let { data } = await this.form.put(`/lab/orden/examen/interfaz/${exam.IdExamen}`)
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
                Toast.fire({ icon: "success", title: 'Examen actualizado' });
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        async rmValidation(exam) {
            try {
                let result = await Swal.fire({
                    title: "Estas seguro?",
                    text: "Este proceso no se puede revertir!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, Eliminar validación!",
                    cancelButtonText: "Cancelar",
                });
                if (!result.isConfirmed) return;
                var { data } = await this.form.delete(`/lab/orden/examen/validar/${exam.IdExamen}`)
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
                Toast.fire({ icon: "success", title: 'Validación eliminada' });
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        async rmVerificacion(exam) {
            try {
                let result = await Swal.fire({
                    title: "Estas seguro?",
                    text: "Este proceso no se puede revertir!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, Eliminar verificación!",
                    cancelButtonText: "Cancelar",
                });
                if (!result.isConfirmed) return;
                var { data } = await this.form.delete(`/lab/orden/examen/verificar/${exam.IdExamen}`)
                this.examenCmp = data.data;
                this.original = JSON.stringify(data.data);
                Toast.fire({ icon: "success", title: 'verificación eliminada' });
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        checkInput(input) {
            let result = input.Resultado;
            if (!this.isNull(input.ParentValRefDet)) {
                input = input.ParentValRefDet;
            }
            let tieneValRef = input.TieneValorReferencial;
            let tieneValRefDet = input.TieneValRefDet;
            let tipoCampo = input.TipoCampo;
            if (!(tieneValRef || tieneValRefDet) || tipoCampo !== 'number') return;

            if (this.isNull(result, true)) return;
            result = parseFloat(result);
            if (isNaN(result)) return;

            let min = input.MinimoValorReferencial;
            let max = input.MaximoValorReferencial;
            let ValRefDet = input.ValRefDet;

            if (tieneValRefDet && this.paciente.EtapaVidaValDet != 'indefinido') {
                let cls = null;
                ValRefDet.every((vrd) => {
                    if (vrd.id === this.paciente.EtapaVidaValDet || vrd.id === this.paciente.SexoValDet) {
                        cls = this.getClassInput(vrd.tipo, result, vrd.min, vrd.max);
                        if (cls) return false;
                    }
                    return true;
                });
                return cls;
            }
            return this.getClassInput(input.TipoValorReferencial, result, min, max);
        },
        getClassInput(type, value, min, max) {
            let cls = null;
            min = parseFloat(min);
            max = parseFloat(max);
            switch (type) {
                case 'rango':
                    if (value < min) cls = 'text-primary';
                    if (value > max) cls = 'red--text';
                    break;
                case 'menorQue':
                    if (value >= max) cls = 'red--text';
                    break;
                case 'mayorQue':
                    if (value <= min) cls = 'text-primary';
                    break;
                default:
                    break;
            }
            return cls;
        }
    }
}
</script>

<style></style>

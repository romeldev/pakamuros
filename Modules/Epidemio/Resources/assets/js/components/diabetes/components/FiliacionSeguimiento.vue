<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="12">
                    <v-row dense>
                        <v-col cols="12" sm="4">
                            <v-text-field label="Establecimiento" hide-details="auto" v-model="data.EESS"
                                :error-messages="errors.get('EESS')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field label="Historia Clínica" hide-details="auto" v-model="data.NroDocumento"
                                :error-messages="errors.get('NroDocumento')" readonly dense outlined />
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field label="N° Archivo" hide-details="auto" v-model="data.NroHistoriaClinica"
                                :error-messages="errors.get('NroHistoriaClinica')" readonly dense outlined />
                        </v-col>
                        <v-col cols="8" sm="8">
                            <v-text-field label="Nombres" hide-details="auto" v-model="data.ApellidosNombres"
                                :error-messages="errors.get('ApellidosNombres') || errors.get('IdPaciente')" readonly dense outlined />
                        </v-col>
                        <v-col cols="4" sm="4">
                            <v-select label="Sexo" hide-details="auto" v-model="data.IdSexo" :items="sexos"
                                :error-messages="errors.get('IdSexo')" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-text-field label="Fecha Nacimiento" hide-details="auto" type="date"
                                v-model="fechaNacimiento" readonly :error-messages="errors.get('readonly')" dense
                                outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-text-field label="Edad" hide-details="auto" v-mask="'###'" v-model="data.Edad"
                                :error-messages="errors.get('Edad')" readonly dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-text-field label="Teléfono" v-mask="'#########'" hide-details="auto" clearable
                                v-model="data.Telefono" :error-messages="errors.get('Telefono')" :readonly="readonly"
                                dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-text-field label="Teléfono Acompañante" v-mask="'#########'" hide-details="auto" clearable
                                v-model="data.TelefonoAcompanante" :error-messages="errors.get('TelefonoAcompanante')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="12">
                    <v-row dense>
                        <v-col cols="6" sm="12" md="4">
                            <v-autocomplete label="Grado Instrucción" hide-details="auto" clearable
                                v-model="data.IdGradoInstruccion" :items="gradosInstruccion"
                                :error-messages="errors.get('IdGradoInstruccion')" :readonly="readonly" dense
                                outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-autocomplete label="Tipo Documento" hide-details="auto" v-model="data.IdDocIdentidad"
                                :items="documentosIden" @change="changeDocumentoIden()" clearable
                                :error-messages="errors.get('IdDocIdentidad')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-text-field label="N° Documento" hide-details="auto" v-model="data.NroDocumento" clearable
                                :error-messages="errors.get('NroDocumento')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-autocomplete label="País" hide-details="auto" v-model="data.IdPais" :items="paises" clearable
                                :loading="busy" @change="changePais()" :error-messages="errors.get('Pais')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-autocomplete label="Departamento" hide-details="auto" v-model="data.IdDepartamento" clearable
                                :loading="busy" :items="departamentos" @change="changeDepartamento()"
                                :error-messages="errors.get('Departamento')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-autocomplete label="Provincia" hide-details="auto" v-model="data.IdProvincia" clearable
                                :loading="busy" :items="meta.provincias" @change="changeProvincia()"
                                :error-messages="errors.get('Provincia')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-autocomplete label="Distrito" hide-details="auto" v-model="data.IdDistrito" clearable
                                :loading="busy" :items="meta.distritos" :error-messages="errors.get('Distrito')"
                                :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Dirección" hide-details="auto" v-model="data.Direccion" clearable
                                :error-messages="errors.get('Direccion')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="6" sm="4">
                            <v-checkbox v-model="data.Asegurado" :error-messages="errors.get('Asegurado')"
                                label="¿Tiene seguro?" dense :color="data.Asegurado ? 'success' : 'error'"
                                class="custom-checkbox" hide-details :false-value="2" :true-value="1" />
                        </v-col>
                        <v-col cols="6" sm="4" v-if="data.Asegurado == 1">
                            <v-autocomplete label="Tipo seguro" hide-details="auto" v-model="data.IdTipoSeguro" clearable
                                :items="tiposSeguros" @change="changeSeguro()"
                                :error-messages="errors.get('IdTipoSeguro')" :readonly="readonly" dense outlined />
                        </v-col>
                        <v-col cols="12" sm="4" v-if="data.Asegurado == 1 && data.IdTipoSeguro == 10">
                            <v-text-field label="Otro seguro" hide-details="auto" v-model="data.OtroSeguro" clearable
                                :error-messages="errors.get('OtroSeguro')" :readonly="readonly" dense outlined />
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>

        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="onSave" :loading="busy" :disabled="readonly || isNull(idCuenta)">
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import { Errors } from 'vform';
export default {
    props: {
        idCuenta: { type: Number / String, required: true, },
        data: { type: Object, },
        readonly: { type: Boolean, default: false, },
        errors: { type: Errors, default: () => new Errors(), }
    },

    data() {
        return {
            title: 'I.- INFORMACIÓN - PACIENTE',
            busy: false,
            meta: {
                provincias: [],
                distritos: [],
            }
        }
    },

    computed: {
        ...mapState({
            gradosInstruccion: state => state.epidemio.diabetes.meta.GradosInstruccion || [],
            documentosIden: state => state.epidemio.diabetes.meta.DocumentosIdent || [],
            tiposSeguros: state => state.epidemio.diabetes.meta.TiposSeguros || [],
            paises: state => state.epidemio.diabetes.meta.Paises || [],
            departamentos: state => state.epidemio.diabetes.meta.Departamentos || [],
            sexos: state => state.epidemio.diabetes.meta.Sexos || [],
        }),
        fechaNacimiento() {
            return this.data.FechaNacimiento ? this.$moment(this.data.FechaNacimiento).format('YYYY-MM-DD') : null;
        },
    },
    methods: {
        changeSeguro() {
            this.data.OtroSeguro = null;
        },
        changeDocumentoIden() {
            this.data.NroDocumento = null;
        },
        async changePais() {
            this.data.Departamento = null;
            this.data.Provincia = null;
            this.data.Distrito = null;
            await this.changeDepartamento();
        },
        async changeDepartamento() {
            this.data.Provincia = null;
            this.data.Distrito = null;
            if (!this.data.IdDepartamento) return;
            this.getProvincias();
        },
        async changeProvincia() {
            this.data.Distrito = null;
            if (!this.data.IdProvincia) return;
            this.getDistritos();
        },
        async getProvincias() {
            try {
                this.busy = true;
                const params = {
                    service: "getProvincias",
                    IdDepartamento: this.data.IdDepartamento,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.provincias = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.busy = false;
            }
        },
        async getDistritos() {
            try {
                this.busy = true;
                const params = {
                    service: "getDistritos",
                    IdProvincia: this.data.IdProvincia,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.distritos = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.busy = false;
            }
        },
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                params.IdCuentaAtencion = this.idCuenta;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/seguimiento`, params)
                this.data.fill(data);
                this.$toast('success', 'Datos de consulta guardados!')
                this.$emit('success', this.data)
            } catch (error) {
                this.$toast('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false
            }
        }
    }
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>

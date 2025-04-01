<template>
    <v-card>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="12" md="7" lg="8">
                    <v-row dense>
                        <v-col cols="6" md="4">
                            <v-select dense outlined :loading="form.busy" :items="meta.tipos_doc" hide-details="auto"
                                v-model="form.IdDocIdentidad" label="Tip. Doc"
                                :error-messages="form.errors.get('IdDocIdentidad')">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.NroDocumento"
                                label="N° Documento" :clearable="isCreate" append-outer-icon="mdi-account-search-outline"
                                hide-details="auto" @click:append-outer="fetchPostulante()"
                                v-on:keyup.enter="fetchPostulante()" @click:clear="clearPostulante()"
                                :error-messages="form.errors.get('NroDocumento')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.ApellidoPaterno"
                                label="Apellido Paterno" clearable hide-details="auto"
                                :error-messages="form.errors.get('ApellidoPaterno')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.ApellidoMaterno"
                                label="Apellido Materno" clearable hide-details="auto"
                                :error-messages="form.errors.get('ApellidoMaterno')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.Nombres" label="Nombres"
                                clearable hide-details="auto" :error-messages="form.errors.get('Nombres')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-select dense outlined :loading="form.busy" :items="meta.sexos" v-model="form.IdTipoSexo"
                                label="Sexo*" hide-details="auto" :error="form.errors.has('IdTipoSexo')"
                                :error-messages="form.errors.get('IdTipoSexo')">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.FechaNacimiento" type="date"
                                label="Fecha Nacimiento" clearable hide-details="auto" @change="calcEdadAnios()"
                                :error-messages="form.errors.get('FechaNacimiento')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.Edad" label="Edad(Años)*"
                                clearable hide-details="auto" :error-messages="form.errors.get('Edad')" readonly>
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-select dense outlined :loading="form.busy" v-model="form.IdEstadoCivil"
                                :items="meta.estados_civil" label="Estado Civil" hide-details="auto"
                                :error-messages="form.errors.get('IdEstadoCivil')" :readonly="readonly">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-autocomplete :loading="form.busy" dense outlined v-model="form.IdTipoOcupacion"
                                :items="meta.ocupaciones" label="Ocupación" hide-details="auto" :readonly="readonly"
                                :error-messages="form.errors.get('IdTipoOcupacion')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.Telefono" label="Teléfono*"
                                clearable hide-details="auto" :error-messages="form.errors.get('Telefono')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="4">
                            <v-autocomplete :loading="form.busy" dense outlined v-model="form.IdEtnia" :items="meta.etnias"
                                label="Etnia*" hide-details="auto" :readonly="readonly"
                                :error-messages="form.errors.get('IdEtnia')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" md="8">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.Email" label="Email*" clearable
                                hide-details="auto" :error-messages="form.errors.get('Email')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-autocomplete :loading="form.busy" :items="meta.departamentos" @change="getProvincias()"
                                v-model="form.IdDepartamentoDomicilio" dense outlined label="Departamento"
                                hide-details="auto" :error-messages="form.errors.get('IdDepartamentoDomicilio')"
                                :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-autocomplete :loading="form.busy" :items="meta.provincias" @change="getDistritos()"
                                v-model="form.IdProvinciaDomicilio" dense outlined label="Provincia" hide-details="auto"
                                :error-messages="form.errors.get('IdProvinciaDomicilio')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-autocomplete :loading="form.busy" :items="meta.distritos" v-model="form.IdDistritoDomicilio"
                                dense outlined label="Distrito" hide-details="auto" @change="getCentrosPoblados()"
                                :error-messages="form.errors.get('IdDistritoDomicilio')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" sm="6" md="4">
                            <v-autocomplete :loading="form.busy" :items="meta.centrosPoblados"
                                v-model="form.IdCentroPobladoDomicilio" dense outlined label="Centro Poblado"
                                hide-details="auto" :error-messages="form.errors.get('IdCentroPobladoDomicilio')"
                                :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined :loading="form.busy" v-model="form.DireccionDomicilio"
                                label="Dirección domicilio" clearable hide-details="auto"
                                :error-messages="form.errors.get('DireccionDomicilio')">
                            </v-text-field>
                        </v-col>
                        <!-- <v-col cols="12" md="12">
                            <v-textarea dense outlined v-model="form.Otros" label="Otros" clearable hide-details="auto"
                                rows="2" :error-messages="form.errors.get('Otros')">
                            </v-textarea>
                        </v-col> -->
                    </v-row>
                </v-col>
                <v-col cols="12" sm="12" md="5" lg="4">
                    <CSlimDataTable v-if="historico.length > 0" :respHeaders="historicoHeaders" :items="historico">
                        <template #top >
                            <v-icon size="20" class="ml-2 mt-2 mb-1" left>mdi-account-details</v-icon>
                            <strong class="mt-1">HISTÓRICO POSTULANTE</strong>
                        </template>
                        <template #FechaSolicitud="{ item }">
                            <v-chip x-small outlined label>
                                <strong>{{ item.FechaSolicitud }}</strong>
                            </v-chip>
                        </template>
                        <template #EstadoExamenFisico="{ item }">
                            <CState :values="item.EstadoExamenFisico" xsmall></CState>
                        </template>
                        <template #Precalificacion="{ item }">
                            <CState :values="item.Precalificacion" xsmall></CState>
                        </template>
                        <template #actions="{ item }">
                            <v-btn icon x-small @click="openSolicitud(item.Id)"> <v-icon color="success">mdi-eye</v-icon> </v-btn>
                        </template>
                    </CSlimDataTable>
                    <ViajesList v-model="form.Viajes"></ViajesList>
                    <small class="error--text" v-if="form.errors.has('tables')" v-html="form.errors.get('tables')">
                    </small>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions v-if="form.Info.NoAptoPerm">
            <v-alert dense outlined type="error">
                <strong>Alerta:</strong> El postulante no se encuentra apto para donar permanentemente
            </v-alert>
        </v-card-actions>
        <v-card-actions v-if="showAlertInfo">
            <v-row dense>
                <v-col cols="12"><v-alert dense outlined type="warning" v-if="diasUltimaDonacion < diasHabilitacion">
                        <strong>Alerta:</strong> El postulante tiene una donación reciente <strong>({{
                            form.Info.FechaUltimaDonacion
                        }})</strong>, podrá donar después de
                        <strong>{{ diasHabilitacion - diasUltimaDonacion }} días</strong>
                    </v-alert></v-col>
                <v-col cols="12"><v-alert dense outlined type="warning" v-if="diasParaHabilitacion < 0">
                        <strong>Alerta:</strong> El postulante no se encuentra apto para donar, hasta que pasen
                        <strong>{{ diasParaHabilitacion * -1 }} días</strong>
                    </v-alert></v-col>
            </v-row>
        </v-card-actions>
        <PDFDialog ref="pdfDialog"></PDFDialog>
        <!-- <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" outlined @click="save()" v-if="isNull(form.id) || altered"> GUARDAR PACIENTE</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
import ViajesList from "./ViajesList.vue";
import { mapActions } from "vuex";
export default {
    name: "PostulanteForm",
    components: {
        ViajesList
    },
    props: {
        idSolicitud: { type: Number / String, default: null },
        value: { type: Number / String, default: null },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        url: "/bancosangre/donacion/postulante",
        meta: [],
        form: new Form({
            id: null,
            IdDocIdentidad: 1,

            postulante_id: null,
            Edad: null,
            ApellidoPaterno: null,
            ApellidoMaterno: null,
            Nombres: null,
            FechaNacimiento: null,
            NroDocumento: null,
            Telefono: null,
            IdTipoSexo: null,
            Email: null,
            // IdProcendencia: null,
            // IdGradoInstruccion: null,
            IdEstadoCivil: null,
            IdTipoOcupacion: null,
            IdPaisDomicilio: null,
            IdDepartamentoDomicilio: null,
            IdProvinciaDomicilio: null,
            IdDistritoDomicilio: null,
            IdCentroPobladoDomicilio: null,
            DireccionDomicilio: null,
            IdEtnia: null,
            Otros: null,
            Viajes: [],
            Historico: [],
            Info: [],
        }),
        original: null,
        historicoHeaders: [
            { text: "F. Solicitud", sortable: false, value: "FechaSolicitud", align: 'center' },
            { text: "Tipo Donante", sortable: false, value: "TipoDonante", align: 'center' },
            { text: "Diferido", sortable: false, value: "MotivoDiferido", },
            { text: "Exam. Físico", sortable: false, value: "EstadoExamenFisico", align: 'center' },
            { text: "Precalificación", sortable: false, value: "Precalificacion", align: 'center' },
            { text: "Acciones", sortable: false, value: "actions", width: "0.5rem", align: 'center' },
        ],
    }),
    computed: {
        valueCmp: {
            get() {
                return this.value;
            },
            set(val) {
                this.find();
                this.$emit('input', val);
            }
        },
        altered() {
            return this.original != JSON.stringify(this.form.data());
        },
        isCreate() {
            return this.action == "create";
        },
        historico() {
            if (!this.idSolicitud) return this.form.Historico;
            return this.form.Historico.filter(item => item.Id != this.idSolicitud);
        },
        diasHabilitacion() {
            return this.form.Info.DiasHabilitacion ?? 120;
        },
        diasUltimaDonacion() {
            if (!this.form.Info.FechaUltimaDonacion) return 120;
            return this.$moment().diff(this.form.Info.FechaUltimaDonacion, 'days');
        },
        diasParaHabilitacion() {
            if (!this.form.Info.FechaHabilitacion) return 0;
            return this.$moment().diff(this.form.Info.FechaHabilitacion, 'days');
        },
        showAlertInfo() {
            if (!(this.form.Info.FechaUltimaDonacion || this.form.Info.FechaHabilitacion)) return false;
            let DiaHabilitacion = this.diasHabilitacion;
            return this.diasUltimaDonacion < DiaHabilitacion || this.diasParaHabilitacion < 0;
        }
    },
    watch: {
        "form.id": {
            handler(val) {
                this.valueCmp = val;
            },
            deep: true
        },
        value(val) {
            this.form.id = val;
        }
    },
    mounted() {
        this.original = JSON.stringify(this.form.data());
        this.geMeta();
    },
    methods: {
        ...mapActions({
            fetchBSCommon: "bs/config/FETCH_TO_COMMON",
        }),
        resetAltered() {
            this.original = JSON.stringify(this.form.data());
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.resetAltered();
        },
        async find() {
            if (this.isNull(this.value)) return;
            try {
                let { data } = await this.form.get(`${this.url}/${this.value}`);
                this.form.fill(data);
                this.resetAltered();
                await this.$nextTick();
                await this.getUbigeo();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async geMeta() {
            if (this.meta.length > 0) return;
            try {
                this.busy = true;
                let { FETCH } = providers;
                let fallback = (error) => { this.toast2("error", error) }
                let { data } = await FETCH['COMMON_V2']('/bancosangre/common', 'getMetaCRUDDonacion', fallback);
                this.meta = data;
                this.loaded = true;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
        clearPostulante() {
            this.$emit('input', null);
            // this.valueCmp = null;
            this.clearForm();
        },
        async fetchPostulante() {
            if (this.isNull(this.form.IdDocIdentidad) || this.isNull(this.form.NroDocumento)) return;
            let params = {
                service: "postulanteByNroDoc",
                params: {
                    nroDoc: this.form.NroDocumento,
                    tipoDoc: this.form.IdDocIdentidad,
                }
            };
            try {
                this.form.busy = true;
                const { data } = await this.fetchBSCommon(params);
                this.form.fill(data);
                if (data.id) {
                    this.original = JSON.stringify(this.form.data());
                }
                await this.$nextTick();
                await this.getUbigeo();
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }

        },
        async getProvincias() {
            try {
                this.form.busy = true;
                if (!this.form.IdDepartamentoDomicilio) return;
                const params = {
                    service: "getProvincias",
                    IdDepartamento: this.form.IdDepartamentoDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.provincias = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async getDistritos() {
            try {
                this.form.busy = true;
                if (!this.form.IdProvinciaDomicilio) return;
                const params = {
                    service: "getDistritos",
                    IdProvincia: this.form.IdProvinciaDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.distritos = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async getCentrosPoblados() {
            try {
                this.form.busy = true;
                if (!this.form.IdDistritoDomicilio) return;
                const params = {
                    service: "getCentrosPoblados",
                    IdDistrito: this.form.IdDistritoDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.centrosPoblados = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async save() {
            try {
                this.form.busy = true;
                let url = '/bancosangre/donacion/postulante';
                let method = this.form.id ? 'put' : 'post';
                if (method == 'put') {
                    url += `/${this.form.id}`;
                }
                let { data } = await this.form.submit(method, url);
                this.form.fill(data);
                this.resetAltered();
                this.$toast2("success", "Postulante guardado");
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async getUbigeo() {
            await this.getProvincias();
            await this.getDistritos();
            await this.getCentrosPoblados();
        },
        openSolicitud(id) {
            // const routeData = this.$router.resolve({ name: 'bs.seleccion.form', params: { id: id } });
            // window.open(routeData.href, '_blank');
            let url = "/bancosangre/donacion/seleccion/print/"+id;
            this.$refs.pdfDialog.openForm(url);
        },
        calcEdadAnios(){
            if (!this.form.FechaNacimiento) return;
            let edad = this.$moment().diff(this.form.FechaNacimiento, 'years');
            this.form.Edad = edad;
        }
    }
}
</script>

<style></style>

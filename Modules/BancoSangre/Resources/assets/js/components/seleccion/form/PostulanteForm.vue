<template>
    <v-card>
        <v-card-text>
            <v-row dense>
                <v-col cols="7" md="8">
                    <v-row dense>
                        <v-col cols="6" md="3">
                            <v-select dense outlined :items="meta.tipos_doc" hide-details="auto"
                                v-model="form.IdDocIdentidad" label="Tip. Doc">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.NroDocumento" label="N° Documento" clearable
                                append-outer-icon="mdi-account-search-outline" hide-details="auto"
                                @click:append-outer="fetchPostulante()" v-on:keyup.enter="fetchPostulante()"
                                @click:clear="clearPostulante()" :error-messages="form.errors.get('NroDocumento')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.ApellidoPaterno" label="Apellido Paterno" clearable
                                hide-details="auto" :error-messages="form.errors.get('ApellidoPaterno')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.ApellidoMaterno" label="Apellido Materno" clearable
                                hide-details="auto" :error-messages="form.errors.get('ApellidoMaterno')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.Nombres" label="Nombres" clearable
                                hide-details="auto" :error-messages="form.errors.get('Nombres')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-select dense outlined :items="meta.sexos" v-model="form.IdTipoSexo" label="Sexo*"
                                hide-details="auto" :error="form.errors.has('IdTipoSexo')"
                                :error-messages="form.errors.get('IdTipoSexo')">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.FechaNacimiento" type="date" label="Fecha Nacimiento"
                                clearable hide-details="auto" :error-messages="form.errors.get('FechaNacimiento')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.Edad" label="Edad(Años)*" clearable
                                hide-details="auto" :error-messages="form.errors.get('Edad')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-select dense outlined v-model="form.IdEstadoCivil" :items="meta.estados_civil"
                                label="Estado Civil" hide-details="auto" :error-messages="form.errors.get('IdEstadoCivil')"
                                :readonly="readonly">
                            </v-select>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-autocomplete dense outlined v-model="form.IdTipoOcupacion" :items="meta.ocupaciones"
                                label="Ocupación" hide-details="auto" :readonly="readonly"
                                :error-messages="form.errors.get('IdTipoOcupacion')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-text-field dense outlined v-model="form.Telefono" label="Telefono*" clearable
                                hide-details="auto" :error-messages="form.errors.get('Telefono')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="3">
                            <v-autocomplete dense outlined v-model="form.IdEtnia" :items="meta.etnias" label="Etnia*"
                                hide-details="auto" :readonly="readonly" :error-messages="form.errors.get('IdEtnia')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" md="12">
                            <v-text-field dense outlined v-model="form.Email" label="Email*" clearable hide-details="auto"
                                :error-messages="form.errors.get('Email')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-autocomplete :items="meta.departamentos" v-model="form.IdDepartamentoDomicilio" dense
                                outlined label="Departamento" hide-details="auto"
                                :error-messages="form.errors.get('IdDepartamento')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-autocomplete :items="meta.provincias" v-model="form.IdProvinciaDomicilio" dense outlined
                                label="Provincia" hide-details="auto"
                                :error-messages="form.errors.get('IdProvinciaDomicilio')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-autocomplete :items="meta.distritos" v-model="form.IdDistritoDomicilio" dense outlined
                                label="Distrito" hide-details="auto"
                                :error-messages="form.errors.get('IdDistritoDomicilio')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-autocomplete :items="meta.centrosPoblados" v-model="form.IdCentroPobladoDomicilio" dense
                                outlined label="Centro Poblado" hide-details="auto"
                                :error-messages="form.errors.get('IdCentroPobladoDomicilio')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined v-model="form.DireccionDomicilio" label="Dirección domicilio"
                                clearable hide-details="auto" :error-messages="form.errors.get('DireccionDomicilio')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="12">
                            <v-textarea dense outlined v-model="form.otros" label="Otros" clearable hide-details="auto"
                                rows="2" :error-messages="form.errors.get('otros')">
                            </v-textarea>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="5" md="4">
                    <ViajesForm></ViajesForm>
                    <v-data-table dense :headers="viajesHeader" :items="form.viajes" class="elevation-1" disable-sort
                        disable-pagination disable-filtering hide-default-footer>
                        <template v-slot:[`item.action`]="{ item, index }">
                            <v-btn icon small title="Eliminar" @click="removeTable(item, index)">
                                <v-icon small>mdi-close</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                    <small class="error--text" v-if="form.errors.has('tables')" v-html="form.errors.get('tables')">
                    </small>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ViajesForm from "./ViajesForm.vue";
import { mapActions } from "vuex";
export default {
    components: {
        ViajesForm
    },
    props: {
        idOrden: { type: Number / String, default: null, },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        meta: [],
        form: new Form({
            id: null,
            IdDocIdentidad: null,

            postulante_id: null,
            Edad: null,
            ApellidoPaterno: null,
            ApellidoMaterno: null,
            Nombres: null,
            FechaNacimiento: null,
            NumDocIdentidad: null,
            Telefono: null,
            IdTipoSexo: null,
            IdProcendencia: null,
            IdGradoInstruccion: null,
            IdEstadoCivil: null,
            IdTipoOcupacion: null,
            IdPaisDomicilio: null,
            IdDepartamentoDomicilio: null,
            IdProvinciaDomicilio: null,
            IdDistritoDomicilio: null,
            IdCentroPobladoDomicilio: null,
            DireccionDomicilio: null,
            IdEtnia: null,
            otros: null,
            viajes: []
        }),
        viajesHeader: [
            { value: "lugar", text: "Lugar" },
            { value: "valorPermanencia", text: "Duracion", width: "2rem" },
            { value: "permanencia", text: "permanencia" },
            { value: "fechaViaje", text: "Fecha" },
            { value: "action", text: "", width: "2rem" },
        ]
    }),
    mounted() {
        this.geMeta();
    },
    methods: {
        closeForm() {
            this.$emit("close");
        },
        ...mapActions({
            fetchBSCommon: "bs/config/FETCH_TO_COMMON",
        }),
        openForm(action = 'create', item = null) {
            this.action = action;
            this.item = item;
            this.dialog = true;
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
                const { data } = await this.fetchBSCommon(params);
                this.form.fillForce(data);
                this.form.Edad = data.Edad;
                await this.$nextTick();
                await this.getProvincias();
                await this.getDistritos();
                await this.getCentrosPoblados();
                console.log(data);
            } catch (error) {
                console.log(error);
            }

        },
        async getProvincias() {
            try {
                if (!this.form.IdDepartamentoDomicilio) return;
                const params = {
                    service: "getProvincias",
                    IdDepartamento: this.form.IdDepartamentoDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.provincias = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async getDistritos() {
            try {
                if (!this.form.IdProvinciaDomicilio) return;
                const params = {
                    service: "getDistritos",
                    IdProvincia: this.form.IdProvinciaDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.distritos = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async getCentrosPoblados() {
            try {
                if (!this.form.IdDistritoDomicilio) return;
                const params = {
                    service: "getCentrosPoblados",
                    IdDistrito: this.form.IdDistritoDomicilio,
                };
                let { data } = await axios.get(`/common`, { params });
                this.meta.centrosPoblados = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async find() {
            try {
                if (!this.idOrden) return;
                let { data } = await axios.get(`/bancosangre/`, { params });
                this.meta.centrosPoblados = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        clearPostulante() {

        },
    }
}
</script>

<style></style>

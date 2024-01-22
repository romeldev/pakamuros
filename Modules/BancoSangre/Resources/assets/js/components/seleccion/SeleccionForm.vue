<template>
    <v-dialog v-model="dialog" scrollable persistent :fullscreen="fullscreen" width="80rem">
        <v-card>
            <v-btn elevation="0" x-small @click="closeForm()" :disabled="form.busy" color="error" title="Cerrar" fab
                absolute right>
                <v-icon color="white">mdi-close</v-icon>
            </v-btn>
            <v-card-title>
                <fieldset class="border-none">
                    <legend class="full-width">
                        <v-btn class="font-weight-bold font-custom control-label" small text readonly>
                            <v-icon left> mdi-format-list-checkbox </v-icon>
                            <strong> DATOS DE SELECCIÓN
                            </strong>
                        </v-btn>
                    </legend>
                    <v-row>
                        <v-col cols="4" md="2">
                            <v-text-field dense outlined type="date" label="Fecha" hide-details="auto"
                                :max="form.FechaSolicitud" v-model="form.FechaSolicitud"
                                :error-messages="form.errors.get('FechaSolicitud')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="4" md="2">
                            <v-text-field dense outlined type="time" v-model="form.HoraSolicitud" label="Hora"
                                hide-details="auto" :error-messages="form.errors.get('HoraSolicitud')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="4" md="2">
                            <v-select v-model="form.TipoDonanteId" :items="meta.tipos_donante" dense outlined
                                label="Tipo Donante" hide-details="auto" :error="form.errors.has('TipoDonanteId')"
                                :error-messages="form.errors.get('TipoDonanteId')" :readonly="readonly"
                                @change="clearPaciente()">
                            </v-select>
                        </v-col>
                        <v-col cols="4" md="2">
                            <v-text-field dense outlined disabled v-model="form.CodigoPostulante" label="Codigo Postulante"
                                hide-details="auto" :error-messages="form.errors.get('CodigoPostulante')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="4" md="2">
                            <v-text-field dense outlined disabled v-model="form.CodigoDonante" label="Codigo Donante"
                                hide-details="auto" :error-messages="form.errors.get('CodigoDonante')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6" v-if="req_paciente">
                            <v-text-field dense outlined hide-details="auto" v-model="form.pacienteGalenhos"
                                label="Paciente" append-icon="mdi-account-search-outline" clearable
                                :error-messages="form.errors.get('IdPacienteGalenhos')" clear-icon="mdi-close-circle"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </fieldset>
            </v-card-title>
            <v-card-title class="pt-1">
                <v-tabs v-model="tab" dense next-icon="mdi-arrow-right-bold-box-outline"
                    prev-icon="mdi-arrow-left-bold-box-outline" show-arrows>
                    <v-tab href="#tab-1">
                        <v-icon left> mdi-card-account-details-outline </v-icon>
                        DATOS PERSONALES
                    </v-tab>
                    <v-tab href="#tab-2" :disabled="!show.labo">
                        <v-icon left> mdi-biohazard </v-icon>
                        PRUEBAS PRE-DONANCIÓN
                    </v-tab>
                </v-tabs>
            </v-card-title>
            <v-card-text>
                <v-tabs-items v-model="tab">
                    <v-tab-item value="tab-1">
                        <PostulanteForm ref="postulanteRef" :idSolicitud="form.id" v-model="form.PostulanteId" />
                    </v-tab-item>
                    <v-tab-item value="tab-2">
                        <ExamenPreDonacion v-if="show.labo" ref="examenLabRef" :idSolicitud="form.id" v-model="form.ExamenPreDonacionId" />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="success" @click="save()" v-if="altered"> GUARDAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        fullscreen: { type: Boolean, default: false, },
        readonly: { type: Boolean, default: false, },
    },
    components: {
        PostulanteForm: () => import("./form/PostulanteForm.vue"),
        ExamenPreDonacion: () => import("./form/ExamenPreDonacion.vue"),
    },
    data: () => ({
        title: "SELECCIÓN DEL DONANTE",
        icon: "mdi-clipboard-list",
        tab: 'tab-1',
        action: "create",
        url: "/bancosangre/donacion/seleccion",
        dialog: false,
        meta: [],
        original: null,
        form: new Form({
            id: null,
            PostulanteId: null,
            FechaSolicitud: Moment().format("YYYY-MM-DD"),
            HoraSolicitud: Moment().format("HH:mm"),
            CodigoPostulante: null,
            CodigoDonante: null,
            EstadoExamenFisicoId: null,
            ObserExamenFisicoId: null,
            PrecalificacionId: null,
            TipoDonanteId: null,
            CalificaDonanteId: null,
            EspecialistaExtrevId: null,
            EspecialistaValidadorId: null,
            IdPacienteGalenhos: null,
            Diferido: false,
            MotivoDiferido: null,
            //
            ExamenPreDonacionId: null,
        })
    }),
    computed: {
        req_paciente() {
            if (!(this.meta.tipos_donante && this.form.TipoDonanteId)) return false;
            return this.meta.tipos_donante.find((x) => x.value == this.form.TipoDonanteId)?.req_paciente || false;
        },
        altered() {
            // return !_.isEqual(this.form.data(), this.original);
            return this.original != JSON.stringify(this.form.data());
        },
        show() {
            return {
                labo: this.isNotNull(this.form.PostulanteId) && this.isNotNull(this.form.id),
            }
        }
    },
    watch: {
        "form.id": {
            handler(val) {
                this.find();
            },
            deep: true
        },
    },
    created() {
        this.original = JSON.stringify(this.form.data());
        this.geMeta();
    },
    methods: {
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.$refs.postulanteRef?.clearForm();
            this.tab = 'tab-1';
        },
        clearPaciente() {
            this.form.IdPacienteGalenhos = null;
        },
        closeForm() {
            this.clearForm();
            this.$emit("close");
            this.dialog = false;
        },
        openForm(action = 'create', item = null) {
            this.action = action;
            if (item) {
                this.form.fill(item);
            }
            this.dialog = true;
        },
        async find() {
            if (!this.form.id) return;
            try {
                let { data } = await this.form.get(`${this.url}/${this.form.id}`);
                this.form.fill(data);
                this.original = JSON.stringify(this.form.data());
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
                let { data } = await FETCH['COMMON_V2']('/bancosangre/common', 'getMetaSeleccion', fallback);
                this.meta = data;
                this.loaded = true;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
        async save() {
            try {
                this.form.busy = true;
                let url = '/bancosangre/donacion/seleccion';
                let method = this.action == 'create' ? 'post' : this.action == 'edit';
                if (method == 'put') {
                    url += `/${this.form.Id}`;
                }
                let { data } = await this.form.submit(method, url);
                this.form.fill(data);
                this.original = JSON.stringify(this.form.data());
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
    }
}
</script>

<style></style>

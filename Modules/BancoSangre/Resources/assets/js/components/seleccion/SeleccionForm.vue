<template>
    <div>
        <!-- <v-toolbar dense class="fixed-bar" elevation="0">
            <v-btn small class="mr-2" @click="back()" :loading="form.busy" text color="error">
                <v-icon left color="error" class="mr-1">
                    mdi-arrow-left-bold-box-outline
                </v-icon>
                <strong>Atrás</strong>
            </v-btn>
        </v-toolbar> -->
        <v-card elevation="0">
            <v-card-title>
                <v-icon left>mdi-hand-coin</v-icon>
                SELECCIÓN DE DONANTE
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="back()" :loading="form.busy">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <v-icon size="20" left>mdi-form-select</v-icon>
                                <b>DATOS DE SELECCIÓN</b>
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="6" sm="4" md="3">
                                        <v-text-field dense outlined type="date" label="Fecha" hide-details="auto"
                                            :max="form.FechaSolicitud" v-model="form.FechaSolicitud" :clearable="!readonly"
                                            :error-messages="form.errors.get('FechaSolicitud')" :readonly="readonly">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="6" sm="4" md="3">
                                        <v-text-field dense outlined type="time" v-model="form.HoraSolicitud" label="Hora" :clearable="!readonly"
                                            hide-details="auto" :error-messages="form.errors.get('HoraSolicitud')" :readonly="readonly">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="12" sm="4" md="3">
                                        <v-select v-model="form.TipoDonanteId" :items="meta.tipos_donante" dense outlined
                                            label="Tipo Donante" hide-details="auto" :error="form.errors.has('TipoDonanteId')"
                                            :error-messages="form.errors.get('TipoDonanteId')" :readonly="readonly" :clearable="!readonly"
                                            @change="clearPaciente()">
                                        </v-select>
                                    </v-col>
                                    <v-col cols="6" sm="4" md="3">
                                        <v-text-field dense outlined disabled v-model="form.CodigoPostulante" label="Codigo Postulante"
                                            hide-details="auto" :error-messages="form.errors.get('CodigoPostulante')">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="6" sm="4" md="3">
                                        <v-text-field dense outlined disabled v-model="form.CodigoDonante" label="Codigo Donante"
                                            hide-details="auto" :error-messages="form.errors.get('CodigoDonante')">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="12" sm="4" md="6" v-if="req_paciente">
                                        <v-text-field dense outlined hide-details="auto" v-model="form.PacienteGalenhos"
                                            label="Paciente" append-icon="mdi-account-search-outline" :clearable="!readonly"
                                            :error-messages="form.errors.get('IdPacienteGalenhos')" clear-icon="mdi-close-circle"
                                            :readonly="readonly" @click:append="$refs.don_mdl_pac.openModal()"
                                            @click:clear="clearPaciente()" v-on:keyup.enter="$refs.don_mdl_pac.openModal()">
                                        </v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <v-tabs v-model="tab" dense next-icon="mdi-arrow-right-bold-box-outline"
                            prev-icon="mdi-arrow-left-bold-box-outline" show-arrows class="elevation-2">
                            <v-tab href="#tab-1">
                                <v-icon left> mdi-card-account-details-outline </v-icon>
                                DATOS PERSONALES
                            </v-tab>
                            <v-tab href="#tab-2" :disabled="!show.labo || itemAltered">
                                <v-icon left> mdi-biohazard </v-icon>
                                PRUEBAS PRE-DONACIÓN
                            </v-tab>
                            <v-tab href="#tab-3" :disabled="!show.labo || itemAltered">
                                <v-icon left> mdi-heart-pulse </v-icon>
                                EXAMEN FÍSICO
                            </v-tab>
                            <v-tab href="#tab-4" :disabled="!show.cuestionario || itemAltered">
                                <v-icon left> mdi-order-bool-ascending-variant </v-icon>
                                CUESTIONARIO
                            </v-tab>
                            <v-tab href="#tab-5" :disabled="!show.cuestionario || itemAltered">
                                <v-icon left> mdi-checkbox-multiple-outline </v-icon>
                                PRECALIFICACIÓN
                            </v-tab>
                        </v-tabs>
                    </v-col>
                    <v-col cols="12">
                        <v-tabs-items v-model="tab" class="pa-n2 mt-n5" flat>
                            <v-tab-item value="tab-1">
                                <PostulanteForm eager ref="postulanteRef" :idSolicitud="form.id" v-model="form.PostulanteId"
                                    :action="(form.id && form.PostulanteId) ? 'update' : 'create'" />
                            </v-tab-item>
                            <v-tab-item value="tab-2">
                                <ExamenPreDonacion eager ref="examenLabRef" :idSolicitud="form.id"
                                    v-model="form.ExamenPreDonacionId" @submit="submitPreDonacion" />
                            </v-tab-item>
                            <v-tab-item value="tab-3">
                                <ExamenFisicoForm eager ref="examenFisicoRef" :idSolicitud="form.id" v-model="form.ExamenFisicoId"
                                    @submit="submitExamenFisico" />
                            </v-tab-item>
                            <v-tab-item value="tab-4">
                                <CuestionarioExaminadorForm eager ref="cuestionarioRef" :idSolicitud="form.id" />
                            </v-tab-item>
                            <v-tab-item value="tab-5">
                                <PrecalificacionForm eager ref="PrecalificacionRef" :idSolicitud="form.id"
                                    v-model="form.PreCalificacionDetalleId" @submit="submitPreCalificacion" />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                </v-row>
            </v-card-text>
            <c-modal-paciente ref="don_mdl_pac" @selected="cargarPaciente($event)"></c-modal-paciente>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" block large @click="saveItems()"> GUARDAR</v-btn>
            </v-card-actions>
        </v-card>
    </div>
</template>

<script>
export default {
    name: "SeleccionForm",
    props: {
        // fullscreen: { type: Boolean, default: false, },
        // readonly: { type: Boolean, default: false, },
        id: { type: Number / String, default: null, },
    },
    components: {
        PostulanteForm: () => import("./form/PostulanteForm.vue"),
        ExamenPreDonacion: () => import("./form/ExamenPreDonacion.vue"),
        ExamenFisicoForm: () => import("./form/ExamenFisicoForm.vue"),
        CuestionarioExaminadorForm: () => import("./form/CuestionarioExaminadorForm.vue"),
        PrecalificacionForm: () => import("./form/PrecalificacionForm.vue"),
    },
    data: () => ({
        prevRoute: null,
        title: "SELECCIÓN DEL DONANTE",
        icon: "mdi-clipboard-list",
        tab: 'tab-1',
        action: "create",
        url: "/bancosangre/donacion/seleccion",
        dialog: false,
        meta: [],
        original: null,
        itemAltered: false,
        form: new Form({
            id: null,
            PostulanteId: null,
            FechaSolicitud: Moment().format("YYYY-MM-DD"),
            HoraSolicitud: Moment().format("HH:mm"),
            CodigoPostulante: null,
            CodigoDonante: null,
            EstadoExamenFisicoId: null,
            // ObserExamenFisicoId: null,
            PrecalificacionId: null,
            TipoDonanteId: null,
            CalificaDonanteId: null,
            EspecialistaExtrevId: null,
            EspecialistaValidadorId: null,
            IdPacienteGalenhos: null,
            PacienteGalenhos: null,
            Diferido: false,
            MotivoDiferido: null,
            //
            ExamenPreDonacionId: null,
            ExamenFisicoId: null,
            PreCalificacionDetalleId: null,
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
                labo: this.isNotNull(this.form.PostulanteId) && this.isNotNull(this.form.id) && !this.form.busy,
                cuestionario: this.isNotNull(this.form.ExamenPreDonacionId) && !this.form.busy,
            }
        },
        readonly() {
            return false;
        },
        itemAlteredComp: {
            cache: false,
            get() {
                let value = this.$refs.postulanteRef?.altered
                    || this.$refs.examenLabRef?.altered
                    || this.$refs.examenFisicoRef?.altered
                    || this.$refs.cuestionarioRef?.altered
                    || this.$refs.PrecalificacionRef?.altered
                    || false;
                this.itemAltered = value;
                // console.log(this.itemAltered);
                return value;
            }
        },
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    created() {
        this.resetAltered();
        this.geMeta();
        this.form.id = this.id;
        this.find();
    },
    methods: {
        resetAltered() {
            this.original = JSON.stringify(this.form.data());
        },
        resetAlteredItem() {
            this.$refs.postulanteRef?.resetAltered();
            this.$refs.examenLabRef?.resetAltered();
            this.$refs.examenFisicoRef?.resetAltered();
            // this.$refs.cuestionarioRef?.resetAltered();
            this.$refs.PrecalificacionRef?.resetAltered();
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.$refs.postulanteRef?.clearForm();
            this.$refs.examenLabRef?.cleanForm();
            this.$refs.examenFisicoRef?.cleanForm();
            this.$refs.cuestionarioRef?.cleanForm();
            this.$refs.PrecalificacionRef?.cleanForm();
            this.tab = 'tab-1';
        },
        cargarPaciente(data) {
            this.form.IdPacienteGalenhos = data.IdPaciente;
            this.form.PacienteGalenhos = data.ApellidosNombres;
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
                await this.$nextTick();
                this.resetAltered();
                this.resetAlteredItem();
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
        async saveItems() {
            let tab = this.tab;
            switch (tab) {
                case 'tab-1':
                    if (this.$refs.postulanteRef.altered) {
                        await this.$refs.postulanteRef.save();
                    }
                    this.save();
                    break;
                case 'tab-2':
                    if (!this.$refs.examenLabRef.altered) return;
                    await this.$refs.examenLabRef.save();
                    break;
                case 'tab-3':
                    if (!this.$refs.examenFisicoRef.altered) return;
                    await this.$refs.examenFisicoRef.save();
                    break;
                case 'tab-4':
                    if (!this.$refs.cuestionarioRef.altered) return;
                    await this.$refs.cuestionarioRef.save();
                    break;
                case 'tab-5':
                    if (!this.$refs.PrecalificacionRef.altered) return;
                    await this.$refs.PrecalificacionRef.save();
                    break;
                default:
                    break;
            }
        },
        async save() {
            try {
                let url = '/bancosangre/donacion/seleccion';
                let method = this.action == 'create' ? 'post' : 'put';
                if (method == 'put') {
                    url += `/${this.form.id}`;
                }
                let { data } = await this.form.submit(method, url);
                this.form.fill(data);
                if (this.isNull(this.id)) {
                    this.$router.replace({ params: { id: this.form.id } });
                }
                this.resetAltered();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        submitExamenFisico(data) {
            this.form.EstadoExamenFisicoId = data.EstadoExamenFisicoId;
            this.resetAltered();
        },
        submitPreCalificacion(data) {
            this.form.PrecalificacionId = data.PrecalificacionId;
            this.resetAltered();
        },
        submitPreDonacion(data) {
            // this.form.ExamenPreDonacionId = data.ExamenPreDonacionId;
            this.form.ExamenFisicoId = data.ExamenFisicoId;
            this.resetAltered();
        },
        back() {
            this.prevRoute.name === null
                ? this.$router.push({ name: "bs.seleccion" })
                : this.$router.back();
        }
    }
}
</script>

<style scoped>
.fixed-bar {
    position: sticky;
    position: -webkit-sticky;
    /* for Safari */
    top: 64px;
    z-index: 2;
}
</style>


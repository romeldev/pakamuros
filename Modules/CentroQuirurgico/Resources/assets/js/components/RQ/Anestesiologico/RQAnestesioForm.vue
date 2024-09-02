<template>
    <v-dialog v-model="dialog" scrollable persistent max-width="90rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <span class="headline">
                    <v-icon left> {{ icon }} </v-icon> {{ title }}
                </span>
                <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuenta"
                    @handleItem="handleCuenta" :readonly="readonly || !isCreate" apiUrl="/cqx/common"
                    service="getAtenciones" :disableSelectFunction="(x) => x.IdEstadoCuenta != 1" :loading="form.busy"
                    :error="form.errors.has('IdCuenta')" :error-messages="form.errors.get('IdCuenta')"
                    @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
                </AtencionField>
                <v-spacer></v-spacer>
                <v-btn elevation="0" x-small @click="close()" :disabled="form.busy" color="error" title="Cerrar" fab
                    absolute right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <hr class="my-0" />
            <v-card-text class="mt-2">
                <v-row dense>
                    <v-col cols="12">
                        <DatosGenerales :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" md="6">
                        <Antecedentes :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" md="6" class="col-border-top">
                        <ExamenFisico :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" md="6" class="col-border-top">
                        <v-row dense>
                            <v-col cols="12">
                                <ExamenClinico :form="form" :readonly="readonly" />
                            </v-col>
                            <v-col cols="12">
                                <ProtesisDental :form="form" :readonly="readonly" />
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" md="6" class="col-border-top">
                        <ExamenLaboratorio :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" class="col-border-top">
                        <Riesgos :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" md="6" class="col-border-top">
                        <PlanAnestesico :form="form" :readonly="readonly" />
                    </v-col>
                    <v-col cols="12" md="6" class="col-border-top">
                        <Indicaciones :form="form" :readonly="readonly" />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn elevation="0" @click="submit" :disabled="form.busy" color="primary" text>
                    {{ text_btn }}
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Antecedentes from "../Components/Antecedentes.vue";
import ExamenFisico from "../Components/ExamenFisico.vue";
import DatosGenerales from "../Components/DatosGenerales.vue";
import ExamenLaboratorio from "../Components/ExamenLaboratorio.vue";
import ExamenClinico from "./ExamenClinico.vue";
import Riesgos from "./Riesgos.vue";
import Indicaciones from "../Components/Indicaciones.vue";
import PlanAnestesico from "./PlanAnestesico.vue";
import ProtesisDental from "./ProtesisDental.vue";
import { mapActions, mapState } from "vuex";
import moment from "moment";
export default {
    components: {
        Antecedentes,
        ExamenFisico,
        ExamenClinico,
        ExamenLaboratorio,
        DatosGenerales,
        Riesgos,
        Indicaciones,
        ProtesisDental,
        PlanAnestesico,
    },
    data: () => ({
        title: "FORMULARIO RIESGO ANESTESIOLÓGICO",
        dialog: false,
        action: "create",
        apiUrl: "/cqx/rq/anestesiologico",
        srv_id: null,
        meta: [],
        form: new Form({
            IdSeguimiento: null,
            IdTipo: 2,
            IdCuenta: null,
            CuentaInfo: null,
            CuentaColor: null,
            IdPaciente: null,
            IdEspecialidadMed: null,
            IdEspecialidadQX: null,
            IdDiagnostico: null,
            Diagnostico: null,
            IdProcedimiento: null,
            Procedimiento: null,
            DescripcionEKG: null,
            IdTipoRiesgo: null,
            Apto: false,
            Indicaciones: [''],
            Antecedentes: {
                Quirurgicos: null,
                Patologicos: null,
                Obstetricos: null,
                Alergicos: null,
                Familiares: null,
                Otros: null,
            },
            Clinico: {
                AperturaBucal: false,
                ProfusionMandibular: null,
                DistanciaTiromentoniana: false,
                Retrognatia: false,
                MovilidadCervical: false,
                Mallampati: null,
            },
            EF: {
                General: null,
                Cardiovascular: null,
                Neurologico: null,
                Locomotor: null,
                Respiratorio: null,
                Abdomen: null,
                Genitourinario: null,
                Otros: null,
            },
            Laboratorio: {
                Hemoglobina: null,
                Hematocrito: null,
                Plaquetas: null,
                GrupoSanguineo: null,
                FactorRH: null,
                TiempoProtrombina: null,
                TiempoTromboplastina: null,
                INR: null,
                Glucosa: null,
                Urea: null,
                Creatinina: null,
                Sodio: null,
                Potasio: null,
                Cloro: null,
                VIH: null,
                HepatitisB: null,
                Sifilis: null,
                Otros: null,
            },
        }),
    }),
    computed: {
        readonly() {
            return this.action === "read";
        },
        isCreate() {
            return this.action === "create";
        },
        icon() {
            return this.action === "create" ? "mdi-file-plus" : "mdi-pencil";
        },
        text_btn() {
            switch (this.action) {
                case "create":
                    return "Crear";
                case "edit":
                    return "Editar";
                case "delete":
                    return "Eliminar";
                default:
                    return "Guardar";
            }
        },
    },
    mounted() {
        // this.getMeta();
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        open(action = "create", data) {
            this.form.IdAlmacen = this.idFarmVentaDefault;
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                this.find(data.IdSeguimiento);
            }
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async submit() {
            try {
                if (
                    this.action === "delete" &&
                    !confirm("¿Está seguro de eliminar este registro?")
                )
                    return;
                if (this.action === "create") {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "delete") {
                    let { data } = await this.form.delete(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                }
                this.$toast("success", "Operación realizada con éxito");
                this.close();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async find(id) {
            try {
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        // async getMeta() {
        //   try {
        //     let params = { service: "metaRQCardio" };
        //     let { data } = await axios.get("/cqx/common", { params });
        //   } catch (error) {
        //     this.$toast2("error", error);
        //   }
        // },
        async handleCuenta(data) {
            this.form.IdCuenta = data.IdCuenta;
            this.form.CuentaInfo = data.CuentaInfo;
            this.form.CuentaColor = data.CuentaColor;
            this.form.IdPaciente = data.IdPaciente;
            this.form.IdEspecialidadMed = data.IdEspecialidadActual || data.IdEspecialidadIngreso;
            this.form.Antecedentes.Quirurgicos = data.Antecedentes.Quirurgicos;
            this.form.Antecedentes.Patologicos = data.Antecedentes.Patologicos;
            this.form.Antecedentes.Obstetricos = data.Antecedentes.Obstetricos;
            this.form.Antecedentes.Alergicos = data.Antecedentes.Alergicos;
            this.form.Antecedentes.Familiares = data.Antecedentes.Familiares;
            this.form.Antecedentes.Otros = data.Antecedentes.Otros;
            this.form.EF.General = data.EF.General;
            this.form.EF.Cardiovascular = data.EF.Cardiovascular;
            this.form.EF.Neurologico = data.EF.Neurologico;
            this.form.EF.Locomotor = data.EF.Locomotor;
            this.form.EF.Respiratorio = data.EF.Respiratorio;
            this.form.EF.Abdomen = data.EF.Abdomen;
            this.form.EF.Genitourinario = data.EF.Genitourinario;
            this.form.EF.Otros = data.EF.Otros;
            this.form.Laboratorio.Hemoglobina = data.Laboratorio.Hemoglobina ?? null;
            this.form.Laboratorio.Hematocrito = data.Laboratorio.Hematocrito ?? null;
            this.form.Laboratorio.Plaquetas = data.Laboratorio.Plaquetas ?? null;
            this.form.Laboratorio.GrupoSanguineo = data.Laboratorio.GrupoSanguineo ?? null;;
            this.form.Laboratorio.FactorRH = data.Laboratorio.FactorRH ?? null;
            this.form.Laboratorio.TiempoProtrombina = data.Laboratorio.TiempoProtrombina ?? null;;
            this.form.Laboratorio.TiempoTromboplastina = data.Laboratorio.TiempoTromboplastina ?? null;;
            this.form.Laboratorio.INR = data.Laboratorio.INR ?? null;
            this.form.Laboratorio.Glucosa = data.Laboratorio.Glucosa ?? null;
            this.form.Laboratorio.Urea = data.Laboratorio.Urea ?? null;
            this.form.Laboratorio.Creatinina = data.Laboratorio.Creatinina ?? null;
            this.form.Laboratorio.Sodio = data.Laboratorio.Sodio ?? null;
            this.form.Laboratorio.Potasio = data.Laboratorio.Potasio ?? null;
            this.form.Laboratorio.Cloro = data.Laboratorio.Cloro ?? null;
            this.form.Laboratorio.VIH = data.Laboratorio.VIH ?? null;
            this.form.Laboratorio.HepatitisB = data.Laboratorio.HepatitisB ?? null;
            this.form.Laboratorio.Sifilis = data.Laboratorio.Sifilis ?? null;
            this.form.Laboratorio.Otros = data.Laboratorio.Otros ?? null;
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.atencionFieldRef.searched) return;
            this.clearCuenta();
            this.form.busy = true;
            await this.$refs.atencionFieldRef.search();
            this.form.busy = false;
        },
        async clearCuenta() { },
    },
};
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl {
    margin-top: 0px !important;
    padding-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
    margin-top: 0px !important;
}
</style>

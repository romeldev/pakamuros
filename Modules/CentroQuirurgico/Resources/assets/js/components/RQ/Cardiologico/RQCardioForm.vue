<template>
    <CDataForm dialogWidth="80rem" :title="title" :icon="icon" :loading="form.busy" :saving="form.busy"
        :showReqMssg="false" :dialog="dialog" :action="action" @click:close="close()" @click:submit="submit"
        :fullscreen="$vuetify.breakpoint.smAndDown">
        <template v-slot:body>
            <v-row dense>
                <v-col cols="12" md="4">
                    <v-autocomplete dense outlined rows="1" label="ESPECIALIDAD QUIRÚRGICA"
                        v-model="form.IdEspecialidad" hide-details="auto" :error="form.errors.has('IdEspecialidad')"
                        :error-messages="form.errors.get('IdEspecialidad')" :readonly="readonly">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete dense outlined rows="1" label="DIAGNOSTICO PRE SOP" v-model="form.IdDiagnostico"
                        hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                        :error-messages="form.errors.get('IdDiagnostico')" :readonly="readonly">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete dense outlined rows="1" label="CIRUGÍA PROPUESTA" v-model="form.IdProcedimiento"
                        hide-details="auto" :error="form.errors.has('IdProcedimiento')"
                        :error-messages="form.errors.get('IdProcedimiento')" :readonly="readonly">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="6">
                    <Antecedentes :form="form" :readonly="readonly" />
                </v-col>
                <v-col cols="12" md="6" class="col-border-top">
                    <ExamenFisico :form="form" :readonly="readonly" />
                </v-col>
                <v-col cols="12" class="col-border-top">
                    <DescripcionEKG :form="form" :readonly="readonly" />
                </v-col>
                <v-col cols="12" class="col-border-top">
                    <ExamenLaboratorio :form="form" :readonly="readonly" />
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import Antecedentes from '../Antecedentes.vue'
import ExamenFisico from '../ExamenFisico.vue'
import ExamenLaboratorio from '../ExamenLaboratorio.vue'
import DescripcionEKG from './DescripcionEKG.vue'
import { mapActions, mapState } from "vuex";
import moment from "moment";
export default {
    components: {
        Antecedentes,
        ExamenFisico,
        DescripcionEKG,
        ExamenLaboratorio,
    },
    data: () => ({
        tab: 'tab-1',
        title: "FORMULARIO RIESGO CARDIOLOGICO",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/venta",
        srv_id: null,
        meta: [],
        form: new Form({
            IdCuenta: null,
            IdPaciente: null,
            IdEspecialidad: null,
            IdDiagnostico: null,
            IdProcedimiento: null,
            DescripcionEKG: null,
            Antecedentes: {
                Quirurgicos: null,
                Patologicos: null,
                Obstetricos: null,
                Alergicos: null,
                Familiares: null,
                Otros: null,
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
            }
        }),
    }),
    computed: {
        readonly() {
            return this.action === 'read';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
    },
    mounted() {
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        open(action = 'create', data) {
            this.form.IdAlmacen = this.idFarmVentaDefault;
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                if (data.EsPreventa) {
                    this.findPreventa(data.IdPreVenta);
                }
                else {
                    this.findVenta(data.MovNumero);
                }
            }
        },
        close() {
            this.clear();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                if (this.action === 'create') {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data, this.action);
                } else if (this.action === 'delete') {
                    let { data } = await this.form.delete(this.apiUrl + '/' + this.form.MovNumero);
                    this.$emit("event:success", data, this.action);
                } else if (this.action === 'edit') {
                    let { data } = await this.form.put('/farmacia/preventa/' + this.form.IdPreVenta);
                    this.$emit("event:success", data, this.action);
                }
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
            }
        },
    },
}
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

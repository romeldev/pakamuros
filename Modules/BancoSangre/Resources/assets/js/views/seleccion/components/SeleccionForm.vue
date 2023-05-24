<template>
    <CResourceFormV2 :icon="icon" :title="title" :dialogWidth="dialogWidth" :loading="loading" :saving="saving"
        :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">
        <template v-slot:titleappend>
            <v-card elevation="0">
                <v-tabs v-model="tab" dense next-icon="mdi-arrow-right-bold-box-outline"
                    prev-icon="mdi-arrow-left-bold-box-outline" show-arrows>
                    <v-tab>DATOS PERSONALES</v-tab>
                    <v-tab :disabled="disableExamenTab">PRUEBAS PRE-DONACIÓN</v-tab>
                    <v-tab :disabled="disableExamenTab">EXAMEN FISICO</v-tab>
                    <v-tab :disabled="disableProtSelTab">CUESTIONARIO</v-tab>
                    <v-tab :disabled="disableProtSelTab">PRECALIFICACION</v-tab>
                </v-tabs>
            </v-card>
        </template>
        <template v-slot:body>
            <FormItemPostulante :apiResource="`${apiResource}/seleccion`" @submited="preSubmit" ref="frmItemPost"
                :item="item" :action="action" v-show="tab == 0"></FormItemPostulante>
            <FormItemExamenLab :apiResource="`${apiResource}/examen-pre-donacion`" @submited="preSubmit"
                ref="frmItemExamPreDon" v-show="tab == 1"></FormItemExamenLab>
            <FormItemExamenFisico :apiResource="`${apiResource}/examenfisico`" @submited="preSubmit" ref="frmItemExamFis"
                v-show="tab == 2"></FormItemExamenFisico>
            <FormItemCuestExam :apiResource="`${apiResource}/cuestionario`" @submited="preSubmit" ref="frmItemCuestionario"
                v-show="tab == 3"></FormItemCuestExam>
            <FormItemPrecalificacion :apiResource="`${apiResource}/precalificacion`" @submited="preSubmit"
                ref="frmItemPrecal" v-show="tab == 4"></FormItemPrecalificacion>
        </template>
    </CResourceFormV2>
</template>
<script>
import FormItemPostulante from "./FormItemPostulante.vue";
import FormItemExamenLab from './FormItemExamenLab.vue';
import FormItemExamenFisico from "./FormItemExamenFisico.vue";
import FormItemCuestExam from "./FormItemCuestExam.vue";
import FormItemPrecalificacion from "./FormItemPrecalificacion.vue";
import { mapState } from "vuex";
export default {
    props: { apiResource: { type: String } },
    components: {
        FormItemPostulante,
        FormItemExamenFisico,
        FormItemCuestExam,
        FormItemPrecalificacion,
        FormItemExamenLab,
    },
    data: () => ({
        icon: "mdi-clipboard-list",
        title: "SELECCIÓN DEL DONANTE",
        dialog: false,
        dialogWidth: "60rem",
        metaService: "getMetaCRUDDonacion", //si es null no hace request
        meta: [],
        loading: false,
        saving: false,
        item: null,
        action: "create",
        tab: 0,
        references: [
            "frmItemPost",
            "frmItemExamPreDon",
            "frmItemExamFis",
            "frmItemCuestionario",
            "frmItemPrecal",
        ],
    }),
    computed: {
        ...mapState({
            form: (state) => state.bs.seleccion.postulanteForm,
        }),
        disableExamenTab() {
            return !this.item;
        },
        disableProtSelTab() {
            let is_approved = false;
            if (this.item) {
                if (this.item.estadoexamenfisico_id == 2) {
                    is_approved = true;
                }
            }
            return this.action == "create" || !is_approved;
        },
    },
    watch: {
        tab(val, Old) {
            this.$nextTick(() => {
                const child = this.$refs[this.references[this.tab]];
                child.openForm({ action: this.action, item: this.item });
                if (child) {
                }
            });
        },
    },
    methods: {
        print(val) {
            console.log(val);
        },
        closeForm() {
            this.dialog = false;
            this.item = null;
            this.$refs.frmItemPost.cleanForm();
            this.tab = 0;
            /*this.form.clear();
            this.form.reset();
            this.postulante.clear();
            this.postulante.reset();*/
        },
        async openForm(data) {
            this.dialog = true;
            this.action = data.action;
            this.item = await this.find(data.item?.id);
            if (data.tab) {
                this.tab = data.tab;
            }
            await this.$nextTick();
            this.$refs[this.references[this.tab]].openForm(data);
        },
        async submit(data) {
            this.saving = true;
            let val = await this.$refs[this.references[this.tab]].submit();
            this.saving = false;
        },
        preSubmit(data) {
            this.item = data;
            this.action = 'edit';
            this.$emit("submited");
        },
        async find(id) {
            if (!id) return;
            try {
                const { data } = await axios.get(`/${this.apiResource}/seleccion/${id}`);
                this.item = data;
                return data;
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            }
        }
    },
};
</script>

<style></style>

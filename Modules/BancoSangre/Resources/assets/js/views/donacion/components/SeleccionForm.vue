<template>
  <c-resource-form
    :icon="icon"
    :title="title"
    :dialogWidth="dialogWidth"
    :loading="loading"
    :saving="saving"
    :dialog="dialog"
    :action="action"
    @click-close="closeForm()"
    @click-submit="submit"
  >
    <template v-slot:titleappend>
      <v-card elevation="0">
        <v-tabs
          v-model="tab"
          dense
          next-icon="mdi-arrow-right-bold-box-outline"
          prev-icon="mdi-arrow-left-bold-box-outline"
          show-arrows
        >
          <v-tab>DATOS PERSONALES</v-tab>
          <v-tab :disabled="disableExamenTab">EXAMEN LABORATORIO</v-tab>
          <v-tab :disabled="disableExamenTab">EXAMEN FISICO</v-tab>
          <v-tab :disabled="disableProtSelTab">EXAMINADOR</v-tab>
          <v-tab :disabled="disableProtSelTab">ENTREVISTADOR</v-tab>
          <v-tab :disabled="disableProtSelTab">PRECALIFICACION</v-tab>
        </v-tabs>
      </v-card>
    </template>
    <template v-slot:body>
      <form-item-postulante
        :apiResource="`${apiResource}/seleccion`"
        @submited="preSubmit"
        ref="frmItemPost"
        :item="item"
        :action="action"
        v-show="tab == 0"
      ></form-item-postulante>
      <form-item-examen-lab
        :apiResource="`${apiResource}/examenfisico`"
        @submited="preSubmit"
        ref="frmItemExamLab"
        v-show="tab == 1"
      ></form-item-examen-lab>
      <form-item-examen-fisico
        :apiResource="`${apiResource}/examenfisico`"
        @submited="preSubmit"
        ref="frmItemExamFis"
        v-show="tab == 2"
      ></form-item-examen-fisico>
      <form-item-cuest-exam
        :apiResource="`${apiResource}/protocolo/part-3`"
        @submited="preSubmit"
        ref="frmItemProtSel"
        v-show="tab == 3"
      ></form-item-cuest-exam>
      <form-item-cuest-entrev
        :apiResource="`${apiResource}/protocolo/part-4`"
        @submited="preSubmit"
        ref="frmItemCuestEntre"
        v-show="tab == 4"
      ></form-item-cuest-entrev>
      <form-item-precalificacion
        :apiResource="`${apiResource}/precalificacion`"
        @submited="preSubmit"
        ref="frmItemPrecal"
        v-show="tab == 5"
      ></form-item-precalificacion>
    </template>
  </c-resource-form>
</template>
<script>
import FormItemExamenFisico from "./FormItemExamenFisico.vue";
import FormItemPostulante from "./FormItemPostulante.vue";
import FormItemCuestExam from "./FormItemCuestExam.vue";
import FormItemCuestEntrev from "./FormItemCuestEntrev.vue";
import FormItemPrecalificacion from "./FormItemPrecalificacion.vue";
import FormItemExamenLab from './FormItemExamenLab.vue';
export default {
  props: { apiResource: { type: String } },
  components: {
    FormItemPostulante,
    FormItemExamenFisico,
    FormItemCuestExam,
    FormItemCuestEntrev,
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
      "frmItemExamLab",
      "frmItemExamFis",
      "frmItemProtSel",
      "frmItemCuestEntre",
      "frmItemPrecal",
    ],
  }),
  computed: {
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
      /*this.form.clear();
      this.form.reset();*/
      this.dialog = true;
      this.action = data.action;
      this.item = data.item;
      if (data.tab) {
        this.tab = data.tab;
      }
      await this.$nextTick();
      this.$refs[this.references[this.tab]].openForm(data);
    },
    async submit(data) {
      this.saving = true;
      console.log(this.references[this.tab], this.tab)
      let val = await this.$refs[this.references[this.tab]].submit();
      this.saving = false;
    },
    preSubmit(data) {
      this.item = data;
      this.action = 'edit';
      this.$emit("submited");
    },
  },
};
</script>

<style>
</style>

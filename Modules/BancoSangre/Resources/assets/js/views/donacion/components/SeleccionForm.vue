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
      <v-tabs fixed-tabs v-model="tab" dense>
        <v-tab>DATOS PERSONALES</v-tab>
        <v-tab :disabled="disableExamenTab">EXAMEN FISICO</v-tab>
      </v-tabs>
    </template>
    <template v-slot:body>
      <form-item-postulante
        :apiResource="`${apiResource}/seleccion`"
        @submited="$emit('submited')"
        ref="frmItemPost"
        :item="item"
        :action="action"
        v-show="tab == 0"
      ></form-item-postulante>
      <form-item-examen-fisico
        :apiResource="`${apiResource}/examenfisico`"
        @submited="$emit('submited')"
        ref="frmItemExamFis"
        v-show="tab == 1"
      ></form-item-examen-fisico>
    </template>
  </c-resource-form>
</template>
<script>
import FormItemExamenFisico from "./FormItemExamenFisico.vue";
import FormItemPostulante from "./FormItemPostulante.vue";
import viajesform from "./ViajeForm.vue";
export default {
  props: { apiResource: { type: String } },
  components: { viajesform, FormItemPostulante, FormItemExamenFisico },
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
    references: ["frmItemPost", "frmItemExamFis"],
  }),
  computed: {
    disableExamenTab() {
      return this.action == "create";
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
      await this.$nextTick();
      this.$refs[this.references[this.tab]].openForm(data);
    },
    async submit(data) {
      this.saving = true;
      let val = await this.$refs[this.references[this.tab]].submit();
      this.saving = false;
    },
  },
};
</script>

<style>
</style>

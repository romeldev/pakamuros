<template>
  <v-dialog
    v-model="dialog"
    width="800"
    scrollable
    persistent
    :fullscreen="$vuetify.breakpoint.smAndDown"
  >
    <v-card :loading="loading">
      <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
          <v-spacer></v-spacer>
          <v-btn dark fab x-small color="error" @click="close()">
              <v-icon >mdi-close</v-icon>
          </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3" ref="form">
        <v-row>
          <v-col cols="12">
            <v-text-field
            v-model="form.Descripcion"
            label="Tipo"
            hide-details="auto"
            :error="form.errors.has('Descripcion')"
            :error-messages="form.errors.get('Descripcion')"
            dense outlined
            >
            </v-text-field>
          </v-col>
          <v-col cols="8" sm="8" md="8">
            <v-text-field
            v-model="form.Abreviatura"
            label="Abreviatura"
            :error="form.errors.has('Abreviatura')"
            :error-messages="form.errors.get('Abreviatura')"
            hide-details="auto"
            dense
            outlined
            >
            </v-text-field>
          </v-col>
          <v-col cols="4" sm="4" md="4">
            <v-switch dense
              hide-details="auto"
              color="success"
              class="ml-3"
              v-model="form.Activo"
              label="Activo"
            ></v-switch>
          </v-col>
          <v-col>
            <!--VueEditor /-->
          </v-col>
        </v-row>
      </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="primary"
            @click="onSubmit()"
            v-if="action == 'create'"
            :loading="saving"
            :disabled="loadingForm"
            >Crear</v-btn
          >
          <v-btn
            color="success"
            @click="onSubmit()"
            v-if="action == 'edit'"
            :loading="saving"
            :disabled="loadingForm"
            >Actualizar</v-btn
          >
          <v-btn
            color="error"
            @click="onSubmit()"
            v-if="action == 'delete'"
            :loading="saving"
            :disabled="loadingForm"
            >Eliminar</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
</template>

<script>
//import { VueEditor, Quill } from "vue2-editor";

export default {

  components: { //VueEditor,Quill
  },

  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "REGISTRAR CONSENTIMIENTO",
      apiResource: "/docencia/tipo-consentimiento",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      tab: 0,

      form: new Form({
        Id: null,
        Descripcion: null,
        Abreviatura: null,
        Activo: true,
        Content: null

      }),

      item: null,

      loadedMeta: false,
      action: null,

      content: "",
      editorOptions: {
        modules: {
          mutationObserver: false, // Desactiva la advertencia de DOMNodeInserted
          clipboard: {
            matchVisual: false, // Evita problemas con pegado de estilos
          },
        },
        theme: 'snow',
      },

      editor: null,
      editorContent: "",

    };
  },

  mounted(){

  },

  computed: {

  },
  methods: {
    async open({ action = "create", item = null}) {
      this.form.clear()
      this.form.reset()
      this.dialog = true
      this.action = action
      
      if(action!='create'){
        try{
          this.loading=true
          const itemTemp=  JSON.parse(JSON.stringify(item))
          this.form.fill(itemTemp);
        }catch(error){
          this.toast('error', 'No se pudo recuperar la informacion!!.')
        }finally{
          this.loading=false
        }
      }
      
    },

    clear(){

    },

    close() {
      this.action = null;
      this.item = null;
      this.dialog = false;
      
    }, 

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.Id}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Consentimiento Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Consentimiento Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Consentimiento Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }
        this.closeForm();
      } catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.saving = false;
      }
    },

    closeForm(){
      this.action = null
      this.item = null
      this.dialog = false
    },
    

  },
};
</script>

<style scoped>
  .custom-checkbox {
    margin-bottom: 0 !important;
  }
  .custom-checkbox >>> .v-label {
    margin-bottom: 0 !important;
  }
</style>

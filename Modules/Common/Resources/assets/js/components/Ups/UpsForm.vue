<template>
    <v-dialog
      v-model="dialog"
      width="700"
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
        <v-card-text class="pt-3">
          <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-autocomplete
                :loading="loadingMeta"
                :items="meta.departamentosHospitalOptions"
                label="Departamento"
                hide-details="auto"
                v-model="form.IdDepartamentosHospital"
                dense :clearable="clearable"
                :readonly="readonly"
                outlined
              >
              </v-autocomplete>
            </v-col>
          </v-row>
          <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-autocomplete
                :loading="loadingMeta"
                :items="meta.upsOptions"
                label="UPS"
                hide-details="auto"
                v-model="form.IdUps"
                dense :clearable="clearable"
                :readonly="readonly"
                outlined
              >
              </v-autocomplete>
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


export default {

  data() {
    return {
        icon: "mdi-shopping-outline",
        title: "GESTIÓN DE UPS",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,
        form: new Form({
        IdUpsDepartamentosHospital:null,
        IdDepartamentosHospital: null,
        IdUps:null,
        Estado:1,
      }),
      meta: {
        departamentosHospitalOptions: [],
        upsOptions:[],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },
  computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },
  methods: {
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;


       if(!this.loadedMeta) this.getMeta()
            if(action!='create'){
                try{
                    this.loading=true;
                    const itemTemp=  JSON.parse(JSON.stringify(item));
                    this.form.fill(itemTemp);
                }catch(error){
                    this.toast('error', 'No se pudo recuperar la información de turnos.')
                }finally{
                    this.loading=false
                }
            }
    },

    close() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;

    },

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();

        const method =
          this.action == "edit"
            ? "PUT"
            : this.action == "delete"
            ? "DELETE"
            : "POST";
        const url =
          method == "POST"
            ? `/common/ups`
            : `/common/ups/${this.form.IdUpsDepartamentosHospital}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {
          this.$toast("success", "Ups Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Ups Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Ups Eliminado!");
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
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

        },
    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = {service: "getMetaUpsForm"};
        const { data } = await this.form.get("/common", { params });
        console.log('datos',data);
        this.meta = data;
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },

  },
};
</script>

<style>
</style>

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
        <v-btn icon @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-card-text class="pt-3">
        <!-- <v-row>
          <v-col class="d-flex" cols="12" md="12">
            <v-autocomplete
              :loading="loadingMeta"
              :items="meta.departamentosHospitalOptions"
              label="Departamento"
              hide-details="auto"
              v-model="form.IdDepartamentosHospital"
              dense
              outlined
            >
            </v-autocomplete>
          </v-col>
        </v-row> -->
        <!-- <v-row>
          <v-col class="d-flex" cols="12" md="12">
            <v-autocomplete
              :loading="loadingMeta"
              :items="meta.upsOptions"
              label="Ups"
              hide-details="auto"
              v-model="form.IdUps"
              dense
              outlined
            >
            </v-autocomplete>
          </v-col>
        </v-row> -->
             <!-- Nombre -->
             <v-col cols="6" md="8">
              <v-text-field
                dense
                outlined
                type="text"
                :label="'Nombre'"
                v-model="form.Nombre"
                hide-details="auto"
                :error="form.errors.has('Nombre')"
                :error-messages="form.errors.get('Nombre')"
              ></v-text-field>
            </v-col>

      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="primary"
          @click="onSubmit()"
          v-if="action == 'create'"
          :loading="saving"
          :disabled="loadingForm"
          >Guardar</v-btn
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
      icon: "mdi-clipboard-check",
      title: "Gestión - Departamentos",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        IdDepartamento:null,
        IdDepartamento: null,
        Nombre: null,
        // IdUps:null,
        // Estado:1,
      }),
      // meta: {
      //   departamentosHospitalOptions: [],
      //   upsOptions:[],
      // },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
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
                    this.toast('error', 'No se pudo recuperar la informacion de turnos.')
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

            // Verificar si estamos creando un nuevo departamento

        this.form.clear();

        const method =
          this.action == "edit"
            ? "PUT"
            : this.action == "delete"
            ? "DELETE"
            : "POST";
        const url =
          method == "POST"
            ? `/common/departamentos`
            : `/common/departamentos/${this.form.IdDepartamento}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {

          // const dniExistente = this.form.testigos.some(testigo => testigo.dni === this.form.DNI);
          const nombreExistente = await this.existeNombre(this.form.Nombre);
          if (nombreExistente) {
                    // Mostrar un mensaje de error o manejar el caso de DNI duplicado
                    this.$toast('warning', 'El DNI ya está ingresado.')
                    return; // Detener la ejecución de la función si el DNI ya existe
                }
                const { data } = await this.form.submit(method, url);
          this.$toast("success", "Departamento Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });

        } else if (this.action == "edit") {
          this.$toast("success", "Departamento Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Departamento Eliminado!");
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
        async existeNombre(nombre) {
        try {
            const response = await this.$http.get(`/common/departamentos/buscarNombre?Nombre=${nombre}`);
            return response.data.success === 'Nombre disponible';
        } catch (error) {
            console.error("Error al verificar el nombre existente:", error);
            return false;
        }
    },


    closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
<<<<<<< HEAD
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
=======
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
>>>>>>> 92d59bf6901686ef0e573fa2ecc4ec32721c2465

      },
    };
</script>

<style>
</style>

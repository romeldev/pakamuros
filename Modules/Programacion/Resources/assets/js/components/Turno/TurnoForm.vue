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
          <v-col class="d-flex" cols="12" sm="6">
            <v-select
              :loading="loadingMeta"
              :items="meta.tipoHorarioOptions"
              label="Tipo Horario"
              hide-details="auto"
              v-model="form.IdTipoHorario"
              dense outlined
              :clearable="clearable"
              :readonly="readonly"
              @change="mostrarHorasReceso()"
            >
            </v-select>
          </v-col>
          <v-col class="d-flex" cols="12" sm="6">
            <v-autocomplete
              :loading="loadingMeta"
              :items="meta.tipoServicioOptions"
              label="Tipo Servicio"
              hide-details="auto"
              v-model="form.IdTipoServicio"
              dense outlined
              :clearable="clearable"
              :readonly="readonly"
            >
            </v-autocomplete>
          </v-col>
          <!-- Descripcion -->
          <v-col cols="8" md="8">
            <v-text-field
              dense outlined
              type="text"
              :label="'Descripción'"
              v-model="form.Descripcion"
              hide-details="auto"
              :error="form.errors.has('Descripcion')"
              :error-messages="form.errors.get('Descripcion')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
          <!-- Siglas -->
          <v-col cols="4" md="4">
            <v-text-field
              dense outlined
              type="text"
              :label="'Siglas'"
              v-model="form.Codigo"
              hide-details="auto"
              :error="form.errors.has('Codigo')"
              :error-messages="form.errors.get('Codigo')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
          <!-- Hora Inicio -->
          <v-col cols="6" md="6">
            <v-text-field
              dense outlined
              type="time"
              :label="'Hora Inicio'"
              v-model="form.HoraInicio"
              hide-details="auto"
              :error="form.errors.has('HoraInicio')"
              :error-messages="form.errors.get('HoraInicio')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
          <!-- Hora Fin -->
          <v-col cols="6" md="6">
            <v-text-field
              dense outlined
              type="time"
              :label="'Hora Fin'"
              v-model="form.HoraFin"
              hide-details="auto"
              :error="form.errors.has('HoraFin')"
              :error-messages="form.errors.get('HoraFin')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row v-if="mostrarHorasBreak">
        <!-- Hora Inicio Break -->
          <v-col cols="6" md="6">
            <v-text-field
              dense outlined
              type="time"
              :label="'Hora Inicio Receso'"
              v-model="form.InicioBreak"
              hide-details="auto"
              :error="form.errors.has('InicioBreak')"
              :error-messages="form.errors.get('InicioBreak')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
          <!-- Hora Fin Break-->
          <v-col cols="6" md="6">
            <v-text-field
              dense outlined
              type="time"
              :label="'Hora Fin Receso'"
              v-model="form.FinBreak"
              hide-details="auto"
              :error="form.errors.has('FinBreak')"
              :error-messages="form.errors.get('FinBreak')"
              :clearable="clearable"
              :readonly="readonly"
            ></v-text-field>
          </v-col>
        </v-row>
        <!--Tipo Turno -->
        <v-row>
          <v-col class="d-flex" cols="12" md="12">
            <v-select
              :loading="loadingMeta"
              :items="meta.tipoTurnosOptions"
              v-model="form.IdTipoTurnoRef"
              hide-details="auto"
              label="Tipo Turno"
              dense outlined
              :clearable="clearable"
              :readonly="readonly"
            >
            </v-select>
          </v-col>
          <!-- Mensaje de error al eliminar -->
          <v-col cols="12" v-if="deleteError">
            <v-alert type="error" outlined dense dismissible @input="deleteError = null">
              {{ deleteError }}
            </v-alert>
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
/*
import BuscarCuenta from './BuscarCuenta.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAtencion from './InfoAtencion.vue'*/

export default {
  /*components: {
        InfoPaciente,
        BuscarCuenta,
        InfoAtencion,
    },*/

  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "GESTIÓN - TURNOS",
      dialog: false,
      saving: false,
      loading: false,
      deleteError: null,
      loadingForm: false,
      form: new Form({
        IdTurno: null,
        Codigo: null,
        Descripcion: null,
        HoraInicio: null,
        HoraFin: null,
        InicioBreak:null,
        FinBreak:null,
        IdTipoServicio: null,
        IdTipoTurnoRef: null,
        IdTipoHorario: null,
        Estado:1
      }),
      meta: {
        TipoTurno: [],
        TipoServicio: [],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
      mostrarHorasBreak:false,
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
      this.deleteError = null;


       if(!this.loadedMeta) this.getMeta()
            if(action!='create'){
                try{
                    this.loading=true;
                    const itemTemp=  JSON.parse(JSON.stringify(item));
                    this.form.fill(itemTemp);
                    this.mostrarHorasReceso();
                    //console.log(this.form);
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
      this.mostrarHorasBreak=false;
      this.deleteError = null;
    },

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        this.deleteError = null;

        const method =
          this.action == "edit"
            ? "PUT"
            : this.action == "delete"
            ? "DELETE"
            : "POST";
        const url =
          method == "POST"
            ? `/programacion/turnos`
            : `/programacion/turnos/${this.form.IdTurno}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {
          this.$toast("success", "Turno Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Turno Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Turno Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }
        this.closeForm();
      } catch (error) {
        if (error.response) {
          // Capturar error específico de eliminación
          if (error.response.status === 400 && this.action === 'delete') {
            this.deleteError = error.response.data.error || 'No se puede eliminar el periodo';
          } else {
            this.$toast("error", error.message);
          }
        } else {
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
            this.mostrarHorasBreak=false
            this.deleteError = null;
            //this.paciente = {}
            //this.atencion = {}
        },
    mostrarHorasReceso(){

      if(this.form.IdTipoHorario===1)
          this.mostrarHorasBreak=true
      else
        this.mostrarHorasBreak=false
    },
    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = {service: "getMetaSelectForm"};
        const { data } = await this.form.get("/programacion/common", { params });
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

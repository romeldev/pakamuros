<template>
  <v-dialog
    v-model="dialog"
    width="1200"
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
      <v-card-text class="pt-3" ref="form">        
        <v-row :loading="loading">
          <table style="width: 100%;margin: 10px;" border="1" v-if="item" >
              <thead>
                <tr class="head">
                    <td rowspan="2" class="text-center" style="width: 1000px;">
                      DIAGNÓSTICO MOTIVO DE CONSULTA Y/O ACTIVIDAD DE SALUD
                    </td>
                    <td colspan="3" class="text-center" style="width: 60px;"> TIPO DE DX </td>
                    <td colspan="3" class="text-center" style="width: 90px;">LAB</td>
                    <td rowspan="2" class="text-center" style="width: 60px;">CODIGO CIE/CPT</td>
                </tr>
                <tr class="head">
                  <td class="text-center" style="width: 20px;">P</td>
                  <td class="text-center" style="width: 20px;">D</td>
                  <td class="text-center" style="width: 20px;">R</td>
                  <td class="text-center" style="width: 30px;">1°</td>
                  <td class="text-center" style="width: 30px;">2°</td>
                  <td class="text-center" style="width: 30px;">3°</td>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td class="text-left pl-1 p-color">NOMBRE Y APELLIDOS: <strong>{{ item.Paciente }}</strong></td>
                    <td colspan="8" class="text-left">
                      (*)FECHA DE NACIMIENTO: {{ $moment(item.FechaNacimiento, "YYYY-MM-DD").format('DD/MM/YYYY') }} 
                    </td>
                </tr>
                <tr v-for="(det, indexDet) in item.Detalles" :key="indexDet" class="hover-row">
                  <td class="text-left pl-1" style="width: 1000px;">
                      {{ det.Orden }}. {{ det.Descripcion }}
                  </td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoP }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoD }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoR }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab1 }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab2 }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab3 }}</td>
                  <td class="text-center" style="width: 60px;">{{ det.Codigo }}</td>
                </tr>
              </tbody> 
            </table>
        </v-row>
      </v-card-text>
      <v-card-actions v-if="item">
        <v-spacer></v-spacer>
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
      title: "Actividades Hiseadas",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,

      form: new Form(),

      item: null,

      loading: false,
      loadedMeta: false,
      action: null,
    };
  },
  computed: {

  },
  methods: {
    async open({ action = "create", item = null }) {
      this.dialog = true;
      this.action = action;
      await this.getHisAtencion(item.IdAtencion);
      
    },

    async getHisAtencion(idAtencion){
      try {
        this.loading = true
        const params = {IdAtencion: idAtencion}
        const { data } = await this.form.get("/his/his-atencion", { params })
        console.log(JSON.stringify(data.data));
        this.item = data.data
        this.loading = true
      } catch (error) {
        this.$toast("error", error.message)
      } finally {
        this.loading = false
      }
    },

    close() {
      this.action = null;
      this.item = null;
      this.dialog = false;
      
    }, 
    mounted() {
    }, 

    async onSubmit() {
      try {
        this.saving = true
        this.form.clear()
        console.log('item:::'+JSON.stringify(this.item));
        const params = {Id: this.item.Id}
        const { data } = await this.form.get("/his/delete", { params })
        if(data.message){
          this.$toast("info", "Registro eliminado");
          this.$emit("submited", {
            action: this.action,
            item: this.item,
          });

          this.closeForm();
        } else this.$toast("info", "La atención no le pertenece");
        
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

<style>
</style>

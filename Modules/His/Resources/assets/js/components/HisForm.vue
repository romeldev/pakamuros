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
        <v-chip
          v-if="this.form.errors.has('message')"
          class="ml-2" color="orange" text-color="white" small
          >
          {{ this.form.errors.get('message')}}
        </v-chip>
        <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3" ref="form">        
        <v-row :loading="loading">
          <table style="width: 100%;margin: 10px;" border="1" v-if="item" >
              <thead style="background-color: #124A71; color: white;">
                <tr class="head">
                    <td rowspan="2" class="text-center" style="width: 1000px;">
                      DIAGNÓSTICO MOTIVO DE CONSULTA Y/O ACTIVIDAD DE SALUD
                    </td>
                    <td colspan="3" class="text-center" style="width: 60px;"> TIPO DE DX </td>
                    <td colspan="3" class="text-center" style="width: 90px;">LAB</td>
                    <td rowspan="2" class="text-center" style="width: 60px;">CODIGO CIE/CPT</td>
                    <td rowspan="2" class="text-center" style="width: 60px;">TIPO</td>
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
                      <strong>Fecha Nacimiento:</strong> {{ $moment(item.FechaNacimiento).format('DD/MM/YYYY') }}
                      <span class="ml-2" v-if="item.FechaUltimaRegla"><br>
                        <strong>Fecha última Regla:</strong> {{ item.FechaUltimaRegla ? $moment(item.FechaUltimaRegla).format('DD/MM/YYYY') : '' }}
                      </span> 
                    </td>
                </tr>
                <tr v-for="(det, indexDet) in item.Actividades" :key="indexDet" class="hover-row">
                  <td class="text-left pl-1" style="width: 1000px;">
                      {{ det.Orden }}. {{ det.Descripcion }}
                  </td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoDx == 'P' ? 'X' : '' }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoDx == 'D' ? 'X' : '' }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoDx == 'R' ? 'X' : '' }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab1?.Valor }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab2?.Valor }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab3?.Valor }}</td>
                  <td class="text-center" style="width: 60px;">{{ det.Codigo }}</td>
                  <td class="text-center" style="width: 60px;">
                    <v-chip v-if="det.TipoItem" class="ma-2" x-small>{{ det.TipoItem }}</v-chip>
                    <v-chip v-else class="ma-2" color="red" text-color="white" x-small></v-chip>
                  </td>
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
      await this.getHisAtencion(item.Id);
      
    },

    async getHisAtencion(id){
      try {
        this.loading = true
        //const params = {IdAtencion: idAtencion}
        const { data } = await this.form.get(`/his/atenciones-his/${id}`)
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
        //const params = {Id: this.item.Id}
        const { data } = await this.form.delete(`/his/atenciones-his/${this.item.Id}`)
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

<template>
    <v-card :loading="loading" elevation="0">
        <v-card-subtitle>
        <fieldset>
            <legend>
                <v-row>
                    <v-col>
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            HISEAR ATENCIONES
                        </v-chip>
                    </v-col>
                </v-row>
            </legend>
            <v-row dense>
                <!-- IdMedico -->
                <v-col cols="12" sm="12" md="4">
                  <v-autocomplete
                    outlined
                    dense clearable
                    :items="_medicos"
                    v-model="form.IdMedico"
                    label="Profesional de la Salud"
                    hide-details="auto"
                    :error="form.errors.has('IdMedico')"
                    :error-messages="form.errors.get('IdMedico')"
                  ></v-autocomplete>
                </v-col>
                <!-- Fecha -->
                <v-col cols="12" sm="12" md="2">
                  <v-text-field
                    outlined
                    dense clearable
                    type="date"
                    v-model="form.Fecha"
                    label="Fecha"
                    hide-details="auto"
                    @keyup.enter="getProgramacion"
                    :error="form.errors.has('Fecha')"
                    :error-messages="form.errors.get('Fecha')"
                    >
                  </v-text-field>
                </v-col>
                <!-- Programaciones -->
                <v-col cols="12" sm="12" md="4">
                    <v-autocomplete
                    outlined
                    dense clearable
                    :items="programaciones"
                    v-model="form.IdProgramacion"
                    label="Programación"
                    hide-details="auto"
                    :error="form.errors.has('IdProgramacion')"
                    :error-messages="form.errors.get('IdProgramacion')"
                    :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                  <v-btn color="primary" small fab
                    :disabled="loadingMeta" 
                    @click="getData()">
                          <v-icon>mdi-magnify</v-icon>
                  </v-btn>
                </v-col>
            </v-row>
        </fieldset>
    </v-card-subtitle>
    <v-card-text>
        <v-row>
          <!--  -->
          <v-col cols="12">
            <div style="overflow-x: auto;">
              <table style="width: 100%;margin-bottom: 10px; min-width: 1000px;" border="1" v-for="(item, index) in items" :key="index">
                <thead v-if="index == 0">
                  <tr class="head">
                      <td rowspan="2" class="text-center" style="width: 1000px;">
                        DIAGNÓSTICO MOTIVO DE CONSULTA Y/O ACTIVIDAD DE SALUD
                      </td>
                      <td colspan="3" class="text-center" style="width: 68px;"> TIPO DE DX </td>
                      <td colspan="3" class="text-center" style="width: 90px;">LAB</td>
                      <td rowspan="2" class="text-center" style="width: 60px;">CODIGO CIE/CPT</td>
                      <td rowspan="2" class="text-center" style="width: 60px;">TIPO</td>
                      <td colspan="2" rowspan="2" class="text-center" style="width: 60px;"></td>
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
                  <tr :class="sinActividad.includes(item.IdAtencion) ? 'custom-row' : ''">
                      <td class="text-left pl-1 p-color">APELLIDOS Y NOMBRE : 
                        <strong>{{ item.Paciente.ApellidoPaterno+' '+item.Paciente.ApellidoMaterno+' '+item.Paciente.PrimerNombre }}</strong> | 
                        <v-chip x-small color="teal" text-color="white">
                          {{ item.IdAtencion }}
                        </v-chip>  
                        {{ $moment(item.FechaIngreso).format('DD/MM/YYYY') }} {{ item.HoraIngreso }}
                        <span v-if="sinActividad.includes(item.IdAtencion)" class="red--text">Atención sin actividades</span>
                      </td>
                      <td colspan="9" class="text-left">
                        <strong>Fecha Nacimiento:</strong> {{ $moment(item.Paciente.FechaNacimiento/*, "YYYY-MM-DD"*/).format('DD/MM/YYYY') }}
                        <span class="ml-2" v-if="item.Paciente.IdCondicionGestante == 1">
                          <strong>Fecha última Regla:</strong> {{ item.Paciente.FechaUltimaRegla ? $moment(item.Paciente.FechaUltimaRegla).format('DD/MM/YYYY') : '' }}
                          <error-message class="ml-2" :message="errors[`registros.${index}.FechaUltimaRegla`]?.[0]"></error-message>
                        </span>
                        
                        
                      </td>
                      <td>
                        <v-btn small icon @click="updateAtencion(item.IdAtencion)">
                          <v-icon color="primary" small>
                            mdi-sync
                          </v-icon>
                        </v-btn>
                      </td>
                  </tr>
                  <tr v-for="(det, indexDet) in item.Actividades" :key="indexDet" class="hover-row">
                    <td class="text-left pl-1" style="width: 1000px;">
                        {{ det.Descripcion }}
                    </td>
                    <td :class="[!det.TipoDx ? 'custom-row': '' , 'text-center']" style="width: 20px;">{{ det.TipoDx == 'P' ? 'X' : '' }}</td>
                    <td :class="[!det.TipoDx ? 'custom-row': '' , 'text-center']" style="width: 20px;">{{ det.TipoDx == 'D' ? 'X' : '' }}</td>
                    <td :class="[!det.TipoDx ? 'custom-row': '' , 'text-center']" style="width: 20px;">{{ det.TipoDx == 'R' ? 'X' : ''}}</td>
                    <td class="text-center" style="width: 30px;">{{ det.Lab1?.Valor }}</td>
                    <td class="text-center" style="width: 30px;">{{ det.Lab2?.Valor }}</td>
                    <td class="text-center" style="width: 30px;">{{ det.Lab3?.Valor }}</td>
                    <td :class="[!det.Codigo ? 'custom-row': '' , 'text-center']" style="width: 60px;">{{ det.Codigo }}</td>
                    <td :class="[!det.TipoItem ? 'custom-row': '' , 'text-center']" style="width: 60px;">
                      <v-chip v-if="det.TipoItem" class="ma-2" x-small>{{ det.TipoItem }}</v-chip>
                      <v-chip v-else class="ma-2" color="red" text-color="white" x-small></v-chip>
                    </td>
                    <td class="text-center" style="width: 30px;">
                        <v-btn v-if="indexDet != 0" small icon @click="handleAccion('SUBIR', item.IdAtencion, det)">
                          <v-icon small>
                            mdi mdi-chevron-up-circle
                          </v-icon>
                        </v-btn>
                    </td>
                    <td class="text-center" style="width: 30px;">
                      <v-btn small icon @click="handleAccion('ELIMINAR', item.IdAtencion, det)">
                          <v-icon color="error" small>
                            mdi mdi-delete
                          </v-icon>
                        </v-btn>
                    </td>
                  </tr>
                </tbody> 
              </table>
            </div>
          </v-col>
          <v-col class="text-right">
            <v-btn v-if="items.length>0" color="primary" @click="confirmar(true)">
              <v-icon color="white">mdi-draw</v-icon>
                Registrar y Firmar
            </v-btn>
            <v-btn v-if="items.length>0" color="primary" @click="confirmar()">
                Registrar
            </v-btn>
          </v-col>
        </v-row>
        
      </v-card-text>

      <v-overlay :value="isSending" relative>
        <div>
            <v-progress-circular indeterminate size="40" color="primary"></v-progress-circular>
            <p>Registrando datos...</p>
        </div>
      </v-overlay>

      <firma-digital
            ref="FirmaDigital"
            @signature:ok="handleSignatureOk"
        />

    </v-card>
    
</template>

<script>
import { mapState } from "vuex";

export default {
  data() {
    return {
      icon: "mdi-clipboard-account",
      filtros: [
        { text: "Fecha Atención", value: "FechaAtencion" },
        { text: "Fecha Cita", value: "FechaCita" },
        { text: "Mes de Atención", value: "MesAtencion" },
      ],

      turnos: [
        { text: "Mañana", value: "M" },
        { text: "Tarde", value: "T" },
      ],

      items: [],

      form: new Form({
        IdMedico: null,
        Fecha: this.$moment().format("YYYY-MM-DD"),
        IdProgramacion: null,
      }),
      sinActividad: [],

      programaciones: [],

      meta: {
        servicios: [],
        medicos: [],
      },
      loadingMeta: false,
      loadedMeta: false,

      loading: false,

      isSending: false,
      LAB_NUMERIC: 999999,

      consultoriosProgramacion: [],

      errors: {},

    };
  },

  created() {
    this.autoSelectMedico()
  },

  computed:{
    ...mapState({
      medicos: state => state.repo.maestras.medicos,
      servicios: state => state.repo.maestras.servicios,
    }),

    _servicios(){
      return this.servicios.filter(servicio => servicio.IdTipoServicio == 1 && this.consultoriosProgramacion?.includes(servicio.value))
    },

    _medicos(){
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico)return this.medicos.filter(medico => medico.value == IdMedico)
      return this.medicos
    }

  },

  methods: {

    async updateAtencion(idAtencion){
      await this.getDataAtencion(idAtencion);
    },

    handleAccion(accion, idAtencion, detalle){

      const orden = detalle.Orden

      if (accion == 'ELIMINAR') {
        const index = this.items.findIndex(item => item.IdAtencion == idAtencion)
        if (index !== -1) {
          const detalles = this.items[index].Actividades
          const indexDetalle = detalles.findIndex(detalle => detalle.Orden == orden)
          if (indexDetalle !== -1)detalles.splice(indexDetalle, 1)
        }
      }

      if (accion == 'SUBIR') {
        const atencion = this.items.find(item => item.IdAtencion === idAtencion);
        if (!atencion) return;
        const index = atencion.Actividades.findIndex(detalle => detalle.Orden === orden);
        if (index <= 0) return; // Si el detalle está en la primera posición o no se encuentra, salir
        [atencion.Actividades[index].Orden, atencion.Actividades[index - 1].Orden] = [atencion.Actividades[index - 1].Orden, atencion.Actividades[index].Orden];
        [atencion.Actividades[index], atencion.Actividades[index - 1]] = [atencion.Actividades[index - 1], atencion.Actividades[index]];
        this.$forceUpdate();
      }

    },

    confirmar(firmar = false){
      const actividades = this.validarData()
      this.sinActividad = actividades.filter(actividad => !actividad.Actividades || actividad.Actividades.length === 0 )
                                      .map(item => item.IdAtencion)      
      if(actividades.length > 0){
        this.$toast("info", "Existen actividades sin información requerida")
        return 
      }
      const message = `¿Desea continuar?`
      this.$store.dispatch("SHOW_CONFIRM", {
          title: "",
          message: message,
          callback: async () => {
              await this.registrar(firmar);
          },
      });

    },

    async registrar(firmar = false){
      try{
        this.errors = {};
        this.isSending = true
        const payload  = {
         'data': this.items
        };
        const { data } = await this.form.post("/his/registrar",payload)
        if (data.message) {
          this.items = []
          this.isSending = false
          if(firmar) this.firmar()
          else this.generaReporte();
        } else this.$toast("info", 'Las atenciones no le pertenecen')
        
      }catch (error) {
        this.errors = error.response.data.errors;
        if(error.response?.status === 422) {
            const message = error.response.data.errors.message
            this.$toast('error', message ?? error.message)
        }else {
            console.error(error.message)
            this.$toast("error", error.message)
        }
      } finally {
        this.isSending = false
      }

    },

    validarData(){
      return  this.items.filter(item =>
        !item.Actividades ||
        item.Actividades.length === 0 ||
        item.Actividades.some(actividad => !actividad.TipoItem || !actividad.Codigo || !actividad.TipoDx)
      );
    },

    autoSelectMedico() {
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico) this.form.IdMedico = IdMedico

    },
  
    generaReporte() {
      window.open(`/reporte/hoja-his/${this.form.IdProgramacion}`, '_blank')
    },

    async getData(){
      try{
        this.errors = {};
        this.loading = true;
        const params = {
          ...this.form.data()
        };
        const { data } = await this.form.get("/his/config",{ params });
        this.items = data.data
        if(data.data.length == 0) this.$toast('info', 'Sin Atenciones por Hisear')
           
      }catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.loading = false;
      }
    },

    async getDataAtencion(idAtencion){
      try{
        const params = {
          'idAtencion' : idAtencion
        };
        const { data } = await this.form.get("/his/atencion",{ params })
        const index = this.items.findIndex(item => item.IdAtencion == idAtencion)
        if (index !== -1) {
          this.items.splice(index, 1, data.data)
        }
        this.$toast('info','Se revirtieron los cambios')
      }catch (error) {
        this.$toast("error", error.message);
      } finally {
        //this.loadingMeta = false;
      }
    },

    async getProgramacion(){
      try {
        this.loadingMeta = true
        this.programaciones = []
        const params = {
          ...this.form.data()
        }
        const {data} = await this.form.get("/his/medico/programacion",{ params })

        this.programaciones = data.data
        if(data.data.length == 1)this.form.IdProgramacion = data.data[0].value       
        
      } catch (error) {
        this.$toast("error", error.message);
      } finally{
        this.loadingMeta = false
      }
    },

    firmar() {
      const originUrl = window.location.origin
      const config = {
          onSignature: true,
          token: {
              meta: {
                  docs: [
                      { TipoReporte: 'HOJA_HIS', IdReporte: this.form.IdProgramacion, Source: `${originUrl}/reporte/hoja-his/${this.form.IdProgramacion}` },
                  ]
              },
              param: {
                  certificationSignature: true, // Unico firmante

                  visiblePosition : false,
                  positionx: 445,
                  positiony: 52,

                  stampWordWrap: 60,
              }
          }
      }

      this.$refs.FirmaDigital.open(config)
    },
    
    handleSignatureOk({docs}) {
      const IdDoc = docs[0].IdDoc
      if(IdDoc){
        this.$refs.FirmaDigital.close()
        this.generaReporte()
      }
    },

  },
};
</script>

<style scoped>
  table, td.nb {
    border-color: #c5c5c3;
  }
  .hover-row:hover {
    background-color: #f1f1f1;
  }
  .input-cell {
    width: 100% !important;
    outline: 0 !important;
  }

  .head{
    background-color: #124a71;
    color: white;
  }
  .p-color{
    background-color: #e5e5e5;
  }
  .custom-row {
    border: 1px solid red;
  }
</style>

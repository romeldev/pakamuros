<template>
    <v-row no-gutters>
      <v-row v-for="(item, index) in pausaItems" :key="index">
        <v-col cols="6" class="d-flex align-center">
          <span class="custom-text">{{ item.Descripcion }}</span>
        </v-col>
        <v-col cols="6">
          <v-radio-group v-model="item.Respuesta" row class="custom-radio-group">
            <v-radio label="Sí" value="SI" />
            <v-radio label="No" value="NO" />
            <v-radio label="No Aplica" value="NO_APLICA" />
          </v-radio-group>
        </v-col>
  
        <!-- Observaciones -->
        <template v-if="item.IdItem === 'pausa_2'">
          <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="observaciones.pausa_observaciones" hide-details="auto">
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
          <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
        </template>
  
        <template v-if="item.IdItem === 'pausa_5'">
          <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="observaciones.pausa_observaciones_1" hide-details="auto">
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
          <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
        </template>
  
        <template v-if="item.IdItem === 'pausa_7'">
          <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="observaciones.pausa_observaciones_2" hide-details="auto">
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
        </template>
      </v-row>
  
      <v-row justify="end" class="mt-4" v-if="action==='edit'">
        <div class="d-flex justify-end">
          <v-btn class="cqx" @click="onSave" :loading="saving">Guardar</v-btn>
        </div>
      </v-row>
    </v-row>
  </template>
  
  <script>
  export default {
    props: {
      item: {
        type: Object,
        required: true,
      },
      action: {
        type: String,
        required: true,
      },
    },
    data() {
      return {
        saving: false,
        apiResource: "/cqx/guardar-detalle",
        pausaItems: [],
        observaciones: {
          pausa_observaciones: "",
          pausa_observaciones_1: "",
          pausa_observaciones_2: "",
        },
      };
    },
    created() {
      const baseItems = [
        { IdItem: "pausa_1", Descripcion: "Presentación de todo el equipo quirúrgico" },
        { IdItem: "pausa_2", Descripcion: "Confirmación verbal: nombre, zona y procedimiento" },
        { IdItem: "pausa_3", Descripcion: "Cirujano anticipa eventos críticos" },
        { IdItem: "pausa_4", Descripcion: "Anestesiólogo revisa riesgos específicos" },
        { IdItem: "pausa_5", Descripcion: "Enfermería confirma esterilización" },
        { IdItem: "pausa_6", Descripcion: "Antibióticos administrados < 60 min" },
        { IdItem: "pausa_7", Descripcion: "Imágenes radiográficas exhibidas" },
      ];
  
      const detallePausa = this.item.DetallesLVCS?.find((d) => d.Tipo === "Pausa");
      const existentes = detallePausa?.Items || [];
  
      this.pausaItems = baseItems.map((base) => {
        const encontrado = existentes.find((i) => i.IdItem === base.IdItem);
        return {
          ...base,
          Respuesta: encontrado?.Respuesta || "NO",
        };
      });
  
      Object.keys(this.observaciones).forEach((key) => {
        const encontrado = existentes.find((i) => i.IdItem === key);
        if (encontrado) {
          this.observaciones[key] = encontrado.Respuesta;
        }
      });
    },
    methods: {
      async onSave() {
        const payloadItems = this.pausaItems.map((item) => ({
          IdItem: item.IdItem,
          Descripcion: item.Descripcion,
          Respuesta: item.Respuesta,
          Original: 1,
        }));
  
        Object.entries(this.observaciones).forEach(([id, valor]) => {
          payloadItems.push({
            IdItem: id,
            Descripcion: `Observaciones (${id.replace("pausa_observaciones", "")})`,
            Respuesta: valor?.trim() || "",
            Original: 1,
          });
        });
  
        const form = new Form({
          IdReporte: this.item.IdReporte,
          IdProgramacion: this.item.IdProgramacion,
          Tipo: this.item.Tipo,
          FechaRegistro: this.item.FechaRegistro,
          Paciente: this.item.Paciente,
          DiagnosticosPreSop: this.item.DiagnosticosPreSop,
          CirugiasPropuestas: this.item.CirugiasPropuestas,
          TipoDetalle: "Pausa",
          Items: payloadItems,
        });
  
        try {
          this.saving = true;
          const { data } = await form.submit("POST", this.apiResource);
          this.$store.commit("cqx/atencion/SET_REPORTE_ENFERMERIA", data.data);
          this.$toast("success", "Pausa guardada correctamente");
          this.$emit("submited", { action: this.action, item: data.data });
          this.$emit("close");
        } catch (error) {
          console.error("❌ Error al guardar Pausa:", error);
        } finally {
          this.saving = false;
        }
      },
    },
  };
  </script>
  
  <style scoped>
  .custom-radio-group>>>label {
    margin-bottom: 0 !important;
    display: flex;
    align-items: center;
  }
  .custom-radio-group>>>.v-label {
    font-family: "Roboto", sans-serif !important;
    font-size: 14px;
    font-weight: 400;
  }
  .custom-text {
    font-family: "Roboto", sans-serif !important;
    font-size: 14px;
    font-weight: 400;
    display: flex;
    align-items: center;
  }
  .thick-divider {
    border-width: 1px !important;
    background-color: black !important;
  }
  </style>
  
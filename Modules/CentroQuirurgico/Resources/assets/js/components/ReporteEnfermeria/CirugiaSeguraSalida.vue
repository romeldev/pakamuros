<template>
    <v-row no-gutters>
      <v-col cols="12">
        <span class="custom-text">Se ha confirmado en el paciente:</span>
      </v-col>
  
      <v-row v-for="(item, index) in salidaItems" :key="index">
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
  
        <template v-if="item.IdItem === 'salida_1'">
          <v-col cols="12">
            <v-textarea v-model="observaciones.salida_observaciones" label="Escribir" outlined dense rows="1"
              class="observaciones-rojo" hide-details="auto" />
          </v-col>
        </template>
        <template v-if="item.IdItem === 'salida_2'">
          <v-col cols="12">
            <v-textarea v-model="observaciones.salida_observaciones_1" label="Escribir" outlined dense rows="1"
              class="observaciones-rojo" hide-details="auto" />
          </v-col>
        </template>
        <template v-if="item.IdItem === 'salida_3'">
          <v-col cols="12">
            <v-textarea v-model="observaciones.salida_observaciones_2" label="Escribir" outlined dense rows="1"
              class="observaciones-rojo" hide-details="auto" />
          </v-col>
        </template>
        <template v-if="item.IdItem === 'salida_4'">
          <v-col cols="12">
            <v-textarea v-model="observaciones.salida_observaciones_3" label="Escribir" outlined dense rows="1"
              class="observaciones-rojo" hide-details="auto" />
          </v-col>
        </template>
        <template v-if="item.IdItem === 'salida_5'">
          <v-col cols="12">
            <v-textarea v-model="observaciones.salida_observaciones_4" label="Escribir" outlined dense rows="1"
              class="observaciones-rojo" hide-details="auto" />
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
        salidaItems: [],
        observaciones: {
          salida_observaciones: "",
          salida_observaciones_1: "",
          salida_observaciones_2: "",
          salida_observaciones_3: "",
          salida_observaciones_4: "",
        },
      };
    },
    created() {
      const baseItems = [
        { IdItem: "salida_1", Descripcion: "El nombre del procedimiento registrado" },
        { IdItem: "salida_2", Descripcion: "Recuento correcto de instrumentos, gasas y agujas" },
        { IdItem: "salida_3", Descripcion: "La muestra está etiquetada correctamente" },
        { IdItem: "salida_4", Descripcion: "Se identificaron problemas con instrumentos" },
        { IdItem: "salida_5", Descripcion: "Revisión postoperatoria por el equipo médico" },
      ];
  
      const detalleSalida = this.item.DetallesLVCS?.find((d) => d.Tipo === "Salida");
      const existentes = detalleSalida?.Items || [];
  
      this.salidaItems = baseItems.map((base) => {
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
        const payloadItems = this.salidaItems.map((item) => ({
          IdItem: item.IdItem,
          Descripcion: item.Descripcion,
          Respuesta: item.Respuesta,
          Original: 1,
        }));
  
        Object.entries(this.observaciones).forEach(([id, valor]) => {
          payloadItems.push({
            IdItem: id,
            Descripcion: `Observaciones (${id.replace("salida_observaciones", "")})`,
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
          TipoDetalle: "Salida",
          Items: payloadItems,
        });
  
        try {
          this.saving = true;
          const { data } = await form.submit("POST", this.apiResource);
          this.$store.commit("cqx/atencion/SET_REPORTE_ENFERMERIA", data.data);
          this.$toast("success", "Salida guardada correctamente");
          this.$emit("submited", { action: this.action, item: data.data });
          this.$emit("close");
        } catch (error) {
          console.error("❌ Error al guardar Salida:", error);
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
  .observaciones-rojo ::v-deep(.v-input__control) {
    background-color: #ffdddd !important;
  }
  </style>
  
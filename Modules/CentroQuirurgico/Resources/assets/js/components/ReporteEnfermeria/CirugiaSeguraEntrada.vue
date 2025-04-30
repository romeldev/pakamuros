<template>
  <v-row no-gutters>
    <v-col cols="12">
      <span class="custom-text">Se ha confirmado en el paciente:</span>
    </v-col>

    <v-row v-for="(item, index) in entradaItems" :key="index" no-gutters>
      <v-col :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6" class="d-flex align-center">
        <span class="custom-text mr-3">{{ item.Descripcion }}</span>
      </v-col>

      <v-col :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6">
        <v-radio-group v-model="item.Respuesta" row class="custom-radio-group" >
          <v-radio :label="item.IdItem === 'entrada_8'
            ? 'Sí y equipamiento/ asistencia disponible'
            : item.IdItem === 'entrada_9'
              ? 'Sí y tiene una vía EV y reemplazo planificado'
              : 'Sí'" value="SI" />
          <v-radio label="No" value="NO" />
          <v-radio v-if="!['entrada_7', 'entrada_8', 'entrada_9'].includes(item.IdItem)" label="No Aplica"
            value="NO_APLICA" />
        </v-radio-group>
      </v-col>

      <!-- OBSERVACIONES -->
      <template v-if="item.IdItem === 'entrada_3'">
        <v-col cols="12">
          <v-textarea dense outlined rows="1" v-model="observaciones.entrada_observaciones" hide-details="auto" >
            <template v-slot:label><span>Observaciones</span></template>
          </v-textarea>
        </v-col>
        <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
      </template>

      <template v-if="item.IdItem === 'entrada_6'">
        <v-col cols="12">
          <v-textarea dense outlined rows="1" v-model="observaciones.entrada_observaciones_2" hide-details="auto">
            <template v-slot:label><span>Observaciones</span></template>
          </v-textarea>
        </v-col>
        <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
      </template>

      <template v-if="item.IdItem === 'entrada_7'">
        <v-col cols="12" class="mb-4">
          <v-textarea dense outlined rows="1" v-model="observaciones.entrada_observaciones_3" hide-details="auto">
            <template v-slot:label><span>Observaciones</span></template>
          </v-textarea>
        </v-col>
      </template>

      <template v-if="item.IdItem === 'entrada_9'">
        <v-col cols="12">
          <v-textarea dense outlined rows="1" v-model="observaciones.entrada_observaciones_4" hide-details="auto">
            <template v-slot:label><span>Observaciones</span></template>
          </v-textarea>
        </v-col>
      </template>
    </v-row>

    <v-row justify="end" class="mt-4" v-if="action==='edit'">
      <div class="d-flex justify-end">
        <v-btn class="cqx" @click="onSave()" :loading="saving">Guardar</v-btn>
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
      entradaItems: [],
      observaciones: {
        entrada_observaciones: '',
        entrada_observaciones_2: '',
        entrada_observaciones_3: '',
        entrada_observaciones_4: '',
      },
    };
  },
  created() {
    const baseItems = [
      { IdItem: "entrada_1", Descripcion: "Nombre" },
      { IdItem: "entrada_2", Descripcion: "Procedimiento a realizar" },
      { IdItem: "entrada_3", Descripcion: "Consentimiento informado" },
      { IdItem: "entrada_4", Descripcion: "Zona operada marcada" },
      { IdItem: "entrada_5", Descripcion: "Revisión de seguridad de anestesia" },
      { IdItem: "entrada_6", Descripcion: "Oxímetro colocado" },
      { IdItem: "entrada_7", Descripcion: "¿Alergias conocidas?" },
      { IdItem: "entrada_8", Descripcion: "¿Vía difícil?" },
      { IdItem: "entrada_9", Descripcion: "¿Pérdida de sangre?" },
    ];

    // ✅ Buscar dentro de DetallesLVCS el registro de tipo "Entrada"
    const detalleEntrada = this.item.DetallesLVCS?.find(d => d.Tipo === "Entrada");

    const existentes = detalleEntrada?.Items || [];

    this.entradaItems = baseItems.map((base) => {
      const encontrado = existentes.find((i) => i.IdItem === base.IdItem);
      return {
        ...base,
        Respuesta: encontrado?.Respuesta || "NO",
      };
    });

    // Observaciones asociadas (si existen)
    const obsKeys = Object.keys(this.observaciones);
    obsKeys.forEach((key) => {
      const encontrado = existentes.find((i) => i.IdItem === key);
      if (encontrado) {
        this.observaciones[key] = encontrado.Respuesta;
      }
    });
  },
  methods: {
    async onSave() {
      const payloadItems = this.entradaItems.map((item) => ({
        IdItem: item.IdItem,
        Descripcion: item.Descripcion,
        Respuesta: item.Respuesta,
        Original: 1,
      }));

      Object.entries(this.observaciones).forEach(([id, valor]) => {
        payloadItems.push({
          IdItem: id,
          Descripcion: `Observaciones (${id.replace('entrada_observaciones', '')})`,
          Respuesta: valor?.trim() || '',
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
        TipoDetalle: "Entrada",
        Items: payloadItems,
      });

      try {
        this.saving = true;
        const { data } = await form.submit("POST", this.apiResource);
        this.$store.commit("cqx/atencion/SET_REPORTE_ENFERMERIA", data.data);
        this.$toast("success", "Entrada guardada correctamente");
        this.$emit("submited", { action: this.action, item: data.data });
        this.$emit("close");
      } catch (error) {
        console.error("Error al guardar entrada:", error);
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

<template>
    <v-row no-gutters>
      <v-col cols="12">
        <span class="custom-text">Se ha confirmado en el paciente:</span>
      </v-col>
  
      <v-row v-for="(item, index) in entradaItems" :key="index" no-gutters>
        <v-col
          :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6"
          class="d-flex align-center"
        >
          <span class="custom-text mr-3">{{ item.Descripcion }}</span>
        </v-col>
  
        <v-col
          :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6"
        >
          <v-radio-group
            v-model="form[item.IdItem]"
            row
            class="custom-radio-group"
          >
            <v-radio
              :label="item.IdItem === 'entrada_8'
                ? 'Sí y equipamiento/ asistencia disponible'
                : item.IdItem === 'entrada_9'
                ? 'Sí y tiene una vía EV y reemplazo planificado'
                : 'Sí'"
              value="SI"
            />
            <v-radio label="No" value="NO" />
            <v-radio
              v-if="!['entrada_7', 'entrada_8', 'entrada_9'].includes(item.IdItem)"
              label="No Aplica"
              value="NO_APLICA"
            />
          </v-radio-group>
        </v-col>
  
        <!-- OBSERVACIONES -->
        <template v-if="item.IdItem === 'entrada_3'">
          <v-col cols="12">
            <v-textarea
              dense
              outlined
              rows="1"
              v-model="form.entrada_observaciones"
              hide-details="auto"
            >
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
          <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
        </template>
  
        <template v-if="item.IdItem === 'entrada_6'">
          <v-col cols="12">
            <v-textarea
              dense
              outlined
              rows="1"
              v-model="form.entrada_observaciones_2"
              hide-details="auto"
            >
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
          <v-col cols="12"><v-divider class="my-2 thick-divider" /></v-col>
        </template>
  
        <template v-if="item.IdItem === 'entrada_7'">
          <v-col cols="12" class="mb-4">
            <v-textarea
              dense
              outlined
              rows="1"
              v-model="form.entrada_observaciones_3"
              hide-details="auto"
            >
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
        </template>
  
        <template v-if="item.IdItem === 'entrada_9'">
          <v-col cols="12">
            <v-textarea
              dense
              outlined
              rows="1"
              v-model="form.entrada_observaciones_4"
              hide-details="auto"
            >
              <template v-slot:label><span>Observaciones</span></template>
            </v-textarea>
          </v-col>
        </template>
      </v-row>
  
      <v-row justify="end" class="mt-4">
        <div class="d-flex justify-end">
          <v-btn class="cqx" @click="onSave()" :loading="saving">Guardar</v-btn>
        </div>
      </v-row>
    </v-row>
  </template>
  
  <script>
  export default {
    props: {
      form: {
        type: Object,
        required: true,
      },
      action: {
        type: String,
        required: true,
      }
    },
    data() {
      return {
        saving: false,
        apiResource: "/cqx/guardar-detalle",
      };
    },
    computed: {
      entradaItems() {
        return [
          { IdItem: "entrada_1", Descripcion: "Nombre" },
          { IdItem: "entrada_2", Descripcion: "Procedimiento a realizar" },
          { IdItem: "entrada_3", Descripcion: "Consentimiento informado" },
          { IdItem: "entrada_4", Descripcion: "Se ha marcado la zona a ser operada" },
          { IdItem: "entrada_5", Descripcion: "Se ha completado la revisión de seguridad de la anestesia" },
          { IdItem: "entrada_6", Descripcion: "Oxímetro colocado en el paciente y funcionando" },
          { IdItem: "entrada_7", Descripcion: "¿Alergias conocidas?" },
          { IdItem: "entrada_8", Descripcion: "¿Vía respiratoria difícil o riesgo de aspiración?" },
          { IdItem: "entrada_9", Descripcion: "¿Riesgo de pérdida de sangre >500ml?" },
        ];
      },
    },
    mounted() {
      // Asegura que todas las claves existan con "NO" por defecto
      console.log('formentrada',this.form)
      this.entradaItems.forEach((item) => {
        if (!this.form[item.IdItem]) {
          this.$set(this.form, item.IdItem, "NO");
        }
      });
    },
    methods: {
      generarItems() {
        const items = this.entradaItems.map((item) => ({
          IdItem: item.IdItem,
          Descripcion: item.Descripcion,
          Respuesta: this.form[item.IdItem] || "NO",
          Original: 1,
        }));
  
        const observaciones = [
          {
            IdItem: "entrada_observaciones",
            Descripcion: "Observaciones (Consentimiento informado)",
            Valor: this.form.entrada_observaciones,
          },
          {
            IdItem: "entrada_observaciones_2",
            Descripcion: "Observaciones (Oxímetro)",
            Valor: this.form.entrada_observaciones_2,
          },
          {
            IdItem: "entrada_observaciones_3",
            Descripcion: "Observaciones (Alergias)",
            Valor: this.form.entrada_observaciones_3,
          },
          {
            IdItem: "entrada_observaciones_4",
            Descripcion: "Observaciones (Pérdida de sangre)",
            Valor: this.form.entrada_observaciones_4,
          },
        ];
  
        observaciones.forEach((obs) => {
          items.push({
            IdItem: obs.IdItem,
            Descripcion: obs.Descripcion,
            Respuesta: obs.Valor?.trim() || "",
            Original: 1,
          });
        });
  
        return items;
      },
  
      async onSave() {
        this.form.TipoDetalle = "Entrada";
        this.form.Items = this.generarItems();
  
        try {
          this.saving = true;
          const { data } = await this.form.submit("POST", this.apiResource);
          this.$store.commit("cqx/atencion/SET_REPORTE_ENFERMERIA", data.data);
          this.$toast("success", "Entrada guardada correctamente");
          this.$emit("submited", { action: this.action, item: data.data });
          this.close?.();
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
  .custom-radio-group >>> label {
    margin-bottom: 0 !important;
    display: flex;
    align-items: center;
  }
  .custom-radio-group >>> .v-label {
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
  
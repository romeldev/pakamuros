<template>
    <v-dialog v-model="motivoModal" max-width="600">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-text-box-search</v-icon>
                    MOTIVO DE LA CONSULTA
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="motivoModal = false">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <template v-if="parsedMotivo">
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly rows="1" auto-grow
                            label="Motivo de Consulta"
                            :value="parsedMotivo.MotivoConsulta || 'No especificado'"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field
                            outlined dense hide-details
                            readonly
                            label="Tiempo de Enfermedad"
                            :value="parsedMotivo.TiempoEnfermedad || 'No especificado'"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field
                            outlined dense hide-details
                            readonly
                            label="Funciones Biológicas"
                            :value="parsedMotivo.FuncionesBiologicas || 'No especificado'"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly
                            label="Relato del Paciente"
                            :value="parsedMotivo.Relato || 'No especificado'"
                            rows="1"
                            auto-grow
                            ></v-textarea>
                        </v-col>
                        </template>     
                    <!-- <v-alert v-else type="info">
                        No se encontró información del motivo de consulta
                    </v-alert> -->
                    <template v-else>
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly rows="1" auto-grow
                            label="Motivo de Consulta"
                            :value="motivoEmerHospi || 'No especificado'"
                            ></v-textarea>
                        </v-col>
                        </template>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
</template>
<script>

export default {

    data() {
        return {
            icon: "mdi-loupe",
            title: "MOTIVO DE LA CONSULTA",

            motivoModal: false,
            parsedMotivo: null,
            motivoEmerHospi: null,

        };
    },

  methods: {

    open(item){
      try {
        if (item.IdTipoServicio === 1 && item.CitaMotivo) {
          this.parsedMotivo = JSON.parse(item.CitaMotivo);
          this.motivoEmerHospi = null; // Limpiamos el otro motivo
        } else {
          this.parsedMotivo = null;
          this.motivoEmerHospi = item.MotivoEmerHospi || 'No especificado';
        }
      } catch (e) {
        console.error("Error parsing CitaMotivo:", e);
        this.parsedMotivo = null;
        this.motivoEmerHospi = item.MotivoEmerHospi || 'No especificado';
      }
      this.motivoModal = true;
        
    }
   
  },
}

</script>
<style scoped>

</style>
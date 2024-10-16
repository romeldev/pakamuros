<template>
    <v-card>
        <v-card-title class="d-flex py-3">
            <v-icon left>mdi-text-box-search</v-icon>
                    <b class="mt-1">Reportes de Caja Diario</b>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row class="pa-3">
                <v-tabs class="mb-0"
                  v-model="tab" dense
                  background-color="#0c3d5b"
                  dark
                  align-tabs="center">
                    <v-tab>REPORTE POR CAJERO</v-tab>
                    <v-tab>REPORTE POR CAJA</v-tab>

                    <v-tab-item>
                        <reporte-cajero></reporte-cajero>
                    </v-tab-item>

                    <v-tab-item>
                        <reporte-caja></reporte-caja>
                    </v-tab-item>
                </v-tabs>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ReporteCaja from "./ReporteCaja.vue";
import ReporteCajero from "./ReporteCajero";
export default {
  components: {
    ReporteCaja,
    ReporteCajero,
  },
  created() {
    this.$store.dispatch("can", "GestionCaja");
  },
};
</script>

<style></style>

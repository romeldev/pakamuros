<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>mdi-text-box-search</v-icon>
            REPORTES DE CAJA
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-tabs class="mb-0 rounded elevation-2"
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
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ReporteCaja from "./ReporteCaja.vue";
import ReporteCajero from "./ReporteCajero.vue";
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

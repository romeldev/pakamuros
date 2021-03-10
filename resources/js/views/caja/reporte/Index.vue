<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reportes de caja</h3>
                <hr/>

                <v-tabs>
                    <v-tab>REPORTE POR CAJERO</v-tab>
                    <v-tab>REPORTE POR CAJA</v-tab>

                    <v-tab-item>
                        <reporte-cajero></reporte-cajero>
                    </v-tab-item>

                    <v-tab-item>
                     <reporte-caja></reporte-caja>
                    </v-tab-item>

                </v-tabs>
            </div>
        </div>
    </div>
</template>

<script>
import ReporteCaja from './ReporteCaja.vue';
import ReporteCajero from "./ReporteCajero";
    export default {
        components: {
            ReporteCaja,
            ReporteCajero
        }
    };
</script>

<style></style>

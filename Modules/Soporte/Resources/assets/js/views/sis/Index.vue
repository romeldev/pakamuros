<template>
    <v-card class="pa-2">
        <div class="row">
            <div class="col-12">
                <v-card-title><v-icon class="mr-1">mdi-file-document-edit</v-icon>Mantenimiento de asegurados (SIS)</v-card-title>

                <v-divider class="ma-0 mb-2"></v-divider>
                <v-tabs>
                    <v-tab>BÚSQUEDA</v-tab>
                    <v-tab>MANTENIMIENTO</v-tab>

                    <v-tab-item>
                     <buscador-component></buscador-component>
                    </v-tab-item>

                    <v-tab-item>
                        <mantenimiento-component></mantenimiento-component>
                    </v-tab-item>
                </v-tabs>
            </div>
        </div>
    </v-card>
</template>

<script>
import BuscadorComponent from './Buscador.vue';
import MantenimientoComponent from "./Mantenimiento";
    export default {
        components: {
            BuscadorComponent,
            MantenimientoComponent
        }
    };
</script>

<style></style>

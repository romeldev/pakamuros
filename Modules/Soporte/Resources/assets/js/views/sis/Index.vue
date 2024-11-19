<template>
    <v-card>
        <v-card-title>
            <v-icon left>mdi-file-document-edit</v-icon>
            MANTENIMIENTO DE ASEGURADOS (SIS)
            </v-card-title>

            <v-divider class="ma-0"></v-divider>
            <v-card-text class="elevation-0 mt-n2">
                <v-row dense>
                    <v-col cols="12" class="elevation-0">
                        <v-tabs background-color="#0c3d5b" dark>
                            <v-tab>BÚSQUEDA</v-tab>
                            <v-tab>MANTENIMIENTO</v-tab>

                            <v-tab-item>
                                <buscador-component></buscador-component>
                            </v-tab-item>

                            <v-tab-item>
                                <mantenimiento-component></mantenimiento-component>
                            </v-tab-item>
                        </v-tabs>
                    </v-col>
                </v-row>
            </v-card-text>
    </v-card>
</template>

<script>
import BuscadorComponent from './Buscador.vue';
import MantenimientoComponent from "./Mantenimiento.vue";
    export default {
        components: {
            BuscadorComponent,
            MantenimientoComponent
        }
    };
</script>

<style></style>

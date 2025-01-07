<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>mdi-file-document-edit</v-icon>
            MANTENIMIENTO DE ASEGURADOS (SIS)
            </v-card-title>

            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-tabs class="mb-0 rounded elevation-2"
                        background-color="#0c3d5b" dense dark lign-tabs="center">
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

<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Mantenimiento de asegurados (SIS)</h3>
                <hr/>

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
    </div>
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

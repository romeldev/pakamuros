<template>
    <v-row class="d-flex justify-center">
        <v-col cols="12" sm="6" md="5">
            <Ingreso />
        </v-col>
        <v-col cols="12" sm="6" md="5">
            <Resumen />
        </v-col>
    </v-row>
</template>

<script>
import Ingreso from '@moduleEpi/components/diabetes/resumen/Ingreso.vue';
import Resumen from '@moduleEpi/components/diabetes/resumen/Resumen.vue';
export default {
    components: {
        Resumen,
        Ingreso,
    },
}
</script>

<style></style>

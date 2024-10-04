<template>
    <v-row>
        <v-col cols="12" sm="6">
            <Ingreso />
        </v-col>
        <v-col cols="12" sm="6">
            <Resumen />
        </v-col>
    </v-row>
</template>

<script>
import Resumen from '@moduleEnfermeria/components/Kardex/resumen/Resumen.vue'
import Ingreso from '@moduleEnfermeria/components/Kardex/resumen/Ingreso.vue'
export default {
    components: {
        Resumen,
        Ingreso
    },
}
</script>

<style>

</style>

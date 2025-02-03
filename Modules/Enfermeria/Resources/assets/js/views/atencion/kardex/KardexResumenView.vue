<template>
    <v-row>
        <v-col cols="12" sm="6">
            <Registro />
        </v-col>
        <v-col cols="12" sm="6">
            <Resumen />
        </v-col>
    </v-row>
</template>

<script>
import Resumen from '@moduleEnfermeria/components/Kardex/resumen/Resumen.vue'
import Registro from '@moduleEnfermeria/components/Kardex/resumen/Registro.vue'
export default {
    components: {
        Resumen,
        Registro
    },
}
</script>

<style>

</style>

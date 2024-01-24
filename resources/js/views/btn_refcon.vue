<template>
    <v-card class="mx-auto mt-5" width="400" flat>
        <v-card-text class="text-center">
            <v-btn class="info" @click="$refs.ConsultaReferencia.open()">Consultar Referencia</v-btn>
        </v-card-text>

        <ConsultaReferencia ref="ConsultaReferencia" />
    </v-card>
</template>

<script>
export default {


    mounted() {
        // this.$nextTick(() => {
        //     this.$refs.ConsultaReferencia.open()
        // })
    }
}
</script>

<style>

</style>
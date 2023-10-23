<template>
    <v-row>
        <v-col cols="12" sm="6">
            <AtencionPrenatal />
            
        </v-col>
        <v-col cols="12" sm="6">
            controles
        </v-col>
    </v-row>
</template>

<script>

import AtencionPrenatal from '../../components/Prenatal/AtencionPrenatal.vue';

export default {
    components: {
        AtencionPrenatal,
    },


}
</script>

<style>

</style>
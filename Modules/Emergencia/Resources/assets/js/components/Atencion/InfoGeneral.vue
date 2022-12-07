<template>
    <v-card color="info">
        <v-card-text>
            <pre>{{atencion}}</pre>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion
        })
    },

    mounted() {
        console.log(this.$store.emergencia)
    }

}
</script>

<style>

</style>

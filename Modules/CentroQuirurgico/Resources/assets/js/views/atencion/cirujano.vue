<template>
    <ReporteCirujano :programacion="programacion" :atencion="atencion"/>
</template>

<script>
import { mapState } from 'vuex';

import ReporteCirujano from '../../components/ReporteCirujano/Index.vue'
export default {
    components: {
        ReporteCirujano
    },
    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    }
}
</script>

<style>

</style>
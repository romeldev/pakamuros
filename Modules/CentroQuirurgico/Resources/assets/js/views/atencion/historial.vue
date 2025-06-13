<template>
    <HistorialCirujano :programacion="programacion" :atencion="atencion"    />
</template>

<script>
import { mapState } from 'vuex';

import HistorialCirujano from '../../components/Historial/Index.vue'
export default {
    components: {
        HistorialCirujano
    },
    mounted() {
        console.log('Atención:', this.atencion);
        console.log('Programación:', this.programacion);
    },
    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    }
}
</script>

<style></style>
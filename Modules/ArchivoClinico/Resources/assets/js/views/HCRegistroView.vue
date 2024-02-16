<template>
    <PanelAtencion @click:exit="back()" :atencion="atencion" :paciente="paciente" :menus="menus"></PanelAtencion>
</template>
<script>
import { mapState } from 'vuex'
export default {
    data: () => ({
        prevRoute: null,
        menus: [
            { text: 'FILIACIÓN', path: 'archivo.informatizado.filiacion', icon: 'mdi-information-outline' },
            { text: 'ORDENES/SOLICITUDES', path: 'archivo.informatizado.registro', icon: 'mdi-file-sign' },
            { text: 'RESULTADOS', path: 'archivo.informatizado.resultados', icon: 'mdi-cloud-sync-outline' },
        ],
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
            paciente: (state) => state.archivo.atencion.paciente,
        }),
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    methods: {
        back() {
            this.prevRoute.name === null
                ? this.$router.push({ name: 'archivo.informatizado' })
                : this.$router.back();
        }

    }
}
</script>

<style></style>

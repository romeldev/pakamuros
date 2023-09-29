<template>
    <PanelAtencion :atencion="atencion" :paciente="paciente" :menus="menus"></PanelAtencion>
</template>
<script>
import { mapState } from 'vuex'
export default {
    data: () => ({
        menus: [
            { text: 'FILIACIÓN', path: 'archivo.informatizado.filiacion', icon: 'mdi-information-outline' },
            { text: 'RECETAS', path: 'archivo.informatizado.registro', icon: 'mdi-pill' },
            { text: 'SOLICITUDES', path: 'archivo.informatizado.solicitudes', icon: 'mdi-ab-testing' },
            { text: 'INTERCONSULTAS', path: 'archivo.informatizado.interconsultas', icon: 'mdi-handshake' },
            { text: 'TERAPIAS', path: 'archivo.informatizado.terapias', icon: 'mdi-gymnastics' },
        ],
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
            paciente: (state) => state.archivo.atencion.paciente,
        }),
    }
}
</script>

<style></style>

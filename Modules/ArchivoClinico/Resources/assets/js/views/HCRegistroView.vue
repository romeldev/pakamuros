<template>
    <PanelAtencion :atencion="atencion" :paciente="paciente" :menus="menus"></PanelAtencion>
</template>
<script>
import { mapState } from 'vuex'
export default {
    data: () => ({
        menus: [
            { text: 'FILIACIÓN', path: 'externa.atencion.filiacion', icon: 'mdi-information-outline' },
            { text: 'RECETAS', path: 'externa.atencion.recetas', icon: 'mdi-pill' },
            { text: 'SOLICITUDES', path: 'externa.atencion.solicitudes', icon: 'mdi-ab-testing' },
            { text: 'INTERCONSULTAS', path: 'externa.atencion.interconsultas', icon: 'mdi-handshake' },
            { text: 'TERAPIAS', path: 'externa.atencion.terapias', icon: 'mdi-gymnastics' },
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

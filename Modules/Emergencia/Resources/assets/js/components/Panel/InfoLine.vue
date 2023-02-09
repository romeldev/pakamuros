<template>
    <div>
        {{ paciente.ApellidosNombres }} ({{ paciente.EdadText }})
        <v-icon v-html="paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female'"></v-icon>
        <br>

        {{ estanciaActual.Servicio }} | {{ estanciaActual.Cama?.Codigo }}
    </div>
</template>

<script>
export default {
    props: {
        paciente: { type: Object },
        atencion: { type: Object },
        estanciaActual: { type: Object },
    },
}
</script>

<style>

</style>

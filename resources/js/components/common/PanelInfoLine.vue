<template>
    <div>
        <span class="d-flex">
            {{ paciente.ApellidosNombres }} ({{ paciente.EdadText }})
            <v-icon>
                {{ paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female' }}
            </v-icon>
        </span>
        {{ atencion.ServicioIngreso }}
    </div>
</template>

<script>
export default {
    props: {
        paciente: { type: Object },
        atencion: { type: Object },
    },

    methods: {

    },
}
</script>

<style>

</style>

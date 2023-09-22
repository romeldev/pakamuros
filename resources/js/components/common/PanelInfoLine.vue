<template>
    <div>
        <span class="d-flex">
            <v-icon dark>
                {{ paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female' }}
            </v-icon>
            {{ paciente.ApellidosNombres }} ({{ paciente.EdadText }})
            {{ atencion.ServicioIngreso }}
        </span>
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

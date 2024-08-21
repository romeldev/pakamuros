<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left >{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ paciente.ApellidosNombres || 'Nombre:' }} <br>
          H.C:  {{ paciente.NroHistoria || '' }} <br>
            <!-- Edad: {{ atencion.EdadText }} <br>
            Sexo: {{ paciente.Sexo }} <br> -->
            <!-- Nª H.C: {{ paciente.NroHistoriaClinica }} <br>  -->
            <span v-if="paciente.NroDocumento">
                {{ paciente.DocIdentidad }}: {{ paciente.NroDocumento }} <br>
            </span>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        paciente: { type: Object, default: () => {} },
        atencion: { type: Object, default: () => {} },
    },

    data() {
        return {
            title: 'PACIENTE',
        }
    },

    computed: {
        icon() {
            console.log('info44440--->',this.paciente)
            if(this.paciente.IdTipoSexo==1){
                return 'mdi-face-man'
            } else if(this.paciente.IdTipoSexo==2){
                return 'mdi-face-woman'
            }
            return null
        }
    }
}
</script>

<style>

</style>

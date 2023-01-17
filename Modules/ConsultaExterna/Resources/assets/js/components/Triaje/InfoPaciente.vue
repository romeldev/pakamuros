<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left >{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ paciente.ApellidosNombres }} <br>
            Edad: {{ atencion.EdadText }} <br>
            Sexo: {{ paciente.Sexo }} <br>
            <span v-if="paciente.NroDocumento">
                {{ paciente.DocIdentidad }}: {{ paciente.NroDocumento }} <br>
            </span>
            Cuenta: {{ atencion.IdCuenta }} <br>
            Servicio: {{ atencion.ServicioIngreso }} <br>
            IFFA: {{ atencion.TipoFinanciamiento }} <br>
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

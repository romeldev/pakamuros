<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left >{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ paciente.ApellidosNombres || 'Nombre:' }} <br>
            Edad: {{ atencion.EdadText }} <br>
            Sexo: {{ paciente.Sexo }} <br>
            <!-- Gestante: {{ (paciente.EsGestante == 1) ? 'Si' : (paciente.EsGestante == 0) ? 'No' : '-' }} <br> -->
            <div v-if="paciente.Sexo !== 'Masculino'">
                <div v-if="paciente.IdCondicionMaterna !== 2">
 
                    Gestante: {{ 
                        (paciente.IdCondicionMaterna == 1) ? 'Si' : 
                        (paciente.IdCondicionMaterna == 0) ? 'No' : 
                        (paciente.IdCondicionMaterna == 2) ? 'Puérpera' : '-' 
                    }} <br>
                </div>
        </div>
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

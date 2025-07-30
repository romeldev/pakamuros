<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="8" class="mb-n2">
                    <div class="mt-n1 mb-2">
                        <v-icon left size="20">{{ icon }}</v-icon>
                        {{ title }} <br>
                    </div>
                    {{ paciente.ApellidosNombres || 'Nombre:' }} <br>
                    Edad: {{ atencion.EdadText }} <br>
                    <!-- Sexo: {{ paciente.Sexo }} <br> -->
                    <!-- Gestante: {{ (paciente.EsGestante == 1) ? 'Si' : (paciente.EsGestante == 0) ? 'No' : '-' }} <br> -->
                    <div v-if="paciente.Sexo !== 'Masculino'">
                        <div v-if="paciente.IdCondicionMaterna !== 3">
        
                            C. Materna: {{ 
                                (paciente.IdCondicionMaterna == 1) ? 'Gestante' : 
                                (paciente.IdCondicionMaterna == 0) ? 'No Gestante' : 
                                (paciente.IdCondicionMaterna == 2) ? 'Puérpera' : '-' 
                            }} <br>
                        </div>
                    </div>
                    <span v-if="paciente.NroDocumento">
                        {{ paciente.DocIdentidad }}: {{ paciente.NroDocumento }} <br>
                    </span>
                </v-col>
                <v-col cols="12" sm="4" class="d-flex justify-center align-center mt-0 mb-n2">
                    <v-card max-width="84" class="mx-auto" tile flat>
                        <img :src="`data:image/jpeg;base64,${paciente.Foto}`" class="rounded" width="100%" v-if="paciente.Foto" />
                        <img src="/img/avatar3.png" class="rounded" width="100%" v-else />
                    </v-card>
                </v-col>
            </v-row>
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
                return 'mdi-face-man blue--text'
            } else if(this.paciente.IdTipoSexo==2){
                return 'mdi-face-woman pink--text'
            }
            return null
        }
    }
}
</script>

<style>

</style>

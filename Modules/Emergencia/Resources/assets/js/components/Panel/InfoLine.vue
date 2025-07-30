<template>
    <div>

        <v-row no-gutters align="center">
            <v-col cols="auto" sm="auto" md="auto">
                <div class="d-flex align-center">
                    <v-avatar color="white" size="28" title="Masculino" v-if="paciente.IdTipoSexo==1">
                        <v-icon dark color="blue">mdi-face-man</v-icon>
                    </v-avatar>
                    <v-avatar color="white" size="28" title="Femenino" v-else>
                        <v-icon dark color="pink">mdi-face-woman</v-icon>
                    </v-avatar> &nbsp;
                    {{ paciente.ApellidosNombres }} ( {{ paciente.edadEscalaTexto }} - {{ atencion.FuenteFinanciamiento }})
                </div>
            </v-col>
            
            <v-col cols="auto" sm="auto" md="auto">
                <div class="d-flex align-center">
                    &nbsp;({{ estanciaActual.Servicio }})&nbsp;
                    <Alergias :paciente="paciente" class="ml-2"/>
                    
                    <template v-if="$vuetify.breakpoint.xsOnly">
                        <v-chip v-if="estanciaActual.Cama?.Codigo" small class="ml-2" color="orange" dark>
                            <v-icon left>mdi-bed</v-icon>
                            <b>{{ estanciaActual.Cama?.Codigo }}</b>
                        </v-chip>
                    </template>
                </div>
            </v-col>
            <v-col cols="auto" v-if="$vuetify.breakpoint.smAndUp">
                <v-chip v-if="estanciaActual.Cama?.Codigo" small class="ml-2" color="orange" dark>
                    <v-icon left>mdi-bed</v-icon>
                    <b>{{ estanciaActual.Cama?.Codigo }}</b>
                </v-chip>
            </v-col>
        </v-row>       
        
        
    </div>
</template>

<script>
import Alergias from '@moduleEmer/components/Alergia/Index.vue'


export default {
    props: {
        paciente: { type: Object },
        atencion: { type: Object },
        estanciaActual: { type: Object },
    },

    components: {
        Alergias,
    },

    methods: {

    },
}
</script>

<style>

</style>

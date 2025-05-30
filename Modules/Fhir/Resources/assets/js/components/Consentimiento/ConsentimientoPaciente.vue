<template>
    <!-- <v-card color="renhice" dark :loading="true"> -->
    <v-card :loading="loading">
        <div class="d-flex flex-no-wrap justify-space-between">
            <div>
                <v-card-title class="text-h5">{{ paciente.Nombres || 'PACIENTE' }}</v-card-title>
                <v-card-subtitle>{{ paciente.Apellidos || '--' }}</v-card-subtitle>
                <v-card-text>
                    <v-row no-gutters>
                        <v-col cols="12">
                            <v-icon left small>mdi-card-account-details</v-icon>
                            {{ paciente.NroDocumento }}
                        </v-col>
                        <v-col cols="12">
                            <v-icon left small>mdi-cake-variant</v-icon>
                            {{ paciente.FechaNacimiento? $moment(paciente.FechaNacimiento).format('DD/MM/YYYY'): '' }}
                        </v-col>
                    </v-row>
                </v-card-text>
            </div>

            <v-avatar class="ma-3" width="100" height="120" tile v-if="paciente.Imagen">
                <v-img
                    contain
                    :src="_imagen" alt="Paciente"></v-img>
            </v-avatar>
        </div>
    </v-card>
</template>

<script>
export default {
    props: {
        paciente: {
            type: Object,
            default: () => ({})
        },
        loading: {
            type: Boolean,
            default: false
        },
    },
    
    data() {
        return {
        }
    },

    computed: {
        _imagen() {
            return !!this.paciente.Imagen ? `data:image/png;base64,${this.paciente.Imagen}` : '/img/avatar2.jpg';
        }
    },
}
</script>
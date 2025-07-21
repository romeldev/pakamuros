<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12">
                    Apellidos y Nombres: {{ solicitud._noPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    Genero: {{ solicitud._genero }}
                </v-col>
                <v-col cols="12" sm="4">
                    F. Nacimiento: {{ solicitud._feNacimiento }}
                </v-col>
                <v-col cols="12" sm="4">
                    Parentesco: {{ solicitud._coParentesco }}
                </v-col>
                <v-col cols="12" sm="4">
                    T. Documento: {{ solicitud._tiDoPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Documento: {{ solicitud.nuDoPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    Edad: {{ solicitud._edad }}
                </v-col>
                <v-col cols="12" sm="4">
                    Inicio Vigencia: {{ solicitud._feIniVigencia }}
                </v-col>
                <v-col cols="12" sm="4">
                    Fin Vigencia: {{ solicitud._feFinVigencia }}
                </v-col>
                <v-col cols="12" sm="4">
                    Estado civil: {{ solicitud._esMarital }}
                </v-col>
                <v-col cols="12" sm="4">
                    Plan de salud: {{ solicitud._tiPlanSalud }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Plan: {{ solicitud.nuPlan }}
                </v-col>
                <v-col cols="12" sm="4">
                    Estado: {{ solicitud._coEsPaciente }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        solicitud: {
            type: Object,
        },
    },
    data() {
        return {
            title: 'DATOS DEL PACIENTE',
        }
    },
}
</script>
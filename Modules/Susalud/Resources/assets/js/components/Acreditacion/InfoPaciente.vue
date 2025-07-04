<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12">
                    Apellidos y Nombres: {{ codigo.apPaternoPaciente }} {{ codigo.apMaternoPaciente }} {{ codigo.noPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    Genero: {{ codigo._genero }}
                </v-col>
                <v-col cols="12" sm="4">
                    F. Nacimiento: {{ codigo._feNacimiento }}
                </v-col>
                <v-col cols="12" sm="4">
                    Parentesco: {{ codigo._coParentesco }}
                </v-col>
                <v-col cols="12" sm="4">
                    T. Documento: {{ codigo._tiDoPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Documento: {{ codigo.nuDoPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    Edad: {{ codigo._edad }}
                </v-col>
                <v-col cols="12" sm="4">
                    Inicio Vigencia: {{ codigo._feIniVigencia }}
                </v-col>
                <v-col cols="12" sm="4">
                    Fin Vigencia: {{ codigo._feFinVigencia }}
                </v-col>
                <v-col cols="12" sm="4">
                    Estado civil: {{ codigo._esMarital }}
                </v-col>
                <v-col cols="12" sm="4">
                    Plan de salud: {{ codigo._tiPlanSalud }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Plan: {{ codigo.nuPlan }}
                </v-col>
                <v-col cols="12" sm="4">
                    Estado: {{ codigo._coEsPaciente }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        codigo: {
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
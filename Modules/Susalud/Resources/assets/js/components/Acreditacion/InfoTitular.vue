<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12">
                    Apellidos y Nombres: {{ codigo.noPaTitular }} {{ codigo.noMaTitular }} {{ codigo.noTitular }}
                </v-col>

                <v-col cols="12" sm="4">
                    T. Documento: {{ codigo._tiDoTitular }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Documento: {{ codigo.nuDoTitular }}
                </v-col>
                <v-col cols="12" sm="4">
                    Moneda: {{ codigo._coMoneda }}
                </v-col>

                <v-col cols="12">
                    Nombre Contratante: {{ codigo.noPaContratante }} {{ codigo.noMaContratante }} {{ codigo.noContratante }}
                </v-col>
                <v-col cols="12" sm="6">
                    T. Documento (contratante): {{ codigo._tiDoContratante }}
                </v-col>
                <v-col cols="12" sm="6">
                    N° Documento (contratante): {{ codigo.coReContratante }}
                </v-col>

                <v-col cols="12" sm="6">
                    Tipo de afiliación: {{ codigo._coTiPoliza }}
                </v-col>
                <v-col cols="12" sm="6">
                    Fecha de afiliacion: {{ codigo._feInsTitular }}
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
            title: 'DATOS DEL TITULAR',
        }
    },
}
</script>
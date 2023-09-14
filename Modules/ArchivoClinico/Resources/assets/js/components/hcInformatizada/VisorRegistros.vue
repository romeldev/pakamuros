
<template>
    <v-card elevation="0">
        <v-card-text>
            <v-row dense no-gutters>
                <v-col cols="12" sm="3" md="3" lg="3" xl="3">
                    <HCIdentificacion ref="hcIdentRef" elevation="1"></HCIdentificacion>
                </v-col>
                <v-col cols="12" sm="9" md="9" lg="9" xl="9">
                    <v-container fluid>
                        <v-row>
                            <v-col v-for="(opt, i) in options" :key="i" cols="6" sm="2" md="2" lg="2" xl="2">
                                <v-hover v-slot="{ hover }">
                                    <v-card hover>
                                        <v-img :src="`/img/assets/${opt.icon}`" :alt="opt.text" class="image align-center justify-center"
                                            height="100%" width="100%">
                                            <v-card-title>
                                                <div class="custom-title">
                                                    {{ opt.text }}
                                                </div>
                                            </v-card-title>
                                        </v-img>
                                    </v-card>
                                </v-hover>
                            </v-col>
                        </v-row>
                    </v-container>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import HCIdentificacion from "@moduleArchivo/components/common/HCIdentificacion.vue";
export default {
    props: {
        id: {
            type: String / Number,
            default: null,
        },
    },
    data: () => ({
        options: [
            { text: 'SOLICITUDES MEDICAS', icon: 'img-solicitudes.png', color: 'primary' },
            { text: 'APOYO AL DIAGNOSTICO', icon: 'img-bioingenieria.png', color: 'primary' },
            { text: 'APOYO AL TRATAMIENTO', icon: 'img-farmacia.png', color: 'primary' },
            { text: 'OTROS DOCUMENTOS', icon: 'img-aglutinante.png', color: 'primary' },
        ]
    }),
    components: {
        HCIdentificacion,
    },
    mounted() {
        this.$nextTick(() => {
            this.$refs.hcIdentRef.getPaciente(this.id);
        });
    }
}
</script>

<style scoped>
.v-card__text,
.v-card__title {
    word-break: normal;
    padding: 0.2rem !important;
    /* maybe !important  */
}

.custom-title {
    background-color: rgba(255, 255, 255, 0.9);
    font: 1.5rem;
}
</style>

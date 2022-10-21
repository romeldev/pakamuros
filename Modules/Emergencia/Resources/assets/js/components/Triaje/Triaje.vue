<template>
    <v-card flat>
        <v-card-text>
            <v-row>
                <!-- Presion -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Presion"
                        v-model="form.Presion"
                        hide-details="auto"
                        :error="form.errors.has('Presion')"
                        :error-messages="form.errors.get('Presion')"
                    ></v-text-field>
                </v-col>
                <!-- Temp -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Temperatura"
                        v-model="form.Temp"
                        hide-details="auto"
                        :error="form.errors.has('Temp')"
                        :error-messages="form.errors.get('Temp')"
                        suffix="°C"
                    ></v-text-field>
                </v-col>
                <!-- Peso -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Peso"
                        v-model="form.Peso"
                        hide-details="auto"
                        :error="form.errors.has('Peso')"
                        :error-messages="form.errors.get('Peso')"
                        suffix="Kg"
                    ></v-text-field>
                </v-col>
                <!-- Talla -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Talla"
                        v-model="form.Talla"
                        hide-details="auto"
                        :error="form.errors.has('Talla')"
                        :error-messages="form.errors.get('Talla')"
                        suffix="cm"
                    ></v-text-field>
                </v-col>
                <!-- Pulso -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Pulso"
                                                        v-model="form.Pulso"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Pulso')"
                                                        :error-messages="form.errors.get('Pulso')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Sato2 -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="SATO2"
                                                        v-model="form.Sato2"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Sato2')"
                                                        :error-messages="form.errors.get('Sato2')"
                                                        suffix="%"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Fc -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.Fc"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Fc')"
                                                        :error-messages="form.errors.get('Fc')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Fr -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.Fr"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Fr')"
                                                        :error-messages="form.errors.get('Fr')"
                                                    ></v-text-field>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            default: () => {}
        }
    },
}
</script>

<style>

</style>

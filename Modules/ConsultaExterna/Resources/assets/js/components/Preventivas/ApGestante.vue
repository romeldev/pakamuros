<template>
    <v-card outlined tile>
        <v-card-subtitle class="py-2">
            {{  title }}
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="CPN N°"
                        v-model="form.Cpn"
                        hide-details="auto"
                        :error="form.errors.has('Cpn')"
                        :error-messages="form.errors.get('Cpn')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Edad Gestacional"
                        v-model="form.EdadGest"
                        hide-details="auto"
                        :error="form.errors.has('EdadGest')"
                        :error-messages="form.errors.get('EdadGest')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Altura Uterina"
                        v-model="form.AlturaUterina"
                        hide-details="auto"
                        :error="form.errors.has('AlturaUterina')"
                        :error-messages="form.errors.get('AlturaUterina')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Parto Vertical"
                        v-model="form.PartoVertical"
                        hide-details="auto"
                        :error="form.errors.has('PartoVertical')"
                        :error-messages="form.errors.get('PartoVertical')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Control Puerp (N°)"
                        v-model="form.ControlPuerp"
                        hide-details="auto"
                        :error="form.errors.has('ControlPuerp')"
                        :error-messages="form.errors.get('ControlPuerp')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object }
    },

    data() {
        return {
            title: 'DE LA GESTANTE'
        }
    }
}
</script>

<style>

</style>
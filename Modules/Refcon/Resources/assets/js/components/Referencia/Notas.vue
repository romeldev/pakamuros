<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>mdi-eye</v-icon>
            <b>NOTAS / OBSERVACIONES</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="3" auto-grow
                        label="Descripción"
                        v-model="form.NotasObs"
                        hide-details="auto"
                        :error="form.errors.has('NotasObs')"
                        :error-messages="form.errors.get('NotasObs')"
                        :disabled="readonly"
                        :clearable="clearable"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        readonly: { type: Boolean, default: false },
        clearable: { type: Boolean, default: false },
    }
}
</script>

<style>

</style>
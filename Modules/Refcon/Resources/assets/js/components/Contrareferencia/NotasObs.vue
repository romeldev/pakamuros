<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>NOTAS / OBSERVACIONES</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="3"
                        placeholder="Descripción"
                        v-model="form.NotasObs"
                        hide-details="auto"
                        :error="form.errors.has('NotasObs')"
                        :error-messages="form.errors.get('NotasObs')"
                        :readonly="readonly"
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
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    }
}
</script>

<style>

</style>

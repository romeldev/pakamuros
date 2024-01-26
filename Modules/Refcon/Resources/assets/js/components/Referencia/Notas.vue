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
                        label="Descripcion"
                        v-model="form.Notas"
                        hide-details="auto"
                        :error="form.errors.has('Notas')"
                        :error-messages="form.errors.get('.Notas')"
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
    }
}
</script>

<style>

</style>
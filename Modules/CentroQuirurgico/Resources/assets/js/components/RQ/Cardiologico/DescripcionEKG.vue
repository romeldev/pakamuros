<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2" v-model="form.DescripcionEKG"
                        hide-details="auto" :error="form.errors.has('DescripcionEKG')"
                        :error-messages="form.errors.get('DescripcionEKG')" :readonly="readonly">
                    </v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'DESCRIPCIÓN EKG',
        }
    },
}
</script>

<style></style>

<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon :size="20" left>{{icon}}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="3"
                        v-model="form.Observacion"
                        hide-details="auto"
                        :error="form.errors.has('Observacion')"
                        :error-messages="form.errors.get('Observacion')"
                        maxlength="250"
                        counter
                        :readonly="readonly"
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
    },
    
    data() {
        return {
            icon: 'mdi-eye',
            title: 'OBSERVACIONES',
        }
    }
}
</script>

<style>

</style>
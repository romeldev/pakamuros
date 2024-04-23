<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-select label="Comorbilidades" hide-details="auto" v-model="data.IdComorbilidades" multiple
                        :error-messages="errors.get('IdComorbilidades')" readonly dense outlined />
                </v-col>
                <v-col cols="12">
                    <v-text-field label="Glicemia post prandial" hide-details="auto" v-model="data.GlicemiaPostPrandial"
                        :error-messages="errors.get('GlicemiaPostPrandial')" readonly dense outlined />
                </v-col>
            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { Errors } from 'vform';
export default {
    props: {
        data: {
            type: Object,
        },
        readonly: {
            type: Boolean,
            default: false,
        },
        errors: {
            type: Errors,
            default: () => new Errors(),
        }
    },

    data() {
        return {
            title: 'V.- COMPLICACIONES',
        }
    },
}
</script>
<style scoped>
.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}
</style>

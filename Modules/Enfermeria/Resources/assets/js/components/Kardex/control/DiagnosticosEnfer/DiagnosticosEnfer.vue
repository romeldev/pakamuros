<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <div v-for="(row, index) in form.DiagnosticosEnf" :key="index">
                        <v-text-field v-model="form.DiagnosticosEnf[index]" @keydown.enter="addRow(index)" outlined dense
                            single-line hide-details="auto" :ref="`input.${index}`" rows="1">
                            <template #prepend-inner>
                                <span class="mt-1">{{ index + 1 }}.</span>
                            </template>
                            <template #append-outer>
                                <v-btn icon color="error" @click="form.DiagnosticosEnf.splice(index, 1)">
                                    <v-icon>mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-text-field>
                    </div>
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
    data: () => ({
        icon: "mdi-file-account-outline",
        title: "DIAGNÓSTICOS ENFERMERÍA",
        meta: [],
    }),
    methods: {
        async addRow(index) {
            this.form.DiagnosticosEnf.splice(index + 1, 0, "");
            await this.$nextTick();
            this.$refs[`input.${index + 1}`][0].focus();
            await this.$nextTick();

        }
    },
};
</script>

<template>
    <v-card outlined class="ma-2">
        <v-card-title>HL7 Test</v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field label="N°Cuenta" v-model="form.IdCuenta" outlined dense hide-details="auto"
                        v-mask="'#############'" :error-messages="form.errors.get('IdCuenta')"
                        @keydown.enter="findCuenta()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-card outlined>
                        <v-card-title>ADT</v-card-title>
                        <v-card-text>
                            <v-textarea label="MESSAGE" v-model="form.ADT" outlined dense hide-details="auto" rows="10"
                                :error-messages="form.errors.get('ADT')">
                            </v-textarea>
                        </v-card-text>
                    </v-card>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-card outlined>
                        <v-card-title>ADT</v-card-title>
                        <v-card-text>
                            <v-textarea label="MESSAGE" v-model="form.ORM" outlined dense hide-details="auto" rows="10"
                                :error-messages="form.errors.get('ORM')">
                            </v-textarea>
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapActions } from "vuex";
export default {
    data: () => ({
        form: new Form({
            IdCuenta: null,
            ADT: null,
            ORM: null,
        })
    })
    ,
    methods: {
        ...mapActions({
            fetchCommon: "hl7/config/FETCH_TO_COMMON",
        }),
        async submit() {
            try {
                let { data } = await this.form.post('/api/hl7/test')
                console.log(data)
            } catch (error) {

            }
        },

        async findCuenta() {
            let params = { IdCuenta: this.form.IdCuenta };
            let { data } = await this.fetchCommon({ service: 'findCuenta', params });
            this.form.fill(data)
            console.log(data)
        },

    }
}
</script>

<style></style>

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
                    <Message title="ADT" v-model="form.ADT" />
                </v-col>
                <v-col cols="12" sm="6">
                    <Message title="ORM" v-model="form.ORM" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import Message from "../Message.vue";
import { mapActions } from "vuex";
export default {
    components: { Message },
    data: () => ({
        form: new Form({
            IdCuenta: null,
            ADT: new Object(),
            ORM: new Object(),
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

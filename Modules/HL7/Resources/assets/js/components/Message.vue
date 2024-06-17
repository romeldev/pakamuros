<template>
    <v-card outlined>
        <v-card-title>{{ title }}</v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field v-model="value.DestAddress" label="IP TARGET" outlined dense hide-details="auto">
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-textarea label="MESSAGE" v-model="value.Message" outlined dense hide-details="auto" :rows="rows">
                    </v-textarea>
                </v-col>
                <v-col cols="12" v-if="value.MessageResponse">
                    <v-textarea label="RESPONSE" v-model="value.MessageResponse" outlined dense hide-details="auto"
                        :rows="rowsResp">
                    </v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer />
            <v-btn text color="primary" @click="submit">Send</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        title: { type: String, default: null },
        address: { type: String, default: null },
        value: { type: Object, default: null },
        // msg: { type: String, default: null }
    },
    computed: {
        rows() {
            return this.value?.Message ? this.value.Message.split('\n').length : 3
        },
        rowsResp(){
            return this.value?.MessageResponse ? this.value.MessageResponse.split('\n').length : 3
        }
    },
    methods: {
        async submit() {
            try {
                let { data } = await axios.post('/hl7/send', this.value);
                console.log(data)
                this.value.MessageResponse = data.MessageResponse;
            } catch (error) {
                this.$toast2('error', error)
            }
        }
    }

}
</script>

<style></style>

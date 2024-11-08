<template>
    <v-card outlined>
        <v-card-title v-if="title">{{ title }}</v-card-title>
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
                <v-col cols="12" v-if="value.Response?.IdMessage">
                    <v-textarea label="RESPONSE" v-model="value.Response.Message" outlined dense hide-details="auto" background-color="success lighten-5"
                        :rows="rowsChild">
                    </v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer />
            <v-btn text color="primary" @click="submit" :loading="busy">
                Send <v-icon right>mdi-send</v-icon>
            </v-btn>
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
    data: () => ({
        busy: false,
    }),
    computed: {
        rows() {
            return this.value?.Message ? this.value.Message.split('\r').length + 3 : 3
        },
        rowsResp() {
            return this.value?.MessageResponse ? this.value.MessageResponse.split('\r').length : 3
        },
        rowsChild() {
            return this.value?.Response?.IdMessage ? this.value.Response.Message.split('\r').length : 3
        },
    },
    methods: {
        async submit() {
            try {
                this.busy = true;
                let { data } = await axios.post('/hl7/send', this.value);
                this.value.MessageResponse = data.MessageResponse;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false;
            }
        }
    }

}
</script>

<style></style>

<template>
    <v-card outlined>
        <v-card-title>
            {{ title }}
        </v-card-title>
        <v-divider class="my-0"></v-divider>

        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12" v-for="(message, key) in messages" :key="key">
                    <b>{{ message.user_name }}:</b>
                    <span>{{ message.message }}</span>
                </v-col>
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <v-textarea
                outlined
                rows="1"
                v-model="message"
                hide-details="auto"
                :disabled="sending"
                ref="inputMessage"
            >
                <template #append-outer>
                    <v-btn icon @click="onSend"
                        :loading="sending"
                        :disabled="!hasMessage()"    
                    >
                        <v-icon>mdi-send</v-icon>
                    </v-btn>
                </template>
            </v-textarea>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'Chat on Real Time',
            sending: false,
            messages: [],

            message: null,
        }
    },


    mounted() {
        this.startSocket()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    computed: {
        userId() {
            return this.$user().IdEmpleado
        },
    },

    methods: {
        startSocket() {
            Echo.private(`private-channel.${this.userId}`)
            .listen('.new-message', (e) => {
                const data = e.payload
                // console.warn('message', data)
                this.messages.push(data)
            })
        },

        finishSocket() {
            Echo.leave(`private-channel`);
        },

        hasMessage() {
            return this.message && this.message.length > 0;
        },

        async onSend() {
            try {
                this.sending = true;
                const {data} = await axios.post('/common/ws/chat', {
                    message: this.message,
                });
                this.message = null;

                this.$nextTick(() => {
                    this.$refs.inputMessage.focus();
                });
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.sending = false;
            }
        },
    },
}
</script>

<style>

</style>
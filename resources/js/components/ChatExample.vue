<template>
    <v-card outlined>
        <v-card-title class="text-center">
            <v-icon left>mdi-chat</v-icon>
            {{ title }}
        </v-card-title>
        <v-divider class="my-0"></v-divider>

        <v-card-text class="messages-container" ref="messagesContainer">
            <v-row no-gutters>
                <v-col cols="12" v-for="(message, key) in messages" :key="key">
                    <b :class="message.user_id==userId? 'green--text': 'blue--text'">{{ message.user_name }}:</b>
                    <span v-html="message.message" style="white-space: pre-line;"></span>
                </v-col>
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <v-textarea
                dense
                outlined
                rows="1"
                auto-grow
                v-model="message"
                hide-details="auto"
                :disabled="sending"
                ref="inputMessage"
                @keydown="handleKeyPress"
                class="custom-input"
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
            title: 'Chat on Real Time V2',
            sending: false,
            messages: [],

            message: null,

            authChannel: null,
        }
    },


    mounted() {
        this.startSocket()
        this.scrollToBottom();
    },

    updated() {
        this.scrollToBottom();
    },

    beforeDestroy() {
        // this.finishSocket()
        this.stopListeningToChat();
    },

    computed: {
        userId() {
            return this.$user().IdEmpleado
        },
    },

    methods: {
        handleKeyPress(event) {
            if (event.key === 'Enter') {
                if (event.shiftKey) {
                    // Si se presiona Shift + Enter, añade una nueva línea
                    this.message += '\n';
                    event.preventDefault(); // Evita que se envíe el formulario
                } else {
                    // Si solo se presiona Enter, envía el mensaje
                    this.onSend();
                    event.preventDefault(); // Evita el salto de línea
                }
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                container.scrollTop = container.scrollHeight;
            });
        },
        
        startSocket() {
            this.authChannel = Echo.private(`auth`)
            .listen('.chat-new-message', (e) => {
                const data = e.payload
                this.messages.push(data)
            })
        },

        stopListeningToChat() {
            if (this.authChannel) {
                this.authChannel.stopListening('.chat-new-message');
            }
            this.finishSocket();
        },

        finishSocket() {
            Echo.leave(`private-channel`);
        },

        hasMessage() {
            return this.message && this.message.length > 0;
        },

        async onSend() {


            if (!this.hasMessage()) {
                return;
            }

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

<style scoped>

.custom-input >>> .v-input__append-outer {
    margin-top: 2px !important;
    /* background: red; */
}

.messages-container {
    max-height: 200px;
    overflow-y: auto;
}
</style>
<template>
    <v-card width="500" class="mx-auto">
        <v-card-title>
            <v-text-field dense outlined single-line
                placeholder="write"
                v-model="form.cmd"
                hide-details="auto"
                :error="form.errors.has('cmd')"
                :error-messages="form.errors.get('cmd')"
                @keyup.enter="sendCommand"
                :loading="loading"
            ></v-text-field>
        </v-card-title>

        <v-card-text>
            <div class="output" ref="scrollableDiv">
                <template v-for="(item, key) in items" >
                    <p :key="key">
                        <span v-if="item.type=='cmd'">{{ `> ${item.text}` }}</span>
                        <span v-else>{{ item.text }}</span>
                    </p>
                </template>
            </div>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            loading: false,
            form: new Form({
                cmd: 'ls -la',
            }),

            items: []
        }
    },

    methods: {
        async sendCommand() {

            if(this.form.cmd == 'clear') {
                this.items = []
                this.form.cmd = ''
                return
            }

            this.items.push({
                type: 'cmd',
                text: this.form.cmd,
            })


            this.$nextTick(() => {
                const scrollableDiv = this.$refs.scrollableDiv;
                scrollableDiv.scrollTop = scrollableDiv.scrollHeight;
            });

            try {
                this.loading = true
                const {data} = await this.form.post('/common/terminal')
                data.data.forEach(line => {
                    this.items.push({
                        type: 'result',
                        text: line,
                    })
                })
                this.form.cmd = ''

                this.$nextTick(() => {
                    const scrollableDiv = this.$refs.scrollableDiv;
                    scrollableDiv.scrollTop = scrollableDiv.scrollHeight;
                });
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    .output {
        height: 300px;
        overflow-y: scroll;
        background: black;
        color: white;
    }
</style>

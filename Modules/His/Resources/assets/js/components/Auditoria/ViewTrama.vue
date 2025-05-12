<template>
    <v-dialog v-model="dialog" width="550" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                    <v-col>
                        <v-card outlined color="#2F2F2F" >
                            <v-card-text >
                                <pre class="white--text" >{{ trama }}</pre>
                            </v-card-text>
                        </v-card>
                    </v-col>

            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    components: {
    },
    data() {
        return {
            icon: 'mdi mdi-code-json',
            title: 'TRAMA',
            loading: false,
            dialog: false,
            apiResource: '/his/HISMINSA',
            trama: null,
        }
    },

    mounted() {
    
    },

    methods: {

        async open(id){
            this.trama = null
            this.dialog = true
            await this.getTrama(id)
        },

        async getTrama(his){
            try {
                this.loading = true
                this.isSending = true
                const { data } = await axios.get(`${this.apiResource}/view-trama/${his}`)
                this.trama = data

            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.loading = false
            }
        },

        close(){
            this.dialog = false
        }
        
    }
}
</script>

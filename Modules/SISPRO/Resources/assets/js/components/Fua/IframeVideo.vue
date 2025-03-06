<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card
            :loading="loading"
            color="#000000"
            dark
        >
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ form.title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <iframe
                    width="100%"
                    height="400"
                    :src="form.url"
                    :title="form.title"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    frameborder="0"
                    allowfullscreen
                ></iframe>
                <!-- allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" -->
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            tab: 0,
            icon: 'mdi-television',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                title: null,
                url: null,
            }),
        }
    },

    methods: {
        async open({url, title}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.form.url = url
            this.form.title = title
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.dialog = false
        },
    }
}
</script>

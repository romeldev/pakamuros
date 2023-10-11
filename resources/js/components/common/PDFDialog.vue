<template>
    <v-dialog v-model="dialog" width="80%">
        <v-card>
            <PDFViewer :url="url" :secondaryToolbar="secondaryToolbar"></PDFViewer>
            <v-fab-transition>
                <v-btn color="error" fab small dark bottom right absolute style="margin-bottom: 30px; margin-right: 10px"
                    @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition>
        </v-card>
    </v-dialog>
</template>
<script>
export default {
    props: {
        secondaryToolbar: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            dialog: false,
            url: null,
        }
    },
    methods: {
        openForm(url) {
            this.url = url
            this.dialog = true
        },

        closeForm() {
            this.url = null
            this.dialog = false
        }
    }

}
</script>
